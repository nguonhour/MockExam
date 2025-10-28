<?php

namespace App\Http\Controllers;

use App\Models\student_results;
use App\Models\Exam_attempts;
use App\Models\Exams;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class StudentResultsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['admin'])->except(['show', 'myResults']);
    }

    protected function getSearchableFields()
    {
        return ['exam.exam_name', 'user.name', 'user.email'];
    }

    /**
     * Display listing of student results (Admin view)
     */
    public function index(Request $request)
    {
        $query = student_results::with(['user', 'exam.category', 'attempt']);
        
        // Apply filters
        $query = $this->applyFilters($query, $request);
        
        if ($request->filled('exam_id')) {
            $query->where('exam_id', $request->exam_id);
        }
        
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }
        
        if ($request->filled('is_passed')) {
            $query->where('is_passed', $request->boolean('is_passed'));
        }
        
        if ($request->filled('score_min')) {
            $query->where('score', '>=', $request->score_min);
        }
        
        if ($request->filled('score_max')) {
            $query->where('score', '<=', $request->score_max);
        }

        $results = $query->orderBy('created_at', 'desc')->paginate(20);
        
        // Get filter options
        $exams = Exams::select('id', 'exam_name')->get();
        
        if ($request->wantsJson()) {
            return $this->successResponse($results);
        }
        
        return view('admin.student-results.index', compact('results', 'exams'));
    }

    /**
     * Display specific result
     */
    public function show(student_results $result)
    {
        // Check permission
        if (Auth::user()->role !== 'admin' && Auth::id() !== $result->user_id) {
            abort(403, 'Unauthorized access');
        }

        $result->load([
            'user', 
            'exam.category', 
            'attempt.details.question.options',
            'attempt.details' => function($query) {
                $query->orderBy('question_order');
            }
        ]);

        // Calculate detailed statistics
        $stats = $this->calculateDetailedStats($result);

        if (request()->wantsJson()) {
            return $this->successResponse(['result' => $result, 'stats' => $stats]);
        }

        return view('student.results.show', compact('result', 'stats'));
    }

    /**
     * Get my results (Student view)
     */
    public function myResults(Request $request)
    {
        $query = student_results::where('user_id', Auth::id())
            ->with(['exam.category', 'attempt']);
        
        // Apply filters
        if ($request->filled('exam_id')) {
            $query->where('exam_id', $request->exam_id);
        }
        
        if ($request->filled('is_passed')) {
            $query->where('is_passed', $request->boolean('is_passed'));
        }

        $results = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Get user statistics
        $userStats = $this->getUserStatistics(Auth::id());
        
        if ($request->wantsJson()) {
            return $this->successResponse(['results' => $results, 'stats' => $userStats]);
        }
        
        return view('student.results.index', compact('results', 'userStats'));
    }

    /**
     * Calculate result (Called after exam completion)
     */
    public function calculateResult(Exam_attempts $attempt)
    {
        DB::beginTransaction();
        try {
            $exam = $attempt->exam;
            $details = $attempt->details()->with('question')->get();
            
            $totalQuestions = $details->count();
            $correctAnswers = 0;
            $totalPoints = 0;
            $earnedPoints = 0;
            
            // Calculate scores
            foreach ($details as $detail) {
                $question = $detail->question;
                $totalPoints += $question->points ?? 1;
                
                if ($detail->is_correct) {
                    $correctAnswers++;
                    $earnedPoints += $question->points ?? 1;
                }
            }
            
            $percentage = $totalQuestions > 0 ? ($correctAnswers / $totalQuestions) * 100 : 0;
            $pointsPercentage = $totalPoints > 0 ? ($earnedPoints / $totalPoints) * 100 : 0;
            
            // Use points percentage if available, otherwise use question percentage
            $finalScore = $totalPoints > 0 ? $pointsPercentage : $percentage;
            
            // Determine pass/fail
            $passingScore = $exam->passing_score ?? 60;
            $isPassed = $finalScore >= $passingScore;
            
            // Determine grade
            $grade = $this->calculateGrade($finalScore);
            
            // Create or update result
            $result = student_results::updateOrCreate(
                [
                    'user_id' => $attempt->user_id,
                    'exam_id' => $attempt->exam_id,
                    'attempt_id' => $attempt->id,
                ],
                [
                    'score' => round($finalScore, 2),
                    'total_questions' => $totalQuestions,
                    'correct_answers' => $correctAnswers,
                    'wrong_answers' => $totalQuestions - $correctAnswers,
                    'total_points' => $totalPoints,
                    'earned_points' => $earnedPoints,
                    'percentage' => round($percentage, 2),
                    'grade' => $grade,
                    'is_passed' => $isPassed,
                    'time_taken' => $attempt->time_taken,
                    'completion_date' => now(),
                ]
            );
            
            // Update attempt status
            $attempt->update([
                'status' => 'completed',
                'completed_at' => now(),
                'final_score' => $finalScore
            ]);
            
            DB::commit();
            
            return $result;
            
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Recalculate result (for regrading)
     */
    public function recalculateResult(student_results $result, $newAnswerKeys = null)
    {
        DB::beginTransaction();
        try {
            $attempt = $result->attempt;
            $exam = $attempt->exam;
            $details = $attempt->details()->with('question')->get();
            
            // If new answer keys provided, update correct answers
            if ($newAnswerKeys) {
                foreach ($details as $detail) {
                    $questionId = $detail->question_id;
                    $correctAnswer = $newAnswerKeys[$questionId] ?? null;
                    
                    if ($correctAnswer !== null) {
                        $isCorrect = $detail->selected_answer == $correctAnswer;
                        $detail->update(['is_correct' => $isCorrect]);
                    }
                }
                
                // Reload details with updated values
                $details = $attempt->details()->with('question')->get();
            }
            
            // Recalculate scores using the same logic as calculateResult
            $totalQuestions = $details->count();
            $correctAnswers = $details->where('is_correct', true)->count();
            $totalPoints = $details->sum('question.points');
            $earnedPoints = $details->where('is_correct', true)->sum('question.points');
            
            $percentage = $totalQuestions > 0 ? ($correctAnswers / $totalQuestions) * 100 : 0;
            $pointsPercentage = $totalPoints > 0 ? ($earnedPoints / $totalPoints) * 100 : 0;
            $finalScore = $totalPoints > 0 ? $pointsPercentage : $percentage;
            
            $passingScore = $exam->passing_score ?? 60;
            $isPassed = $finalScore >= $passingScore;
            $grade = $this->calculateGrade($finalScore);
            
            // Update result
            $result->update([
                'score' => round($finalScore, 2),
                'correct_answers' => $correctAnswers,
                'wrong_answers' => $totalQuestions - $correctAnswers,
                'earned_points' => $earnedPoints,
                'percentage' => round($percentage, 2),
                'grade' => $grade,
                'is_passed' => $isPassed,
                'recalculated_at' => now(),
            ]);
            
            DB::commit();
            
            return $result;
            
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
     * Calculate grade based on score
     */
    private function calculateGrade($score)
    {
        if ($score >= 90) return 'A+';
        if ($score >= 85) return 'A';
        if ($score >= 80) return 'A-';
        if ($score >= 75) return 'B+';
        if ($score >= 70) return 'B';
        if ($score >= 65) return 'B-';
        if ($score >= 60) return 'C+';
        if ($score >= 55) return 'C';
        if ($score >= 50) return 'C-';
        if ($score >= 45) return 'D';
        return 'F';
    }

    /**
     * Calculate detailed statistics for a result
     */
    private function calculateDetailedStats($result)
    {
        $attempt = $result->attempt;
        $details = $attempt->details;
        
        return [
            'accuracy' => $result->total_questions > 0 ? 
                round(($result->correct_answers / $result->total_questions) * 100, 1) : 0,
            'time_per_question' => $details->count() > 0 ? 
                round($result->time_taken / $details->count(), 1) : 0,
            'questions_by_difficulty' => $this->getQuestionsByDifficulty($details),
            'category_performance' => $this->getCategoryPerformance($details),
            'time_distribution' => $this->getTimeDistribution($details),
        ];
    }

    /**
     * Get user statistics
     */
    private function getUserStatistics($userId)
    {
        return [
            'total_attempts' => student_results::where('user_id', $userId)->count(),
            'passed_exams' => student_results::where('user_id', $userId)->where('is_passed', true)->count(),
            'average_score' => student_results::where('user_id', $userId)->avg('score') ?? 0,
            'best_score' => student_results::where('user_id', $userId)->max('score') ?? 0,
            'recent_activity' => student_results::where('user_id', $userId)
                ->where('created_at', '>=', now()->subDays(30))
                ->count(),
        ];
    }

    /**
     * Get questions breakdown by difficulty
     */
    private function getQuestionsByDifficulty($details)
    {
        return $details->groupBy('question.difficulty_level')
            ->map(function($group) {
                return [
                    'total' => $group->count(),
                    'correct' => $group->where('is_correct', true)->count()
                ];
            });
    }

    /**
     * Get performance by category
     */
    private function getCategoryPerformance($details)
    {
        return $details->groupBy('question.category.name')
            ->map(function($group) {
                $total = $group->count();
                $correct = $group->where('is_correct', true)->count();
                return [
                    'total' => $total,
                    'correct' => $correct,
                    'percentage' => $total > 0 ? round(($correct / $total) * 100, 1) : 0
                ];
            });
    }

    /**
     * Get time distribution
     */
    private function getTimeDistribution($details)
    {
        $times = $details->pluck('time_taken')->filter();
        
        if ($times->isEmpty()) {
            return null;
        }
        
        return [
            'average' => round($times->avg(), 1),
            'min' => $times->min(),
            'max' => $times->max(),
            'total' => $times->sum()
        ];
    }

    /**
     * Export results to CSV
     */
    public function export(Request $request)
    {
        $query = student_results::with(['user', 'exam.category', 'attempt']);
        
        // Apply same filters as index
        $query = $this->applyFilters($query, $request);
        
        $results = $query->get();
        
        $filename = 'student_results_' . now()->format('Y_m_d_H_i_s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];
        
        $callback = function() use ($results) {
            $file = fopen('php://output', 'w');
            
            fputcsv($file, [
                'Student Name', 'Email', 'Exam', 'Category', 'Score', 'Grade', 
                'Passed', 'Correct Answers', 'Total Questions', 'Time Taken', 'Date'
            ]);
            
            foreach ($results as $result) {
                fputcsv($file, [
                    $result->user->name,
                    $result->user->email,
                    $result->exam->exam_name,
                    $result->exam->category->name ?? 'N/A',
                    $result->score,
                    $result->grade,
                    $result->is_passed ? 'Yes' : 'No',
                    $result->correct_answers,
                    $result->total_questions,
                    $result->time_taken . ' seconds',
                    $result->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get results statistics
     */
    public function statistics(Request $request)
    {
        $query = student_results::query();
        
        // Apply date filters
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        $stats = [
            'total_results' => $query->count(),
            'passed_count' => $query->where('is_passed', true)->count(),
            'failed_count' => $query->where('is_passed', false)->count(),
            'average_score' => round($query->avg('score'), 2),
            'grade_distribution' => $query->select('grade', DB::raw('count(*) as count'))
                ->groupBy('grade')
                ->pluck('count', 'grade'),
            'score_ranges' => [
                '90-100' => $query->whereBetween('score', [90, 100])->count(),
                '80-89' => $query->whereBetween('score', [80, 89])->count(),
                '70-79' => $query->whereBetween('score', [70, 79])->count(),
                '60-69' => $query->whereBetween('score', [60, 69])->count(),
                'below_60' => $query->where('score', '<', 60)->count(),
            ],
            'top_performers' => $query->with('user')
                ->orderBy('score', 'desc')
                ->limit(10)
                ->get(['user_id', 'score', 'exam_id']),
        ];
        
        return $this->successResponse($stats);
    }
}