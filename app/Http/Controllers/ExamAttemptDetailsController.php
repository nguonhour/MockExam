<?php

namespace App\Http\Controllers;

use App\Models\Exam_attempt_details;
use App\Models\Exam_attempts;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExamAttemptDetailsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth']);
    }

    public function index(Request $request)
    {
        $query = Exam_attempt_details::with(['attempt.user', 'attempt.exam', 'question']);
        
        // Only admins can see all details, users can only see their own
        if (Auth::user()->role !== 'admin' && Auth::user()->role !== 'super_admin') {
            $query->whereHas('attempt', function($q) {
                $q->where('user_id', Auth::id());
            });
        }

        if ($request->filled('attempt_id')) {
            $query->where('attempt_id', $request->attempt_id);
        }

        if ($request->filled('is_correct')) {
            $query->where('is_correct', $request->boolean('is_correct'));
        }

        $details = $query->orderBy('question_order')->paginate(20);

        return view('exam-attempt-details.index', compact('details'));
    }

    public function show(Exam_attempt_details $detail)
    {
        // Check permission
        if (Auth::user()->role !== 'admin' && 
            Auth::user()->role !== 'super_admin' && 
            Auth::id() !== $detail->attempt->user_id) {
            abort(403, 'Unauthorized access');
        }

        $detail->load(['attempt.user', 'attempt.exam', 'question.options']);

        return view('exam-attempt-details.show', compact('detail'));
    }

    public function getByAttempt($attemptId)
    {
        $attempt = Exam_attempts::findOrFail($attemptId);
        
        // Check permission
        if (Auth::user()->role !== 'admin' && 
            Auth::user()->role !== 'super_admin' && 
            Auth::id() !== $attempt->user_id) {
            abort(403, 'Unauthorized access');
        }

        $details = Exam_attempt_details::where('attempt_id', $attemptId)
            ->with(['question.options'])
            ->orderBy('question_order')
            ->get();

        return $this->successResponse($details);
    }

    public function updateAnswer(Request $request, Exam_attempt_details $detail)
    {
        // Only allow updates for ongoing attempts by the attempt owner
        if ($detail->attempt->status !== 'in_progress' || 
            Auth::id() !== $detail->attempt->user_id) {
            return $this->errorResponse('Cannot update answer for this attempt');
        }

        $validated = $request->validate([
            'selected_answer' => 'required|string',
            'time_taken' => 'nullable|integer|min:0'
        ]);

        // Check if answer is correct
        $question = $detail->question;
        $isCorrect = $validated['selected_answer'] === $question->correct_answer;

        $detail->update([
            'selected_answer' => $validated['selected_answer'],
            'is_correct' => $isCorrect,
            'time_taken' => $validated['time_taken'] ?? $detail->time_taken,
            'answered_at' => now()
        ]);

        return $this->successResponse($detail, 'Answer updated successfully');
    }
}