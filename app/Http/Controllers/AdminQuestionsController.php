<?php

namespace App\Http\Controllers;

use App\Models\Questions;
use App\Models\Exams;
use App\Models\admin_edit_questions;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminQuestionsController extends Controller
{
    public function index(Request $request)
    {
        // Admin can only see questions from exams they created
        $query = Questions::whereHas('exam', function($q) {
            $q->where('created_by', Auth::id());
        })->with(['exam', 'exam.category']);
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        // Filter by exam (only admin's exams)
        if ($request->filled('exam_id')) {
            $query->where('exam_id', $request->exam_id);
        }
        
        $questions = $query->orderBy('created_at', 'desc')->paginate(15);
        
        // Only get admin's exams for filter dropdown
        $exams = Exams::where('created_by', Auth::id())->with('category')->get();

        return view('admin.questions.index', compact('questions', 'exams'));
    }

    public function create()
    {
        // Admin can only create questions for their own exams
        $exams = Exams::where('created_by', Auth::id())
                      ->where('is_active', true)
                      ->with('category')
                      ->get();
        
        if ($exams->isEmpty()) {
            return redirect()->route('admin.exams.create')
                           ->with('info', 'You need to create an exam first before adding questions.');
        }
        
        return view('admin.questions.create', compact('exams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'question_type' => 'required|in:multiple_choice,true_false,essay,fill_blank',
            'choices' => 'required_if:question_type,multiple_choice|array|min:2',
            'choices.*' => 'required_if:question_type,multiple_choice|string',
            'correct_answer' => 'required|string',
            'explanation' => 'nullable|string',
            'points' => 'required|numeric|min:0.1',
            'time_limit' => 'nullable|integer|min:1',
            'difficulty_level' => 'required|in:easy,medium,hard',
            'order' => 'required|integer|min:1',
        ]);

        // Verify admin owns this exam
        $exam = Exams::where('id', $validated['exam_id'])
                     ->where('created_by', Auth::id())
                     ->firstOrFail();

        DB::beginTransaction();
        try {
            $question = Questions::create($validated);

            // Update exam question count
            $exam->increment('total_questions');

            // Log the creation
            admin_edit_questions::create([
                'admin_id' => Auth::id(),
                'exam_id' => $question->exam_id,
                'question_id' => $question->id,
                'actions' => 'created',
                'new_data' => $question->toArray(),
                'edit_reason' => 'Admin created new question',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();

            return redirect()->route('admin.questions.index')
                           ->with('success', 'Question created successfully');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Failed to create question: ' . $e->getMessage()])->withInput();
        }
    }

    public function show(Questions $question)
    {
        // Verify admin owns this question's exam
        if ($question->exam->created_by !== Auth::id()) {
            abort(403, 'Unauthorized access to this question.');
        }

        $question->load(['exam', 'exam.category']);
        return view('admin.questions.show', compact('question'));
    }

    public function edit(Questions $question)
    {
        // Verify admin owns this question's exam
        if ($question->exam->created_by !== Auth::id()) {
            abort(403, 'Unauthorized access to this question.');
        }

        $exams = Exams::where('created_by', Auth::id())
                      ->where('is_active', true)
                      ->with('category')
                      ->get();
        
        return view('admin.questions.edit', compact('question', 'exams'));
    }

    public function update(Request $request, Questions $question)
    {
        // Verify admin owns this question's exam
        if ($question->exam->created_by !== Auth::id()) {
            abort(403, 'Unauthorized access to this question.');
        }

        $oldData = $question->toArray();
        
        $validated = $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'question_type' => 'required|in:multiple_choice,true_false,essay,fill_blank',
            'choices' => 'required_if:question_type,multiple_choice|array|min:2',
            'choices.*' => 'required_if:question_type,multiple_choice|string',
            'correct_answer' => 'required|string',
            'explanation' => 'nullable|string',
            'points' => 'required|numeric|min:0.1',
            'time_limit' => 'nullable|integer|min:1',
            'difficulty_level' => 'required|in:easy,medium,hard',
            'order' => 'required|integer|min:1',
        ]);

        // Verify admin owns the target exam as well
        $exam = Exams::where('id', $validated['exam_id'])
                     ->where('created_by', Auth::id())
                     ->firstOrFail();

        DB::beginTransaction();
        try {
            $question->update($validated);

            // Log the update
            admin_edit_questions::create([
                'admin_id' => Auth::id(),
                'exam_id' => $question->exam_id,
                'question_id' => $question->id,
                'actions' => 'updated',
                'old_data' => $oldData,
                'new_data' => $question->fresh()->toArray(),
                'changes_made' => array_diff_assoc($validated, $oldData),
                'edit_reason' => $request->input('edit_reason', 'Admin updated question'),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();

            return redirect()->route('admin.questions.index')
                           ->with('success', 'Question updated successfully');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Failed to update question: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(Questions $question)
    {
        // Verify admin owns this question's exam
        if ($question->exam->created_by !== Auth::id()) {
            abort(403, 'Unauthorized access to this question.');
        }

        DB::beginTransaction();
        try {
            $examId = $question->exam_id;
            
            // Log the deletion
            admin_edit_questions::create([
                'admin_id' => Auth::id(),
                'exam_id' => $question->exam_id,
                'question_id' => $question->id,
                'actions' => 'deleted',
                'old_data' => $question->toArray(),
                'edit_reason' => 'Admin deleted question',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            $question->delete();

            // Update exam question count
            $exam = Exams::find($examId);
            if ($exam) {
                $exam->decrement('total_questions');
            }

            DB::commit();

            return redirect()->route('admin.questions.index')
                           ->with('success', 'Question deleted successfully');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Failed to delete question: ' . $e->getMessage()]);
        }
    }

    public function toggleStatus(Questions $question)
    {
        // Verify admin owns this question's exam
        if ($question->exam->created_by !== Auth::id()) {
            abort(403, 'Unauthorized access to this question.');
        }

        $question->update(['is_active' => !$question->is_active]);
        
        $status = $question->is_active ? 'activated' : 'deactivated';
        
        return redirect()->back()->with('success', "Question {$status} successfully");
    }

    public function reorder(Request $request)
    {
        $validated = $request->validate([
            'questions' => 'required|array',
            'questions.*.id' => 'required|exists:questions,id',
            'questions.*.order' => 'required|integer|min:1'
        ]);

        DB::beginTransaction();
        try {
            foreach ($validated['questions'] as $questionData) {
                $question = Questions::find($questionData['id']);
                
                // Verify admin owns this question's exam
                if ($question->exam->created_by !== Auth::id()) {
                    continue; // Skip unauthorized questions
                }
                
                $question->update(['order' => $questionData['order']]);
            }

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Questions reordered successfully']);
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['success' => false, 'message' => 'Failed to reorder questions'], 500);
        }
    }

    public function preview(Questions $question)
    {
        // Verify admin owns this question's exam
        if ($question->exam->created_by !== Auth::id()) {
            abort(403, 'Unauthorized access to this question.');
        }

        return view('admin.questions.preview', compact('question'));
    }
}