<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\exams;
use App\Models\questions;
use App\Models\exam_attempts;
use App\Models\student_results;
use App\Models\categories;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Services\ApiService;

class AdminController extends Controller
{
    protected ApiService $apiService;

    public function __construct(ApiService $apiService)
    {
        $this->apiService = $apiService;
        
    }

    public function dashboard(): View
    {
         try {
            // Admin-specific stats
            $stats = [
                'my_exams' => Schema::hasTable('exams') ? 
                    exams::where('created_by', auth()->id())->count() : 0,
                'active_exams' => Schema::hasTable('exams') ? 
                    exams::where('created_by', auth()->id())->where('is_active', true)->count() : 0,
                'total_students' => User::where('user_type', 'user')->count(),
                'total_attempts' => Schema::hasTable('exam_attempts') ? 
                    exam_attempts::whereIn('exam_id', function($query) {
                        $query->select('id')->from('exams')->where('created_by', auth()->id());
                    })->count() : 0,
                'completed_attempts' => Schema::hasTable('exam_attempts') ? 
                    exam_attempts::whereIn('exam_id', function($query) {
                        $query->select('id')->from('exams')->where('created_by', auth()->id());
                    })->where('status', 'completed')->count() : 0,
                'average_score' => Schema::hasTable('student_results') ? 
                    student_results::whereIn('exam_id', function($query) {
                        $query->select('id')->from('exams')->where('created_by', auth()->id());
                    })->avg('score') ?? 0 : 0,
            ];

            // Recent exams created by this admin
            $recent_exams = Schema::hasTable('exams') ? 
                exams::where('created_by', auth()->id())
                     ->with(['questions', 'examAttempts'])
                     ->latest()
                     ->limit(5)
                     ->get() : collect([]);

            // Recent student attempts on admin's exams
            $recent_attempts = Schema::hasTable('exam_attempts') ? 
                exam_attempts::whereIn('exam_id', function($query) {
                    $query->select('id')->from('exams')->where('created_by', auth()->id());
                })
                ->with(['user', 'exam'])
                ->latest()
                ->limit(5)
                ->get() : collect([]);

            return view('admin.dashboard', compact('stats', 'recent_exams', 'recent_attempts'));

        } catch (\Exception $e) {
            Log::error('Admin Dashboard Error: ' . $e->getMessage());
            
            return view('admin.dashboard', [
                'stats' => [
                    'my_exams' => 0,
                    'active_exams' => 0,
                    'total_students' => User::where('user_type', 'user')->count(),
                    'total_attempts' => 0,
                    'completed_attempts' => 0,
                    'average_score' => 0,
                ],
                'recent_exams' => collect([]),
                'recent_attempts' => collect([])
            ])->with('warning', 'Some features may be limited due to database setup.');
        }
    }

    public function users(Request $request)
    {
        try {
            $params = $request->only(['search', 'per_page', 'page']);
            $response = $this->apiService->fetchData('/admin/users', $params);
            
            return view('admin.users', [
                'users' => $response['success'] ? $response['data'] : [],
                'error' => $response['success'] ? null : $response['message'],
                'api_available' => $response['success']
            ]);
        } catch (\Exception $e) {
            return view('admin.users', [
                'users' => [],
                'error' => 'Failed to load users: ' . $e->getMessage(),
                'api_available' => false
            ]);
        }
    }

    public function content()
    {
        try {
            $response = $this->apiService->fetchData('/admin/content');
            
            return view('admin.content', [
                'content' => $response['success'] ? $response['data'] : [],
                'error' => $response['success'] ? null : $response['message'],
                'api_available' => $response['success']
            ]);
        } catch (\Exception $e) {
            return view('admin.content', [
                'content' => [],
                'error' => 'Failed to load content: ' . $e->getMessage(),
                'api_available' => false
            ]);
        }
    }

    public function reports()
    {
        try {
            $response = $this->apiService->fetchData('/admin/reports');
            
            return view('admin.reports', [
                'reports' => $response['success'] ? $response['data'] : [],
                'error' => $response['success'] ? null : $response['message'],
                'api_available' => $response['success']
            ]);
        } catch (\Exception $e) {
            return view('admin.reports', [
                'reports' => [],
                'error' => 'Failed to load reports: ' . $e->getMessage(),
                'api_available' => false
            ]);
        }
    }

    public function createUser()
    {
        return view('admin.users-create');
    }

    public function storeUser(Request $request)
    {
        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users',
                'password' => 'required|string|min:8|confirmed',
            ]);

            $response = $this->apiService->postData('/admin/users', $data);

            if ($response['success']) {
                return redirect()->route('admin.users')->with('success', 'User created successfully');
            }

            return back()->withErrors($response['errors'] ?? [$response['message']])->withInput();
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to create user: ' . $e->getMessage())->withInput();
        }
    }

    public function editUser($id)
    {
        try {
            $response = $this->apiService->fetchData("/admin/users/{$id}");
            
            if ($response['success']) {
                return view('admin.users-edit', [
                    'user' => $response['data'],
                    'error' => null
                ]);
            }

            return redirect()->route('admin.users')->with('error', $response['message']);
        } catch (\Exception $e) {
            return redirect()->route('admin.users')->with('error', 'Failed to load user: ' . $e->getMessage());
        }
    }

    public function updateUser(Request $request, $id)
    {
        try {
            $data = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email|unique:users,email,' . $id,
                'password' => 'nullable|string|min:8|confirmed',
            ]);

            $response = $this->apiService->putData("/admin/users/{$id}", $data);

            if ($response['success']) {
                return redirect()->route('admin.users')->with('success', 'User updated successfully');
            }

            return back()->withErrors($response['errors'] ?? [$response['message']])->withInput();
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to update user: ' . $e->getMessage())->withInput();
        }
    }

    public function deleteUser($id)
    {
        try {
            $response = $this->apiService->deleteData("/admin/users/{$id}");

            if ($response['success']) {
                return redirect()->route('admin.users')->with('success', 'User deleted successfully');
            }

            return back()->with('error', $response['message']);
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to delete user: ' . $e->getMessage());
        }
    }
}