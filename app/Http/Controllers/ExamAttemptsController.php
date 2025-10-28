<?php

namespace App\Http\Controllers;

use App\Models\Exam_attempts;
use App\Models\Exam_attempt_details;
use App\Models\Exams;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExamAttemptsController extends Controller
{
    public function index(Request $request)
    {
        $query = Exam_attempts::with(['user', 'exam.category', 'result']);
        
        // Admin can see all attempts, users can only see their own
        if (!Auth::user()->hasRole(['super_admin', 'admin'])) {
            $query->where('user_id', Auth::id());
        }
        
        // Filter by exam
        if ($request->filled('exam_id')) {
            $query->where('exam_id', $request->exam_id);
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        // Filter by user (admin only)
        if ($request->filled('user_id') && Auth::user()->hasRole(['super_admin', 'admin'])) {
            $query->where('user_id', $request->user_id);
        }
        
        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('started_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('started_at', '<=', $request->date_to);
        }
        
        $attempts = $query->orderBy('started_at', 'desc')->paginate(20);
        
        // Get filter options for admin
        $exams = [];
        $users = [];
        
        if (Auth::user()->hasRole(['super_admin', 'admin'])) {
            $exams = Exams::select('id', 'title')->get();
            $users = User::select('id', 'name')->get();
        }
        
        return view('exam-attempts.index', compact('attempts', 'exams', 'users'));
    }

    public function show(Exam_attempts $attempt)
    {
        // Check permissions
        if (!Auth::user()->hasRole(['super_admin', 'admin']) && $attempt->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this exam attempt.');
        }

        $attempt->load([
            'user', 
            'exam.category', 
            'result',
            'details.question',
            'details' => function($query) {
                $query->orderBy('question_order');
            }
        ]);

        return view('exam-attempts.show', compact('attempt'));
    }

    public function destroy(Exam_attempts $attempt)
    {
        // Only super admin can delete attempts
        if (!Auth::user()->hasRole('super_admin')) {
            abort(403, 'Unauthorized action.');
        }

        DB::beginTransaction();
        try {
            // Delete related result if exists
            if ($attempt->result) {
                $attempt->result->delete();
            }
            
            // Delete attempt details
            $attempt->details()->delete();
            
            // Delete attempt
            $attempt->delete();
            
            DB::commit();
            
            return redirect()->route('exam-attempts.index')
                ->with('success', 'Exam attempt deleted successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to delete exam attempt: ' . $e->getMessage());
        }
    }

    public function reset(Exam_attempts $attempt)
    {
        // Only admin and super admin can reset attempts
        if (!Auth::user()->hasRole(['super_admin', 'admin'])) {
            abort(403, 'Unauthorized action.');
        }

        if ($attempt->status !== 'in_progress') {
            return back()->with('error', 'Can only reset in-progress attempts.');
        }

        DB::beginTransaction();
        try {
            // Reset attempt details
            $attempt->details()->update([
                'user_answer' => null,
                'is_correct' => null,
                'answered_at' => null,
            ]);
            
            // Reset attempt timing
            $attempt->update([
                'started_at' => now(),
            ]);
            
            DB::commit();
            
            return back()->with('success', 'Exam attempt reset successfully.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to reset exam attempt: ' . $e->getMessage());
        }
    }

    public function forceSubmit(Exam_attempts $attempt)
    {
        // Only admin and super admin can force submit
        if (!Auth::user()->hasRole(['super_admin', 'admin'])) {
            abort(403, 'Unauthorized action.');
        }

        if ($attempt->status !== 'in_progress') {
            return back()->with('error', 'Attempt is not in progress.');
        }

        // Use the same logic from ExamsController
        $examController = new ExamsController();
        
        try {
            $result = $examController->submit($attempt->exam, $attempt);
            return redirect()->route('exam-attempts.show', $attempt)
                ->with('success', 'Exam attempt force submitted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Failed to force submit: ' . $e->getMessage());
        }
    }

    public function bulkAction(Request $request)
    {
        // Only super admin can perform bulk actions
        if (!Auth::user()->hasRole('super_admin')) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'attempt_ids' => 'required|array',
            'attempt_ids.*' => 'exists:exam_attempts,id',
            'action' => 'required|in:delete,force_submit',
        ]);

        $attempts = Exam_attempts::whereIn('id', $validated['attempt_ids'])->get();
        $successCount = 0;
        $errorCount = 0;

        DB::beginTransaction();
        try {
            foreach ($attempts as $attempt) {
                try {
                    switch ($validated['action']) {
                        case 'delete':
                            if ($attempt->result) {
                                $attempt->result->delete();
                            }
                            $attempt->details()->delete();
                            $attempt->delete();
                            break;
                            
                        case 'force_submit':
                            if ($attempt->status === 'in_progress') {
                                $examController = new ExamsController();
                                $examController->submit($attempt->exam, $attempt);
                            }
                            break;
                    }
                    $successCount++;
                } catch (\Exception $e) {
                    $errorCount++;
                }
            }
            
            DB::commit();
            
            $message = "Bulk action completed. Success: {$successCount}";
            if ($errorCount > 0) {
                $message .= ", Errors: {$errorCount}";
            }
            
            return back()->with('success', $message);
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Bulk action failed: ' . $e->getMessage());
        }
    }

    public function analytics()
    {
        // Only admin and super admin can view analytics
        if (!Auth::user()->hasRole(['super_admin', 'admin'])) {
            abort(403, 'Unauthorized access.');
        }

        $totalAttempts = Exam_attempts::count();
        $completedAttempts = Exam_attempts::where('status', 'completed')->count();
        $inProgressAttempts = Exam_attempts::where('status', 'in_progress')->count();
        $abandonedAttempts = Exam_attempts::where('status', 'abandoned')->count();

        // Monthly attempts trend
        $monthlyAttempts = Exam_attempts::selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as count')
            ->where('created_at', '>=', now()->subMonths(12))
            ->groupBy('year', 'month')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->get();

        // Top performing exams
        $topExams = Exams::withCount(['attempts' => function($query) {
                $query->where('status', 'completed');
            }])
            ->orderBy('attempts_count', 'desc')
            ->limit(10)
            ->get();

        // Average completion time by exam
        $examCompletionTimes = Exams::with(['attempts' => function($query) {
                $query->where('status', 'completed');
            }])
            ->get()
            ->map(function($exam) {
                $avgTime = $exam->attempts->avg('time_taken');
                return [
                    'exam_title' => $exam->title,
                    'avg_time_minutes' => $avgTime ? round($avgTime / 60, 2) : 0,
                    'total_attempts' => $exam->attempts->count(),
                ];
            })
            ->filter(function($item) {
                return $item['total_attempts'] > 0;
            })
            ->sortByDesc('total_attempts')
            ->take(10);

        return view('exam-attempts.analytics', compact(
            'totalAttempts',
            'completedAttempts', 
            'inProgressAttempts',
            'abandonedAttempts',
            'monthlyAttempts',
            'topExams',
            'examCompletionTimes'
        ));
    }

    public function export(Request $request)
    {
        // Only admin and super admin can export
        if (!Auth::user()->hasRole(['super_admin', 'admin'])) {
            abort(403, 'Unauthorized access.');
        }

        $query = Exam_attempts::with(['user', 'exam', 'result']);

        // Apply same filters as index
        if ($request->filled('exam_id')) {
            $query->where('exam_id', $request->exam_id);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('started_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('started_at', '<=', $request->date_to);
        }
        
        $attempts = $query->orderBy('started_at', 'desc')->get();
        
        $csvData = [];
        $csvData[] = [
            'ID',
            'User Name',
            'User Email',
            'Exam Title',
            'Status',
            'Started At',
            'Completed At',
            'Time Taken (minutes)',
            'Score (%)',
            'Passed',
            'IP Address'
        ];
        
        foreach ($attempts as $attempt) {
            $csvData[] = [
                $attempt->id,
                $attempt->user->name,
                $attempt->user->email,
                $attempt->exam->title,
                $attempt->status,
                $attempt->started_at->format('Y-m-d H:i:s'),
                $attempt->completed_at ? $attempt->completed_at->format('Y-m-d H:i:s') : '',
                $attempt->time_taken ? round($attempt->time_taken / 60, 2) : '',
                $attempt->result ? $attempt->result->score : '',
                $attempt->result ? ($attempt->result->is_passed ? 'Yes' : 'No') : '',
                $attempt->ip_address,
            ];
        }
        
        $filename = 'exam_attempts_' . date('Y-m-d_H-i-s') . '.csv';
        
        return response()->streamDownload(function() use ($csvData) {
            $handle = fopen('php://output', 'w');
            foreach ($csvData as $row) {
                fputcsv($handle, $row);
            }
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}