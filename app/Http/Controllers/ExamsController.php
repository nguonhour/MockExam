<?php

namespace App\Http\Controllers;

use App\Models\Exams;
use App\Models\Categories;
use App\Models\Exam_attempts;
use App\Models\Exam_attempt_details;
use App\Models\student_results;
use App\Http\Controllers\ExamAttemptsController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ExamsController extends Controller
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
        
        return view('exams.index', compact('exams', 'categories', 'userAttempts'));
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
                return redirect()->route('exams.take', [$exam, $ongoingAttempt]);
            }
        }
        
        $stats = [
            'total_questions' => $exam->questions->count(),
            'total_points' => $exam->questions->sum('points'),
            'average_score' => student_results::where('exam_id', $exam->id)->avg('score') ?? 0,
            'total_attempts' => Exam_attempts::where('exam_id', $exam->id)->count(),
        ];
        
        return view('exams.show', compact('exam', 'userAttempts', 'canTakeExam', 'maxAttemptsReached', 'stats'));
    }

    public function start(Exams $exam)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('message', 'Please login to take the exam.');
        }

        if (!$exam->is_active) {
            return redirect()->route('exams.index')->with('error', 'This exam is not available.');
        }

        // Check if user has reached max attempts
        $userAttempts = Exam_attempts::where('user_id', Auth::id())
            ->where('exam_id', $exam->id)
            ->count();
            
        if ($exam->max_attempts && $userAttempts >= $exam->max_attempts) {
            return redirect()->route('exams.show', $exam)
                ->with('error', 'You have reached the maximum number of attempts for this exam.');
        }
        
        // Check for ongoing attempt
        $ongoingAttempt = Exam_attempts::where('user_id', Auth::id())
            ->where('exam_id', $exam->id)
            ->where('status', 'in_progress')
            ->first();
            
        if ($ongoingAttempt) {
            return redirect()->route('exams.take', [$exam, $ongoingAttempt]);
        }

        DB::beginTransaction();
        try {
            // Create new attempt
            $attempt = Exam_attempts::create([
                'user_id' => Auth::id(),
                'exam_id' => $exam->id,
                'started_at' => now(),
                'status' => 'in_progress',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            // Load questions
            $questions = $exam->questions()
                ->where('is_active', true)
                ->orderBy('order')
                ->get();

            if ($exam->setting && $exam->setting->shuffle_questions) {
                $questions = $questions->shuffle();
            }

            // Create attempt details for each question
            foreach ($questions as $index => $question) {
                Exam_attempt_details::create([
                    'attempt_id' => $attempt->id,
                    'question_id' => $question->id,
                    'question_order' => $index + 1,
                ]);
            }

            DB::commit();

            return redirect()->route('exams.take', [$exam, $attempt]);
        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->route('exams.show', $exam)
                ->with('error', 'Failed to start exam. Please try again.');
        }
    }

    public function take(Exams $exam, Exam_attempts $attempt)
    {
        // Verify attempt belongs to current user
        if ($attempt->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this exam attempt.');
        }

        if ($attempt->status !== 'in_progress') {
            return redirect()->route('exams.result', [$exam, $attempt]);
        }

        // Check if exam time has expired
        $exam->load('setting');
        if ($exam->setting && $exam->setting->time_limit_minutes) {
            $timeLimit = $exam->setting->time_limit_minutes * 60; // Convert to seconds
            $timeElapsed = $attempt->started_at->diffInSeconds(now());
            
            if ($timeElapsed >= $timeLimit) {
                // Auto-submit exam
                return $this->submit($exam, $attempt, new Request());
            }
        }

        // Get current question
        $currentQuestionIndex = request()->get('q', 1) - 1;
        
        $attemptDetails = $attempt->details()
            ->with('question')
            ->orderBy('question_order')
            ->get();
            
        if ($currentQuestionIndex >= $attemptDetails->count()) {
            $currentQuestionIndex = 0;
        }
        
        $currentDetail = $attemptDetails->get($currentQuestionIndex);
        $currentQuestion = $currentDetail->question;
        
        // Shuffle choices if enabled
        $choices = [];
        if ($currentQuestion->question_type === 'multiple_choice') {
            $choices = is_array($currentQuestion->choices) 
                ? $currentQuestion->choices 
                : json_decode($currentQuestion->choices, true);
                
            if ($exam->setting && $exam->setting->shuffle_choices && is_array($choices)) {
                shuffle($choices);
            }
        }
        
        $timeRemaining = null;
        if ($exam->setting && $exam->setting->time_limit_minutes) {
            $timeLimit = $exam->setting->time_limit_minutes * 60;
            $timeElapsed = $attempt->started_at->diffInSeconds(now());
            $timeRemaining = max(0, $timeLimit - $timeElapsed);
        }
        
        return view('exams.take', compact(
            'exam', 
            'attempt', 
            'attemptDetails', 
            'currentDetail', 
            'currentQuestion', 
            'choices', 
            'currentQuestionIndex', 
            'timeRemaining'
        ));
    }

    public function saveAnswer(Request $request, Exams $exam, Exam_attempts $attempt)
    {
        if ($attempt->user_id !== Auth::id() || $attempt->status !== 'in_progress') {
            return response()->json(['success' => false, 'message' => 'Invalid attempt'], 403);
        }

        $validated = $request->validate([
            'question_id' => 'required|exists:questions,id',
            'answer' => 'nullable|string',
        ]);

        $detail = Exam_attempt_details::where('attempt_id', $attempt->id)
            ->where('question_id', $validated['question_id'])
            ->first();

        if (!$detail) {
            return response()->json(['success' => false, 'message' => 'Question not found'], 404);
        }

        $detail->update([
            'user_answer' => $validated['answer'],
            'answered_at' => now(),
        ]);

        return response()->json(['success' => true, 'message' => 'Answer saved']);
    }

    public function submit(Exams $exam, Exam_attempts $attempt, Request $request = null)
    {
        if ($attempt->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this exam attempt.');
        }

        if ($attempt->status !== 'in_progress') {
            return redirect()->route('exams.result', [$exam, $attempt]);
        }

        DB::beginTransaction();
        try {
            // Calculate score
            $totalQuestions = $attempt->details()->count();
            $correctAnswers = 0;
            $totalPoints = 0;
            $earnedPoints = 0;

            foreach ($attempt->details()->with('question')->get() as $detail) {
                $question = $detail->question;
                $totalPoints += $question->points;
                
                if ($this->checkAnswer($question, $detail->user_answer)) {
                    $correctAnswers++;
                    $earnedPoints += $question->points;
                    $detail->update(['is_correct' => true]);
                } else {
                    $detail->update(['is_correct' => false]);
                }
            }

            $scorePercentage = $totalPoints > 0 ? ($earnedPoints / $totalPoints) * 100 : 0;
            $isPassed = $scorePercentage >= $exam->passing_score;

            // Update attempt
            $attempt->update([
                'completed_at' => now(),
                'status' => 'completed',
                'time_taken' => $attempt->started_at->diffInSeconds(now()),
            ]);

            // Create result
            $result = student_results::create([
                'user_id' => Auth::id(),
                'exam_id' => $exam->id,
                'attempt_id' => $attempt->id,
                'score' => $scorePercentage,
                'total_questions' => $totalQuestions,
                'correct_answers' => $correctAnswers,
                'total_points' => $totalPoints,
                'earned_points' => $earnedPoints,
                'is_passed' => $isPassed,
                'time_taken' => $attempt->time_taken,
            ]);

            DB::commit();

            return redirect()->route('exams.result', [$exam, $attempt])
                ->with('success', 'Exam submitted successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->with('error', 'Failed to submit exam. Please try again.');
        }
    }

    public function result(Exams $exam, Exam_attempts $attempt)
    {
        if ($attempt->user_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this exam result.');
        }

        if ($attempt->status !== 'completed') {
            return redirect()->route('exams.take', [$exam, $attempt]);
        }

        $attempt->load([
            'result', 
            'details.question',
            'details' => function($query) {
                $query->orderBy('question_order');
            }
        ]);

        $exam->load('setting');
        
        $showAnswers = $exam->setting && $exam->setting->show_results_immediately;
        
        return view('exams.result', compact('exam', 'attempt', 'showAnswers'));
    }

    private function checkAnswer($question, $userAnswer)
    {
        if (empty($userAnswer) || empty($question->correct_answer)) {
            return false;
        }

        switch ($question->question_type) {
            case 'multiple_choice':
            case 'true_false':
                return strtolower(trim($userAnswer)) === strtolower(trim($question->correct_answer));
            
            case 'fill_blank':
                // Allow for some flexibility in fill-in-the-blank answers
                $correctAnswers = explode('|', $question->correct_answer);
                foreach ($correctAnswers as $correct) {
                    if (strtolower(trim($userAnswer)) === strtolower(trim($correct))) {
                        return true;
                    }
                }
                return false;
            
            case 'essay':
                // Essay questions need manual grading, return false for now
                return false;
            
            default:
                return false;
        }
    }

    public function history()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $attempts = Exam_attempts::where('user_id', Auth::id())
            ->with(['exam.category', 'result'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return view('exams.history', compact('attempts'));
    }

    public function leaderboard(Exams $exam)
    {
        $leaderboard = student_results::where('exam_id', $exam->id)
            ->where('is_passed', true)
            ->with('user')
            ->orderBy('score', 'desc')
            ->orderBy('time_taken', 'asc')
            ->take(50)
            ->get();

        return view('exams.leaderboard', compact('exam', 'leaderboard'));
    }
}