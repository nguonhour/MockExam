<?php

namespace App\Services;

use App\Models\admin_answer_keys_histories;
use App\Models\Exam_attempts;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AnswerKeyHistoryService
{
    /**
     * Log answer key changes
     */
    public function logChange($answerKey, $action, $oldData = null, $newData = null, $reason = null)
    {
        $affectedQuestions = $this->getAffectedQuestions($oldData, $newData);
        $affectedAttemptsCount = $this->countAffectedAttempts($answerKey->exam_id, $affectedQuestions);
        $requiresRegrading = $this->determineIfRegradingRequired($action, $affectedQuestions);

        return admin_answer_keys_histories::create([
            'admin_id' => Auth::id(),
            'answer_key_id' => $answerKey->id,
            'exam_id' => $answerKey->exam_id,
            'action' => $action,
            'old_answer_keys' => $oldData,
            'new_answer_keys' => $newData,
            'affected_questions' => $affectedQuestions,
            'changed_reason' => $reason,
            'requires_regrading' => $requiresRegrading,
            'affected_attempts_count' => $affectedAttemptsCount
        ]);
    }

    /**
     * Get questions affected by the change
     */
    private function getAffectedQuestions($oldData, $newData)
    {
        if (!$oldData || !$newData) {
            return [];
        }

        $affected = [];
        foreach ($newData as $questionId => $newAnswer) {
            $oldAnswer = $oldData[$questionId] ?? null;
            if ($oldAnswer !== $newAnswer) {
                $affected[] = $questionId;
            }
        }

        return $affected;
    }

    /**
     * Count exam attempts that would be affected
     */
    private function countAffectedAttempts($examId, $affectedQuestions)
    {
        if (empty($affectedQuestions)) {
            return 0;
        }

        return Exam_attempts::where('exam_id', $examId)
            ->where('status', 'completed')
            ->count();
    }

    /**
     * Determine if regrading is required
     */
    private function determineIfRegradingRequired($action, $affectedQuestions)
    {
        return in_array($action, ['updated']) && !empty($affectedQuestions);
    }

    /**
     * Process regrading for affected attempts
     */
    public function processRegrading($historyId)
    {
        $history = admin_answer_keys_histories::findOrFail($historyId);
        
        if (!$history->requires_regrading) {
            return false;
        }

        DB::transaction(function() use ($history) {
            // Get all affected attempts
            $attempts = Exam_attempts::where('exam_id', $history->exam_id)
                ->where('status', 'completed')
                ->get();

            foreach ($attempts as $attempt) {
                $this->regradeAttempt($attempt, $history->new_answer_keys);
            }

            // Mark as processed
            $history->update(['requires_regrading' => false]);
        });

        return true;
    }

    /**
     * Regrade a single attempt
     */
    private function regradeAttempt($attempt, $newAnswerKeys)
    {
        // This would contain the logic to recalculate scores
        // based on new answer keys
        // Implementation depends on your exam grading system
    }
}