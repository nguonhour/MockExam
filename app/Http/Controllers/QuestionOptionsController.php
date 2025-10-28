<?php

namespace App\Http\Controllers;

use App\Models\question_options;
use App\Models\Questions;
use Illuminate\Http\Request;

class QuestionOptionsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin'])->except(['getByExam']);
    }

    public function index(Request $request)
    {
        $query = question_options::with('question');
        
        if ($request->filled('question_id')) {
            $query->where('question_id', $request->question_id);
        }

        $options = $query->paginate(20);
        $questions = Questions::select('id', 'question_text')->get();

        return view('admin.question-options.index', compact('options', 'questions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'question_id' => 'required|exists:questions,id',
            'option_text' => 'required|string',
            'is_correct' => 'boolean',
            'explanation' => 'nullable|string',
            'order' => 'nullable|integer|min:1'
        ]);

        question_options::create($validated);

        return $this->successResponse(null, 'Option created successfully');
    }

    public function update(Request $request, question_options $option)
    {
        $validated = $request->validate([
            'option_text' => 'required|string',
            'is_correct' => 'boolean',
            'explanation' => 'nullable|string',
            'order' => 'nullable|integer|min:1'
        ]);

        $option->update($validated);

        return $this->successResponse($option, 'Option updated successfully');
    }

    public function destroy(question_options $option)
    {
        $option->delete();

        return $this->successResponse(null, 'Option deleted successfully');
    }

    public function getByExam($examId)
    {
        $options = question_options::whereHas('question', function($query) use ($examId) {
            $query->where('exam_id', $examId);
        })->with('question')->get();

        return $this->successResponse($options);
    }
}