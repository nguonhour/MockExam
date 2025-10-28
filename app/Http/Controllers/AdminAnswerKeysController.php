<?php

namespace App\Http\Controllers;

use App\Models\admin_answer_keys;
use App\Services\AnswerKeyHistoryService;
use Illuminate\Http\Request;

class AdminAnswerKeysController extends Controller
{
    protected $historyService;

    public function __construct(AnswerKeyHistoryService $historyService)
    {
        $this->middleware(['auth', 'admin']);
        $this->historyService = $historyService;
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'answer_keys' => 'required|array',
            'reason' => 'nullable|string|max:500'
        ]);

        $answerKey = admin_answer_keys::create($validated);

        // Log the creation
        $this->historyService->logChange(
            $answerKey, 
            'created', 
            null, 
            $validated['answer_keys'],
            $validated['reason'] ?? 'Initial answer key creation'
        );

        return redirect()->route('admin.answer-keys.index')
            ->with('success', 'Answer key created successfully.');
    }

    public function update(Request $request, $id)
    {
        $answerKey = admin_answer_keys::findOrFail($id);
        $oldAnswerKeys = $answerKey->answer_keys;

        $validated = $request->validate([
            'answer_keys' => 'required|array',
            'reason' => 'required|string|max:500'
        ]);

        $answerKey->update($validated);

        // Log the update
        $this->historyService->logChange(
            $answerKey,
            'updated',
            $oldAnswerKeys,
            $validated['answer_keys'],
            $validated['reason']
        );

        return redirect()->route('admin.answer-keys.index')
            ->with('success', 'Answer key updated successfully.');
    }

}