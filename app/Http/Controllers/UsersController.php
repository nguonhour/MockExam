<?php
// filepath: /Users/macbook/Documents/php-learn/project/mock/app/Http/Controllers/UserController.php

namespace App\Http\Controllers;

use App\Models\Exams;
use App\Models\Categories;
use App\Models\Exam_attempts;
use App\Models\student_results;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UsersController extends Controller
{
    public function index(Request $request)
    {
        $query = Exams::with(['category', 'questions' => function($q) {
            $q->where('is_active', true);
        }])->where('is_active', true);
        
        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        
        // Filter by level
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }
        
        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        $exams = $query->paginate(12);
        $categories = Categories::where('is_active', true)->get();
        
        // Get user's attempt counts for each exam
        $userAttempts = [];
        if (Auth::check()) {
            $userAttempts = Exam_attempts::where('user_id', Auth::id())
                ->whereIn('exam_id', $exams->pluck('id'))
                ->select('exam_id', DB::raw('count(*) as attempt_count'))
                ->groupBy('exam_id')
                ->pluck('attempt_count', 'exam_id')
                ->toArray();
        }
        
        return view('user.index', compact('exams', 'categories', 'userAttempts'));
    }

    public function show(Exams $exam)
    {
        if (!$exam->is_active) {
            abort(404, 'Exam not found or not available.');
        }

        $exam->load(['category', 'setting', 'questions' => function($query) {
            $query->where('is_active', true)->orderBy('order');
        }]);
        
        // Get user's previous attempts
        $userAttempts = [];
        $canTakeExam = true;
        $maxAttemptsReached = false;
        
        if (Auth::check()) {
            $userAttempts = Exam_attempts::where('user_id', Auth::id())
                ->where('exam_id', $exam->id)
                ->with('result')
                ->orderBy('created_at', 'desc')
                ->get();
                
            // Check if user can take exam
            if ($exam->max_attempts && $userAttempts->count() >= $exam->max_attempts) {
                $canTakeExam = false;
                $maxAttemptsReached = true;
            }
            
            // Check if there's an ongoing attempt
            $ongoingAttempt = $userAttempts->where('status', 'in_progress')->first();
            if ($ongoingAttempt) {
                return redirect()->route('user.exams.take', [$exam, $ongoingAttempt]);
            }
        }
        
        $stats = [
            'total_questions' => $exam->questions->count(),
            'total_points' => $exam->questions->sum('points'),
            'average_score' => student_results::where('exam_id', $exam->id)->avg('score') ?? 0,
            'total_attempts' => Exam_attempts::where('exam_id', $exam->id)->count(),
        ];
        
        return view('user.show', compact('exam', 'userAttempts', 'canTakeExam', 'maxAttemptsReached', 'stats'));
    }

    public function dashboard()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        
        // Get user statistics
        $stats = [
            'total_attempts' => Exam_attempts::where('user_id', $user->id)->count(),
            'completed_exams' => Exam_attempts::where('user_id', $user->id)->where('status', 'completed')->count(),
            'passed_exams' => student_results::where('user_id', $user->id)->where('is_passed', true)->count(),
            'average_score' => student_results::where('user_id', $user->id)->avg('score') ?? 0,
        ];
        
        // Recent attempts
        $recentAttempts = Exam_attempts::where('user_id', $user->id)
            ->with(['exam.category', 'result'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Performance by category
        $categoryPerformance = DB::table('student_results')
            ->join('exams', 'student_results.exam_id', '=', 'exams.id')
            ->join('categories', 'exams.category_id', '=', 'categories.id')
            ->where('student_results.user_id', $user->id)
            ->select('categories.name', DB::raw('AVG(student_results.score) as avg_score'), DB::raw('COUNT(*) as attempts'))
            ->groupBy('categories.id', 'categories.name')
            ->orderBy('avg_score', 'desc')
            ->get();
        
        return view('user.dashboard', compact('stats', 'recentAttempts', 'categoryPerformance'));
    }

    public function results()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $results = student_results::where('user_id', Auth::id())
            ->with(['exam.category', 'attempt'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('user.results', compact('results'));
    }
}