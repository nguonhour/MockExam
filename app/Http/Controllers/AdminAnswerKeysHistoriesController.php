<?php

namespace App\Http\Controllers;

use App\Models\admin_answer_keys_histories;
use App\Models\Exams;
use App\Models\AdminAnswerKeys;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminAnswerKeysHistoriesController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    /**
     * Display a listing of answer key histories
     */
    public function index(Request $request)
    {
        $query = admin_answer_keys_histories::with(['exam', 'admin', 'answerKey'])
            ->recent();

        // Apply filters
        if ($request->filled('exam_id')) {
            $query->forExam($request->exam_id);
        }

        if ($request->filled('action')) {
            $query->byAction($request->action);
        }

        if ($request->filled('admin_id')) {
            $query->byAdmin($request->admin_id);
        }

        if ($request->filled('requires_regrading')) {
            $query->requiresRegrading();
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $histories = $query->paginate(15)->appends($request->query());

        // Get filter options
        $exams = Exams::select('id', 'exam_name')->get();
        $actions = admin_answer_keys_histories::distinct()->pluck('action');
        $admins = DB::table('users')
            ->join('admin_answer_keys_histories', 'users.id', '=', 'admin_answer_keys_histories.admin_id')
            ->select('users.id', 'users.name')
            ->distinct()
            ->get();

        return view('admin.answer-keys-histories.index', compact(
            'histories', 'exams', 'actions', 'admins'
        ));
    }

    /**
     * Display the specified history record
     */
    public function show($id)
    {
        $history = admin_answer_keys_histories::with(['exam', 'admin', 'answerKey'])
            ->findOrFail($id);

        return view('admin.answer-keys-histories.show', compact('history'));
    }

    /**
     * Create a new history record (used internally)
     */
    public static function createHistory($data)
    {
        return admin_answer_keys_histories::create([
            'admin_id' => Auth::id(),
            'answer_key_id' => $data['answer_key_id'],
            'exam_id' => $data['exam_id'],
            'action' => $data['action'],
            'old_answer_keys' => $data['old_answer_keys'] ?? null,
            'new_answer_keys' => $data['new_answer_keys'] ?? null,
            'affected_questions' => $data['affected_questions'] ?? [],
            'changed_reason' => $data['changed_reason'] ?? null,
            'requires_regrading' => $data['requires_regrading'] ?? false,
            'affected_attempts_count' => $data['affected_attempts_count'] ?? 0
        ]);
    }

    /**
     * Get statistics for dashboard
     */
    public function getStatistics()
    {
        $stats = [
            'total_changes' => admin_answer_keys_histories::count(),
            'recent_changes' => admin_answer_keys_histories::whereDate('created_at', today())->count(),
            'requiring_regrading' => admin_answer_keys_histories::requiresRegrading()->count(),
            'actions_breakdown' => admin_answer_keys_histories::select('action', DB::raw('count(*) as count'))
                ->groupBy('action')
                ->pluck('count', 'action')
                ->toArray()
        ];

        return response()->json($stats);
    }

    /**
     * Export histories to CSV
     */
    public function export(Request $request)
    {
        $query = admin_answer_keys_histories::with(['exam', 'admin', 'answerKey']);

        // Apply same filters as index
        if ($request->filled('exam_id')) {
            $query->forExam($request->exam_id);
        }
        // ... other filters

        $histories = $query->get();

        $filename = 'answer_keys_histories_' . now()->format('Y_m_d_H_i_s') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($histories) {
            $file = fopen('php://output', 'w');
            
            // CSV headers
            fputcsv($file, [
                'ID', 'Admin', 'Exam', 'Action', 'Changed Reason', 
                'Requires Regrading', 'Affected Attempts', 'Date'
            ]);

            foreach ($histories as $history) {
                fputcsv($file, [
                    $history->id,
                    $history->admin->name ?? 'N/A',
                    $history->exam->exam_name ?? 'N/A',
                    ucfirst($history->action),
                    $history->changed_reason ?? 'N/A',
                    $history->requires_regrading ? 'Yes' : 'No',
                    $history->affected_attempts_count,
                    $history->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Bulk mark as processed (for regrading requirements)
     */
    public function bulkMarkProcessed(Request $request)
    {
        $request->validate([
            'history_ids' => 'required|array',
            'history_ids.*' => 'exists:admin_answer_keys_histories,id'
        ]);

        $updated = admin_answer_keys_histories::whereIn('id', $request->history_ids)
            ->update(['requires_regrading' => false]);

        return response()->json([
            'success' => true,
            'message' => "$updated records marked as processed."
        ]);
    }

    /**
     * Get comparison view between old and new answer keys
     */
    public function compareAnswerKeys($id)
    {
        $history = admin_answer_keys_histories::with(['exam.questions'])
            ->findOrFail($id);

        if (!$history->old_answer_keys || !$history->new_answer_keys) {
            return redirect()->back()->with('error', 'No comparison data available.');
        }

        $comparison = $this->buildComparison($history);

        return view('admin.answer-keys-histories.compare', compact('history', 'comparison'));
    }

    /**
     * Build comparison data structure
     */
    private function buildComparison($history)
    {
        $oldKeys = $history->old_answer_keys;
        $newKeys = $history->new_answer_keys;
        $comparison = [];

        foreach ($newKeys as $questionId => $newAnswer) {
            $oldAnswer = $oldKeys[$questionId] ?? null;
            
            if ($oldAnswer !== $newAnswer) {
                $comparison[] = [
                    'question_id' => $questionId,
                    'old_answer' => $oldAnswer,
                    'new_answer' => $newAnswer,
                    'changed' => true
                ];
            }
        }

        return $comparison;
    }
}