<?php

namespace App\Http\Controllers;

use App\Models\Leaderboards;
use App\Models\Exams;
use App\Models\student_results;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LeaderboardsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
        $this->middleware(['admin'])->except(['index', 'show']);
    }

    public function index(Request $request)
    {
        $query = Leaderboards::with(['exam', 'user']);
        
        if ($request->filled('exam_id')) {
            $query->where('exam_id', $request->exam_id);
        }

        $leaderboards = $query->orderBy('rank')->paginate(20);
        $exams = Exams::select('id', 'exam_name')->get();

        return view('leaderboards.index', compact('leaderboards', 'exams'));
    }

    public function show(Exams $exam)
    {
        $leaderboard = Leaderboards::where('exam_id', $exam->id)
            ->with('user')
            ->orderBy('rank')
            ->limit(50)
            ->get();

        return view('leaderboards.show', compact('exam', 'leaderboard'));
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'exam_id' => 'required|exists:exams,id'
        ]);

        $examId = $validated['exam_id'];

        DB::beginTransaction();
        try {
            // Clear existing leaderboard for this exam
            Leaderboards::where('exam_id', $examId)->delete();

            // Get top results for this exam
            $results = student_results::where('exam_id', $examId)
                ->where('is_passed', true)
                ->with('user')
                ->orderBy('score', 'desc')
                ->orderBy('time_taken', 'asc')
                ->limit(100)
                ->get();

            $rank = 1;
            foreach ($results as $result) {
                Leaderboards::create([
                    'exam_id' => $examId,
                    'user_id' => $result->user_id,
                    'rank' => $rank,
                    'score' => $result->score,
                    'time_taken' => $result->time_taken,
                    'completion_date' => $result->completion_date
                ]);
                $rank++;
            }

            DB::commit();

            return $this->successResponse(null, 'Leaderboard generated successfully');

        } catch (\Exception $e) {
            DB::rollback();
            return $this->errorResponse('Failed to generate leaderboard: ' . $e->getMessage());
        }
    }

    public function destroy(Leaderboards $leaderboard)
    {
        $leaderboard->delete();

        return $this->successResponse(null, 'Leaderboard entry deleted successfully');
    }
}