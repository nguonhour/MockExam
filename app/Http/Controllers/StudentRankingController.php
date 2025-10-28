<?php

namespace App\Http\Controllers;

use App\Models\student_ranking;
use App\Models\Exams;
use App\Models\student_results;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class StudentRankingController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function index(Request $request)
    {
        $userId = Auth::id();

        $query = student_ranking::where('student_id', $userId)
            ->with(['exam', 'category']);
        
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $rankings = $query->orderBy('overall_rank')->paginate(15);

        // Get user statistics
        $stats = [
            'total_exams_taken' => student_results::where('user_id', $userId)->count(),
            'exams_passed' => student_results::where('user_id', $userId)->where('is_passed', true)->count(),
            'average_score' => student_results::where('user_id', $userId)->avg('score') ?? 0,
            'best_rank' => student_ranking::where('student_id', $userId)->min('overall_rank') ?? 0,
            'top_10_count' => student_ranking::where('student_id', $userId)->where('overall_rank', '<=', 10)->count(),
        ];

        return view('student.rankings.index', compact('rankings', 'stats'));
    }

    public function show(Exams $exam)
    {
        $userId = Auth::id();
        
        // Get user's ranking for this exam
        $userRanking = student_ranking::where('exam_id', $exam->id)
            ->where('student_id', $userId)
            ->first();

        // Get top 20 rankings for this exam
        $topRankings = student_ranking::where('exam_id', $exam->id)
            ->with('student')
            ->orderBy('exam_rank')
            ->limit(20)
            ->get();

        // Get rankings around user's position
        $aroundUserRankings = collect();
        if ($userRanking) {
            $aroundUserRankings = student_ranking::where('exam_id', $exam->id)
                ->with('student')
                ->where('exam_rank', '>=', max(1, $userRanking->exam_rank - 5))
                ->where('exam_rank', '<=', $userRanking->exam_rank + 5)
                ->orderBy('exam_rank')
                ->get();
        }

        return view('student.rankings.show', compact(
            'exam', 'userRanking', 'topRankings', 'aroundUserRankings'
        ));
    }

    /**
     * Update rankings (Admin function)
     */
    public function updateRankings($examId = null)
    {
        DB::beginTransaction();
        try {
            if ($examId) {
                $this->updateExamRankings($examId);
            } else {
                // Update all exam rankings
                $exams = Exams::pluck('id');
                foreach ($exams as $examId) {
                    $this->updateExamRankings($examId);
                }
            }

            // Update overall rankings
            $this->updateOverallRankings();

            DB::commit();
            return $this->successResponse(null, 'Rankings updated successfully');

        } catch (\Exception $e) {
            DB::rollback();
            return $this->errorResponse('Failed to update rankings: ' . $e->getMessage());
        }
    }

    private function updateExamRankings($examId)
    {
        // Get all results for this exam, ordered by score and time
        $results = student_results::where('exam_id', $examId)
            ->where('is_passed', true)
            ->orderBy('score', 'desc')
            ->orderBy('time_taken', 'asc')
            ->get();

        $rank = 1;
        foreach ($results as $result) {
            student_ranking::updateOrCreate(
                [
                    'student_id' => $result->user_id,
                    'exam_id' => $examId,
                ],
                [
                    'category_id' => $result->exam->category_id,
                    'score' => $result->score,
                    'time_taken' => $result->time_taken,
                    'exam_rank' => $rank,
                    'completion_date' => $result->completion_date,
                ]
            );
            $rank++;
        }
    }

    private function updateOverallRankings()
    {
        // Calculate overall rankings based on average score and total exams passed
        $overallStats = student_ranking::select('student_id')
            ->selectRaw('AVG(score) as avg_score')
            ->selectRaw('COUNT(*) as exams_passed')
            ->selectRaw('AVG(exam_rank) as avg_rank')
            ->groupBy('student_id')
            ->orderBy('avg_score', 'desc')
            ->orderBy('exams_passed', 'desc')
            ->orderBy('avg_rank', 'asc')
            ->get();

        $overallRank = 1;
        foreach ($overallStats as $stat) {
            student_ranking::where('student_id', $stat->student_id)
                ->update(['overall_rank' => $overallRank]);
            $overallRank++;
        }
    }
}