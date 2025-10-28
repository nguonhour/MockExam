<?php

namespace App\Http\Controllers;

use App\Models\admin_edit_questions;
use App\Models\Exam_attempts;
use App\Models\student_results;
use App\Models\exams;
use App\Models\User;
use App\Models\questions;
use App\Models\categories;
use App\Models\Universities;
use App\Models\Subjects;
use App\Models\userProfiles;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\Http\RedirectResponse;
use Carbon\Carbon;
use App\Services\ApiService;
use App\Services\SuperAdminService;
use Illuminate\Support\Facades\Log;

class SuperAdminController extends Controller
{
    protected SuperAdminService $superAdminService;

    public function __construct(SuperAdminService $superAdminService)
    {
        // $this->middleware(['auth', 'role:super_admin']);
        $this->superAdminService = $superAdminService;
    }
    public function dashboard()
    {
        try {
            // User Statistics with proper error handling
            $userStats = [
                'total' => User::count(),
                'admins' => User::where('user_type', 'admin')->count(),
                'students' => User::where('user_type', 'user')->count(),
                'super_admins' => User::where('user_type', 'super_admin')->count(),
                'active' => Schema::hasColumn('users', 'is_active') ? 
                    User::where('is_active', true)->count() : User::count(),
                'inactive' => Schema::hasColumn('users', 'is_active') ? 
                    User::where('is_active', false)->count() : 0,
                'new_this_month' => User::whereMonth('created_at', Carbon::now()->month)->count(),
            ];

            // Other statistics (set defaults for missing tables)
            $examStats = [
                'total' => Schema::hasTable('exams') ? exams::count() : 0,
                'active' => Schema::hasTable('exams') ? exams::where('is_active', true)->count() : 0,
                'total_attempts' => Schema::hasTable('exam_attempts') ? Exam_attempts::count() : 0,
                'completed' => Schema::hasTable('exam_attempts') ? 
                    Exam_attempts::where('status', 'completed')->count() : 0,
                'in_progress' => Schema::hasTable('exam_attempts') ? 
                    Exam_attempts::where('status', 'in_progress')->count() : 0,
            ];

            $questionStats = [
                'total' => Schema::hasTable('questions') ? questions::count() : 0,
                'active' => Schema::hasTable('questions') ? questions::where('is_active', true)->count() : 0,
            ];

            $categoryStats = [
                'total' => Schema::hasTable('categories') ? categories::count() : 0,
                'active' => Schema::hasTable('categories') ? categories::where('is_active', true)->count() : 0,
            ];

            return view('super_admin.dashboard', compact(
                'userStats',
                'examStats', 
                'questionStats',
                'categoryStats'
            ));

        } catch (\Exception $e) {
            Log::error('Dashboard loading failed: ' . $e->getMessage());
            
            // Provide fallback data
            $userStats = [
                'total' => User::count() ?? 0,
                'admins' => 0,
                'students' => 0,
                'super_admins' => 0,
                'active' => User::count() ?? 0,
                'inactive' => 0,
                'new_this_month' => 0
            ];
            
            $examStats = ['total' => 0, 'active' => 0, 'total_attempts' => 0, 'completed' => 0, 'in_progress' => 0];
            $questionStats = ['total' => 0, 'active' => 0];
            $categoryStats = ['total' => 0, 'active' => 0];

            return view('super_admin.dashboard', compact(
                'userStats',
                'examStats',
                'questionStats', 
                'categoryStats'
            ))->with('error', 'Some dashboard features may be limited due to database issues.');
        }
    }
    public function users(Request $request)
    {
        try {
            $query = User::query();
        
            // Search functionality
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
                });
            }
            
            // Filter by user type
            if ($request->filled('user_type')) {
                $query->where('user_type', $request->user_type);
            }
            
            // Filter by status (only if column exists)
            if ($request->filled('status') && Schema::hasColumn('users', 'is_active')) {
                $query->where('is_active', $request->status === 'active');
            }
            
            $users = $query->paginate(15);
            
            // Get statistics safely
            $stats = [
                'total_users' => User::count(),
                'active_users' => Schema::hasColumn('users', 'is_active') ? 
                    User::where('is_active', true)->count() : User::count(),
                'verified_users' => User::whereNotNull('email_verified_at')->count(),
                'new_today' => User::whereDate('created_at', today())->count(),
            ];
            
            return view('super_admin.users.index', compact('users', 'stats'));
            
        } catch (\Exception $e) {
            Log::error('Super Admin Users Error: ' . $e->getMessage());
            return view('super_admin.users.index', [
                'users' => new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15),
                'stats' => array_fill_keys(['total_users', 'active_users', 'verified_users', 'new_today'], 0)
            ])->with('error', 'Unable to load users: ' . $e->getMessage());
        }
    }
    public function createUser(Request $request)
    {
        return view('super_admin.users.create');
        // $validated = $request->validate([
        //     'name' => 'required|string|max:255',
        //     'email' => 'required|string|email|max:255|unique:users',
        //     'password' => 'required|string|min:8|confirmed',
        //     'user_type' => 'required|in:user,admin,super_admin',
        // ]);

        // $userData = [
        //     'name' => $validated['name'],
        //     'email' => $validated['email'],
        //     'password' => Hash::make($validated['password']),
        //     'user_type' => $validated['user_type'],
        //     'email_verified_at' => now(),
        // ];

        // // Only add is_active if column exists
        // if (Schema::hasColumn('users', 'is_active')) {
        //     $userData['is_active'] = true;
        // }

        // User::create($userData);

        // return redirect()->route('super-admin.users.create')
        //     ->with('success', 'User created successfully.');
    }
    public function storeUser(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'user_type' => 'required|in:user,admin,super_admin',
            'phone' => 'nullable|string|max:20',

            // Profile fields (matching your UserProfiles model)
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date|before:today',    
        ]);

        DB::beginTransaction();

        try {
            $validated['password'] = Hash::make($validated['password']);
            $validated['email_verified_at'] = now();
            $validated['is_active'] = $request->boolean('is_active', true);
            
            $user = User::create($validated);

            DB::commit();
            return redirect()->route('super-admin.users.index')
                           ->with('success', 'User created successfully');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('User creation failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to create user: ' . $e->getMessage()])->withInput();
        }
    }

    public function editUser(User $user)
    {
        // $user->load(['userProfile', 'userAddresses', 'userContacts']);
        return view('super_admin.users.edit', compact('user'));
    }

    public function updateUser(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'phone' => 'nullable|string|max:20',
            'user_type' => 'required|in:user,admin,super_admin',
            'password' => 'nullable|string|min:8|confirmed',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'date_of_birth' => 'nullable|date|before:today',
            'is_active' => 'boolean',
        ]);

        DB::beginTransaction();
        try {
            if (!empty($validated['password'])) {
                $validated['password'] = Hash::make($validated['password']);
            } else {
                unset($validated['password']);
            }

            $validated['is_active'] = $request->boolean('is_active', $user->is_active ?? true);
            $user->update($validated);

            DB::commit();
            return redirect()->route('super-admin.users.index')
                           ->with('success', 'User updated successfully!');

        } catch (\Exception $e) {
            DB::rollback();
            Log::error('User update failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to update user: ' . $e->getMessage()])->withInput();
        }
    }

    public function deleteUser(User $user)
    {
        // Prevent self-deletion
        if ($user->id === Auth::id()) {
            return back()->with(['error' => 'You cannot delete your own account']);
        }

        // Prevent deleting last super admin
        if ($user->user_type === 'super_admin' && User::where('user_type', 'super_admin')->count() <= 1) {
            return back()->withErrors(['error' => 'Cannot delete the last super admin']);
        }

        DB::beginTransaction();
        try {
            $user->delete();
            DB::commit();
            return redirect()->route('super-admin.users.index')->with('success', 'User deleted successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to delete user: ' . $e->getMessage());
        }
    }

    public function toggleUserStatus(User $user)
    {
        if ($user->id === Auth::id()) {
            return back()->withErrors(['error' => 'You cannot change your own status']);
        }

        if (!Schema::hasColumn('users', 'is_active')) {
            return back()->withErrors(['error' => 'User status functionality not available']);
        }

        try {
            $user->update(['is_active' => !$user->is_active]);
            $status = $user->is_active ? 'activated' : 'deactivated';
            return back()->with('success', "User {$status} successfully");
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to update user status']);
        }
    }

    public function bulkUserAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:activate,deactivate,delete',
            'user_ids' => 'required|array|min:1',
            'user_ids.*' => 'exists:users,id'
        ]);

        $userIds = $validated['user_ids'];
        $action = $validated['action'];
        
        if (in_array(Auth::id(), $userIds)) {
            return back()->withErrors(['error' => 'You cannot perform bulk actions on your own account']);
        }

        DB::beginTransaction();
        try {
            $affectedCount = 0;
            $message = '';

            switch ($action) {
                case 'activate':
                    if (Schema::hasColumn('users', 'is_active')) {
                        $affectedCount = User::whereIn('id', $userIds)->update(['is_active' => true]);
                        $message = "{$affectedCount} users activated successfully.";
                    }
                    break;
                case 'deactivate':
                    if (Schema::hasColumn('users', 'is_active')) {
                        $affectedCount = User::whereIn('id', $userIds)->update(['is_active' => false]);
                        $message = "{$affectedCount} users deactivated successfully.";
                    }
                    break;
                case 'delete':
                    $affectedCount = User::whereIn('id', $userIds)->delete();
                    $message = "{$affectedCount} users deleted successfully.";
                    break;
            }

            DB::commit();
            return back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Bulk action failed: ' . $e->getMessage()]);
        }
    }

    public function systemSettings()
    {
        try {
            $systemInfo = [
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
                'server_software' => $_SERVER['SERVER_SOFTWARE'] ?? 'Unknown',
                'database_connection' => config('database.default'),
                'app_environment' => config('app.env'),
                'app_debug' => config('app.debug') ? 'Enabled' : 'Disabled',
                'timezone' => config('app.timezone'),
            ];

            $dbStats = [
                'users_count' => User::count(),
                'exams_count' => Schema::hasTable('exams') ? exams::count() : 0,
                'attempts_count' => Schema::hasTable('exam_attempts') ? Exam_attempts::count() : 0,
                'results_count' => Schema::hasTable('student_results') ? student_results::count() : 0,
            ];

            $storageInfo = [
                'app_storage' => 'Available',
                'logs_size' => 'Available',
            ];

            return view('super_admin.system', compact('systemInfo', 'dbStats', 'storageInfo'));

        } catch (\Exception $e) {
            Log::error('SuperAdmin System Error: ' . $e->getMessage());
            return view('super_admin.system', [
                'systemInfo' => ['error' => $e->getMessage()],
                'dbStats' => [],
                'storageInfo' => []
            ]);
        }
    }

    public function admin()
    {
        $admins = User::whereIn('user_type', ['admin', 'super_admin'])
                     ->with('userProfile')
                     ->orderBy('created_at', 'desc')
                     ->paginate(20);

        return view('super_admin.admin', compact('admins'));
    }

    public function analytics()
    {
        try {
            // User Statistics
            $userStats = [
                'total' => User::count(),
                'admins' => User::where('user_type', 'admin')->count(),
                'students' => User::where('user_type', 'user')->count(),
                'active' => Schema::hasColumn('users', 'is_active') ? 
                    User::where('is_active', true)->count() : User::count(),
                'new_this_month' => User::whereMonth('created_at', Carbon::now()->month)->count(),
            ];

            // Other analytics data
            $totalUsers = User::count();
            $totalExams = Schema::hasTable('exams') ? exams::count() : 0;
            $totalQuestions = Schema::hasTable('questions') ? questions::count() : 0;
            $totalCategories = Schema::hasTable('categories') ? categories::count() : 0;
            $totalAttempts = Schema::hasTable('exam_attempts') ? Exam_attempts::count() : 0;

            // Monthly attempts data
            $monthlyAttempts = collect([]);
            if (Schema::hasTable('exam_attempts')) {
                $monthlyAttempts = Exam_attempts::selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as count')
                    ->where('created_at', '>=', now()->subMonths(12))
                    ->groupBy('year', 'month')
                    ->orderBy('year', 'desc')
                    ->orderBy('month', 'desc')
                    ->get()
                    ->map(function($item) {
                        return [
                            'month_year' => Carbon::create($item->year, $item->month)->format('M Y'),
                            'count' => $item->count
                        ];
                    });
            }

            // Category distribution
            $categoryDistribution = collect([]);
            if (Schema::hasTable('categories') && Schema::hasTable('exams')) {
                try {
                    $categoryDistribution = categories::withCount('exams')
                        ->orderBy('exams_count', 'desc')
                        ->limit(10)
                        ->get()
                        ->map(function($category) {
                            return [
                                'name' => $category->name,
                                'count' => $category->exams_count
                            ];
                        });
                } catch (\Exception $e) {
                    Log::warning('Could not load category distribution: ' . $e->getMessage());
                }
            }

            // Category scores
            $categoryScores = collect([]);
            $topExams = collect([]);
            $recentAttempts = collect([]);

            if (Schema::hasTable('exam_attempts') && Schema::hasTable('exams')) {
                try {
                    $recentAttempts = Exam_attempts::with(['user', 'exam'])
                        ->orderBy('created_at', 'desc')
                        ->limit(10)
                        ->get();
                } catch (\Exception $e) {
                    Log::warning('Could not load recent attempts: ' . $e->getMessage());
                }
            }

            return view('super_admin.analytics.index', compact(
                'userStats',
                'totalUsers',
                'totalExams',
                'totalQuestions',
                'totalCategories',
                'totalAttempts',
                'monthlyAttempts',
                'categoryDistribution',
                'categoryScores',
                'topExams',
                'recentAttempts'
            ));

        } catch (\Exception $e) {
            Log::error('Analytics loading failed: ' . $e->getMessage());
            return view('super_admin.analytics.index', [
                'userStats' => [
                    'total' => 0,
                    'admins' => 0,
                    'students' => 0,
                    'active' => 0,
                    'new_this_month' => 0
                ],
                'totalUsers' => 0,
                'totalExams' => 0,
                'totalQuestions' => 0,
                'totalCategories' => 0,
                'totalAttempts' => 0,
                'monthlyAttempts' => collect([]),
                'categoryDistribution' => collect([]),
                'categoryScores' => collect([]),
                'topExams' => collect([]),
                'recentAttempts' => collect([])
            ])->with('error', 'Analytics data unavailable: ' . $e->getMessage());
        }
    }

    // Additional analytics methods
    // public function performanceAnalytics(): View
    // {
    //     return view('super_admin.analytics.performance');
    // }
    public function performanceAnalytics()
    {
        try {
            // Performance metrics
            $metrics = [
                'avg_exam_completion_time' => Schema::hasTable('exam_attempts') ? 
                    Exam_attempts::where('status', 'completed')->avg('time_taken') ?? 0 : 0,
                'avg_score' => Schema::hasTable('student_results') ? 
                    student_results::avg('score') ?? 0 : 0,
                'pass_rate' => Schema::hasTable('student_results') ? 
                    (student_results::where('is_passed', true)->count() / max(student_results::count(), 1)) * 100 : 0,
                'completion_rate' => Schema::hasTable('exam_attempts') ? 
                    (Exam_attempts::where('status', 'completed')->count() / max(Exam_attempts::count(), 1)) * 100 : 0,
            ];

            // Top performing categories
            $topCategories = collect([]);
            if (Schema::hasTable('categories') && Schema::hasTable('student_results')) {
                try {
                    $topCategories = categories::join('exams', 'categories.id', '=', 'exams.category_id')
                        ->join('student_results', 'exams.id', '=', 'student_results.exam_id')
                        ->select('categories.name', DB::raw('AVG(student_results.score) as avg_score'))
                        ->groupBy('categories.id', 'categories.name')
                        ->orderBy('avg_score', 'desc')
                        ->limit(10)
                        ->get();
                } catch (\Exception $e) {
                    Log::warning('Could not load top categories: ' . $e->getMessage());
                }
            }

            return view('super_admin.analytics.performance', compact('metrics', 'topCategories'));

        } catch (\Exception $e) {
            Log::error('Performance Analytics Error: ' . $e->getMessage());
            return view('super_admin.analytics.performance', [
                'metrics' => ['avg_exam_completion_time' => 0, 'avg_score' => 0, 'pass_rate' => 0, 'completion_rate' => 0],
                'topCategories' => collect([])
            ])->with('error', 'Performance data unavailable: ' . $e->getMessage());
        }
    }

    // public function trendsAnalytics(): View
    // {
    //     return view('super_admin.analytics.trends');
    // }
    public function trendsAnalytics()
    {
        try {
            // Monthly user registration trends
            $userTrends = User::selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as count')
                ->where('created_at', '>=', now()->subMonths(12))
                ->groupBy('year', 'month')
                ->orderBy('year')
                ->orderBy('month')
                ->get()
                ->map(function($item) {
                    return [
                        'period' => Carbon::create($item->year, $item->month)->format('M Y'),
                        'users' => $item->count
                    ];
                });

            // Exam attempt trends
            $attemptTrends = collect([]);
            if (Schema::hasTable('exam_attempts')) {
                $attemptTrends = Exam_attempts::selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as count')
                    ->where('created_at', '>=', now()->subMonths(12))
                    ->groupBy('year', 'month')
                    ->orderBy('year')
                    ->orderBy('month')
                    ->get()
                    ->map(function($item) {
                        return [
                            'period' => Carbon::create($item->year, $item->month)->format('M Y'),
                            'attempts' => $item->count
                        ];
                    });
            }

            return view('super_admin.analytics.trends', compact('userTrends', 'attemptTrends'));

        } catch (\Exception $e) {
            Log::error('Trends Analytics Error: ' . $e->getMessage());
            return view('super_admin.analytics.trends', [
                'userTrends' => collect([]),
                'attemptTrends' => collect([])
            ])->with('error', 'Trends data unavailable: ' . $e->getMessage());
        }
    }

    public function reportsAnalytics()
    {
        try {
            // System summary report
            $systemSummary = [
                'total_users' => User::count(),
                'total_exams' => Schema::hasTable('exams') ? exams::count() : 0,
                'total_questions' => Schema::hasTable('questions') ? questions::count() : 0,
                'total_attempts' => Schema::hasTable('exam_attempts') ? Exam_attempts::count() : 0,
                'active_users_today' => User::whereDate('last_login_at', today())->count(),
                'exams_created_this_month' => Schema::hasTable('exams') ? 
                    exams::whereMonth('created_at', now()->month)->count() : 0,
            ];

            // Recent activities
            $recentActivities = collect([]);
            if (Schema::hasTable('exam_attempts')) {
                $recentActivities = Exam_attempts::with(['user', 'exam'])
                    ->latest()
                    ->limit(20)
                    ->get();
            }

            return view('super_admin.analytics.reports', compact('systemSummary', 'recentActivities'));

        } catch (\Exception $e) {
            Log::error('Reports Analytics Error: ' . $e->getMessage());
            return view('super_admin.analytics.reports', [
                'systemSummary' => array_fill_keys(['total_users', 'total_exams', 'total_questions', 'total_attempts', 'active_users_today', 'exams_created_this_month'], 0),
                'recentActivities' => collect([])
            ])->with('error', 'Reports data unavailable: ' . $e->getMessage());
        }
    }

    // public function reportsAnalytics(): View
    // {
    //     return view('super_admin.analytics.reports');
    // }

    public function generateReport(Request $request)
    {
        return back()->with('success', 'Report generated successfully.');
    }

    // Monitoring methods
    public function liveMonitoring()
    {
        return view('super_admin.monitoring.live');
    }

    public function apiLiveData()
    {
        return response()->json([
            'cpu_usage' => rand(20, 80).'%',
            'memory_usage' => rand(30, 70).'%',
            'active_users' => User::count(),
            'timestamp' => now()->toISOString()
        ]);
    }

    public function auditLogs()
    {
        return view('super_admin.monitoring.audit-logs');
    }

    public function systemHealth()
    {
        return view('super_admin.monitoring.system-health');
    }


    // Webhook handlers
    public function systemAlertWebhook(Request $request)
    {
        Log::info('System alert webhook received', $request->all());
        return response()->json(['status' => 'received']);
    }

    // Additional analytics methods
    // public function performanceAnalytics(): View
    // {
    //     return view('super_admin.analytics.performance');
    // }

    // public function trendsAnalytics(): View
    // {
    //     return view('super_admin.analytics.trends');
    // }

    // public function reportsAnalytics(): View
    // {
    //     return view('super_admin.analytics.reports');
    // }

    // public function generateReport(Request $request)
    // {
    //     return back()->with('success', 'Report generated successfully.');
    // }

    // // Monitoring methods
    // public function liveMonitoring()
    // {
    //     return view('super_admin.monitoring.live');
    // }

    // public function apiLiveData()
    // {
    //     return response()->json([
    //         'cpu_usage' => rand(20, 80).'%',
    //         'memory_usage' => rand(30, 70).'%',
    //         'active_users' => User::count(),
    //         'timestamp' => now()->toISOString()
    //     ]);
    // }

    // public function auditLogs()
    // {
    //     return view('super_admin.monitoring.audit-logs');
    // }

    // public function systemHealth()
    // {
    //     return view('super_admin.monitoring.system-health');
    // }

    // Webhook handlers
    public function examCompletedWebhook(Request $request)
    {
        // Handle exam completion webhook
        return response()->json(['status' => 'received']);
    }

    // public function systemAlertWebhook(Request $request)
    // {
    //     // Handle system alert webhook
    //     return response()->json(['status' => 'received']);
    // }

    // Helper Methods
    private function getUserGrowthData()
    {
        return User::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                   ->where('created_at', '>=', Carbon::now()->subDays(30))
                   ->groupBy('date')
                   ->orderBy('date')
                   ->pluck('count', 'date')
                   ->toArray();
    }

    private function getUserActivityData()
    {
        return Exam_attempts::selectRaw('DATE(created_at) as date, COUNT(*) as attempts')
                          ->where('created_at', '>=', Carbon::now()->subDays(30))
                          ->groupBy('date')
                          ->orderBy('date')
                          ->pluck('attempts', 'date')
                          ->toArray();
    }

    private function getContentCreationData()
    {
        return [
            'questions_per_day' => Questions::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                                           ->where('created_at', '>=', Carbon::now()->subDays(30))
                                           ->groupBy('date')
                                           ->pluck('count', 'date')
                                           ->toArray(),
            'exams_per_day' => Exams::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                                   ->where('created_at', '>=', Carbon::now()->subDays(30))
                                   ->groupBy('date')
                                   ->pluck('count', 'date')
                                   ->toArray(),
        ];
    }

    private function getExamPerformanceData()
    {
        return Exam_attempts::join('exams', 'exam_attempts.exam_id', '=', 'exams.id')
                          ->select('exams.title', DB::raw('AVG(exam_attempts.score) as avg_score'), DB::raw('COUNT(*) as attempts'))
                          ->groupBy('exams.id', 'exams.title')
                          ->orderBy('attempts', 'desc')
                          ->limit(10)
                          ->get()
                          ->toArray();
    }

    private function getPopularSubjects()
    {
        return Subjects::withCount(['questions', 'exams'])
                      ->orderBy('questions_count', 'desc')
                      ->limit(10)
                      ->get();
    }

    private function getTopUniversities()
    {
        return Universities::withCount(['subjects'])
                          ->orderBy('subjects_count', 'desc')
                          ->limit(10)
                          ->get();
    }
}