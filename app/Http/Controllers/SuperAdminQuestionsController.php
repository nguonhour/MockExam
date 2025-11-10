<?php

namespace App\Http\Controllers;

use App\Models\Questions;
use App\Models\Exams;
use App\Models\Categories;
use App\Models\admin_edit_questions;
use App\Models\Universities;
use App\Models\Subjects;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\QuestionsImport;
use App\Models\question_options;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;

class SuperAdminQuestionsController extends Controller
{
    public function index(Request $request)
    {
        $query = Questions::with(['exam', 
                                            'exam.category',
                                            'subject',
                                            'subject.university',
                                            'subject.category',
                                            'options'=>function($q){
                                                $q->orderBy('sort_order');
                                            }
                                        ]);

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('question_type', 'like', "%{$search}%")
                  ->orWhere('difficulty_level', 'like', "%{$search}%")
                  ->orWhereHas('exam', function($examQuery) use ($search) {
                      $examQuery->where('title', 'like', "%{$search}%");
                  })
                  ->orWhereHas('subject', function($subjectQuery) use ($search) {
                      $subjectQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('code', 'like', "%{$search}%");
                })
                // Search in university name
                ->orWhereHas('subject.university', function($universityQuery) use ($search) {
                      $universityQuery->where('name', 'like', "%{$search}%")
                                    ->orWhere('code', 'like', "%{$search}%");
                });
            });
        }
        
        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }
        // Filter by university
        if ($request->filled('university_id')) {
            $query->whereHas('subject', function($q) use ($request) {
                $q->where('university_id', $request->university_id);
            });
        }
        
        // Filter by subject
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }
        // Filter by exam
        if ($request->filled('exam_id')) {
            $query->where('exam_id', $request->exam_id);
        }
        
        // Filter by category (can come from exam or subject)
        if ($request->filled('category_id')) {
            $query->where(function($q) use ($request) {
                // Check exam category
                $q->whereHas('exam', function($examQuery) use ($request) {
                    $examQuery->where('category_id', $request->category_id);
                })
                // Or check subject category
                ->orWhereHas('subject', function($subjectQuery) use ($request) {
                    $subjectQuery->where('category_id', $request->category_id);
                });
            });
        }

        // Filter by question type
        if ($request->filled('question_type')) {
            $query->where('question_type', $request->question_type);
        }
        
        // Filter by difficulty
        if ($request->filled('difficulty_level')) {
            $query->where('difficulty_level', $request->difficulty_level);
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        // Date range filter
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortDirection = $request->get('sort_direction', 'desc');
        
        $allowedSorts = ['created_at', 'title', 'question_type', 'difficulty_level', 'points', 'updated_at'];
        if (in_array($sortBy, $allowedSorts)) {
            $query->orderBy($sortBy, $sortDirection);
        } else {
            $query->orderBy('created_at', 'desc');
        }
        
        // $questions = $query->paginate(15)->withQueryString();
        $questions = $query->orderBy('created_at','desc')->paginate(15);
        // $questions = Questions::with('question_options')->orderBy('created_at','desc')->paginate(15);

        
        // Get filter data
        $universities = Universities::active()->orderBy('name')->get();
        $subjects = Subjects::active()->with('university')->orderBy('name')->get();
        $exams = Exams::with('category')->orderBy('title')->get();
        $categories = Categories::active()->orderBy('name')->get();
        
        // Question statistics
        $stats = [
            'total_questions' => Questions::count(),
            'active_questions' => Questions::where('is_active', true)->count(),
            'inactive_questions' => Questions::where('is_active', false)->count(),
            'today_questions' => Questions::whereDate('created_at', Carbon::today())->count(),
            'this_week_questions' => Questions::whereBetween('created_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])->count(),
            'by_type' => Questions::select('question_type', DB::raw('count(*) as count'))
                                ->groupBy('question_type')
                                ->pluck('count', 'question_type')
                                ->toArray(),
            'by_difficulty' => Questions::select('difficulty_level', DB::raw('count(*) as count'))
                                        ->groupBy('difficulty_level')
                                        ->pluck('count', 'difficulty_level')
                                        ->toArray(),
            'by_university' => Questions::join('subjects', 'questions.subject_id', '=', 'subjects.id')
                                       ->join('universities', 'subjects.university_id', '=', 'universities.id')
                                       ->select('universities.name', DB::raw('count(*) as count'))
                                       ->groupBy('universities.name')
                                       ->limit(10)
                                       ->pluck('count', 'name')
                                       ->toArray()
        ];

        return view('super_admin.questions.index', compact(
            'questions', 
            'universities', 
            'subjects', 
            'exams', 
            'categories', 
            'stats'
        ));
    }
    public function create(Request $request){
        // Get all countries from universities
        $countries = Universities::distinct()->pluck('country')->filter()->sort()->values();
        
        // Get all active universities with their country
        $universities = Universities::where('is_active', true)
                                   ->orderBy('name')
                                   ->get();

        // Get all active subjects with university relationship
        $subjects = Subjects::where('is_active', true)
                           ->orderBy('name')
                           ->get();

        // Get all active exams with subject relationship
        $exams = Exams::where('is_active', true)
                     ->orderBy('title')
                     ->get();

        // Get all active categories
        $categories = Categories::where('is_active', true)->orderBy('name')->get();

        return view('super_admin.questions.create', compact(
            'countries',
            'universities',
            'subjects',
            'exams',
            'categories'
        ));
    }
    public function store(Request $request){

        $validator = Validator::make($request->all(), [
            'exam_id'       => 'required|exists:exams,id',
            'university_id' => 'required|exists:universities,id',
            'subject_id'    => 'required|exists:subjects,id',
            'category_id'   => 'required|exists:categories,id',
            'country'      => 'required|exists:universities,country',
            'title'         => 'required|string|max:255',
            'description'   => 'nullable|string',
            'question_type' => 'required|in:multiple_choice,true_false,short_answer,fill_in_blank',
            'choices'       => 'required_if:question_type,multiple_choice,true_false|array|min:2',
            'choices.*'     => 'required_if:question_type,multiple_choice,true_false|string|max:255',
            // 'correct_answer'=> 'required|string',
            'explanation'   => 'nullable|string',
            'points'        => 'required|numeric|min:0.1',
            'time_limit'    => 'nullable|integer|min:1',
            'difficulty'    => 'nullable|in:easy,medium,hard',
            'order'         => 'required|integer|min:1',
            'is_active'     => 'boolean',
            'tags'          => 'nullable|string|max:255',
            'marks'         => 'nullable|numeric|min:0',
            'difficulty_level' => 'required|in:easy,medium,hard',
            'image'         => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',

            // For multiple choice
            'options' => 'required_if:question_type,multiple_choice|array|min:2',
            'options.*.text' => 'required_if:question_type,multiple_choice|string',
            'options.*.label' => 'required_if:question_type,multiple_choice|string',
            'correct_option' => 'required_if:question_type,multiple_choice,true_false',
            
            'correct_answer' => 'required_if:question_type,short_answer,essay,fill_in_blank|string',
            'case_sensitive' => 'nullable|boolean',

            'question_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'question_audio' => 'nullable|mimes:mp3,wav|max:10240'
        ]);

        // Custom validation messages
        $validator->setCustomMessages([
            'title.required' => 'Question title is required',
            'title.min' => 'Question title must be at least 5 characters',
            'description.required' => 'Question description is required',
            'description.min' => 'Question description must be at least 10 characters',
            'options.required_if' => 'Options are required for multiple choice questions',
            'correct_option.required_if' => 'You must select the correct answer',
            'correct_answer.required_if' => 'Correct answer is required for this question type'
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $validated = $validator->validated();

        // Handle image upload
        if ($request->hasFile('image')) {
            $validated['image_url'] = $request->file('image')->store('question_images', 'public');
        }

        $validated['created_by'] = Auth::id(); 
        $validated['is_active'] = $request->has('is_active');

        // Clean up options
        if (isset($validated['options'])) {
            $validated['options'] = array_filter($validated['options'], fn($opt) => !empty($opt));
        }

        DB::beginTransaction();

        try {
            // Handle file uploads
            $media = [];
            if ($request->hasFile('question_image')) {
                $imagePath = $request->file('question_image')->store('questions/images', 'public');
                $media['image'] = $imagePath;
            }
            
            if ($request->hasFile('question_audio')) {
                $audioPath = $request->file('question_audio')->store('questions/audio', 'public');
                $media['audio'] = $audioPath;
            }

            // Prepare question data
            $questionData = [
                'title' => $validated['title'],
                'description' => $validated['description'],
                'question_type' => $validated['question_type'],
                'difficulty_level' => $validated['difficulty_level'],
                'explanation' => $validated['explanation'] ?? null,
                'points' => $validated['points'],
                'time_limit' => $validated['time_limit'] ?? null,
                'tags' => isset($validated['tags']) ? explode(',', trim($validated['tags'])) : null,
                'media' => !empty($media) ? $media : null,
                'subject_id' => $validated['subject_id'],
                'exam_id' => $validated['exam_id'] ?? null,
                'is_active' => $validated['is_active'] ?? true,
                'sort_order' => $validated['sort_order'] ?? 0,
                'created_by' => Auth::id(),
                'choices' => json_encode([]), // Default to empty JSON array
            ];
            
            // Add choices for multiple choice and true/false questions
            if (isset($validated['choices']) && in_array($validated['question_type'], ['multiple_choice', 'true_false'])) {
                $questionData['choices'] = json_encode($validated['choices']);
            }
            
            // Add correct_answer for non-multiple-choice questions
            if (isset($validated['correct_answer']) && !in_array($validated['question_type'], ['multiple_choice', 'true_false'])) {
                $questionData['correct_answer'] = $validated['correct_answer'];
            }
            
            // Add correct_option for multiple choice and true/false
            if (isset($validated['correct_option']) && in_array($validated['question_type'], ['multiple_choice', 'true_false'])) {
                $questionData['correct_answer'] = $validated['correct_option'];
            }

            $question = Questions::create($questionData);

            // Handle options based on question type
            if ($validated['question_type'] === 'multiple_choice') {
                $this->storeMultipleChoiceOptions($question, $validated);
            } elseif ($validated['question_type'] === 'true_false') {
                $this->storeTrueFalseOptions($question, $validated);
            } elseif (in_array($validated['question_type'], ['short_answer', 'essay', 'fill_in_blank'])) {
                $this->storeTextAnswer($question, $validated);
            }

            // Update exam question count if exam is specified
            if ($validated['exam_id']) {
                $exam = Exams::find($validated['exam_id']);
                if ($exam) {
                    $exam->increment('total_questions');
                }
            }

            // Log the creation
            admin_edit_questions::create([
                'admin_id' => Auth::id(),
                'exam_id' => $question->exam_id,
                'question_id' => $question->id,
                'actions' => 'created',
                'new_data' => $question->toArray(),
                'edit_reason' => 'Initial creation',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();

            return redirect()->route('super-admin.questions.index')
                             ->with('success', 'Question created successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Question creation failed: ' . $e->getMessage(), [
                'user_id' => Auth::id(),
                'request_data' => $request->except(['question_image', 'question_audio'])
            ]);
            
            return back()->withErrors(['error' => 'Failed to create question: ' . $e->getMessage()])->withInput();
        }

    }
    private function storeMultipleChoiceOptions(Questions $question, array $validated)
    {
        foreach ($validated['options'] as $index => $optionData) {
            question_options::create([
                'question_id' => $question->id,
                'option_text' => $optionData['text'],
                'option_label' => $optionData['label'],
                'is_correct' => $validated['correct_option'] == ($index + 1),
                'sort_order' => $index + 1,
            ]);
        }
    }

    private function storeTrueFalseOptions(Questions $question, array $validated)
    {
        $correctAnswer = $validated['correct_option'];

        question_options::create([
            'question_id' => $question->id,
            'option_text' => 'True',
            'option_label' => 'T',
            'is_correct' => $correctAnswer === 'true',
            'sort_order' => 1,
        ]);

        question_options::create([
            'question_id' => $question->id,
            'option_text' => 'False',
            'option_label' => 'F',
            'is_correct' => $correctAnswer === 'false',
            'sort_order' => 2,
        ]);
    }

    private function storeTextAnswer(Questions $question, array $validated)
    {
        $additionalData = [];
        if (isset($validated['case_sensitive'])) {
            $additionalData['case_sensitive'] = $validated['case_sensitive'];
        }

        question_options::create([
            'question_id' => $question->id,
            'option_text' => $validated['correct_answer'],
            'option_label' => 'ANSWER',
            'is_correct' => true,
            'sort_order' => 1,
            'explanation' => json_encode($additionalData)
        ]);
    }
    public function show(Questions $question)
    {
        try {
            $question->load([
                'exam', 
                'exam.category',
                'subject',
                'subject.university',
                'subject.category',
                'options' => function($q) {
                    $q->orderBy('sort_order');
                }
            ]);
            
            $analytics = $this->getQuestionAnalytics($question);
            
            return view('super_admin.questions.show', compact('question', 'analytics'));
        } catch (\Exception $e) {
            Log::error('Error loading question details: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to load question details']);
        }
    }
    public function edit(Questions $question)
    {
        try {
            $question->load(['options', 'subject', 'exam']);
            
            $exams = Exams::with('category')->where('is_active', true)->get();
            $universities = Universities::active()->orderBy('name')->get();
            $categories = Categories::where('is_active', true)->get();
            $subjects = Subjects::active()->with(['university', 'category'])->orderBy('name')->get();
            
            return view('super_admin.questions.edit', compact('question', 'exams', 'universities', 'categories', 'subjects'));
        } catch (\Exception $e) {
            Log::error('Error loading edit page: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to load question for editing']);
        }
    }
    public function update(Request $request, Questions $question)
    {
        $oldData = $question->toArray();
        
        $validated = $request->validate([
            'title' => 'required|string|max:255|min:5',
            'description' => 'required|string|min:10',
            'question_type' => 'required|in:multiple_choice,true_false,short_answer,essay,fill_in_blank',
            'difficulty_level' => 'required|in:easy,medium,hard',
            'points' => 'required|numeric|min:0.25|max:100',
            'explanation' => 'nullable|string|max:2000',
            'time_limit' => 'nullable|integer|min:10|max:3600',
            'is_active' => 'boolean',
            'exam_id' => 'nullable|exists:exams,id',
            'subject_id' => 'required|exists:subjects,id',
        ]);

        DB::beginTransaction();
        try {
            $question->update($validated);

            // Update options if question type changed or options were modified
            if ($request->has('options') && is_array($request->options)) {
                // Delete existing options
                $question->options()->delete();
                
                // Recreate options based on type
                if ($validated['question_type'] === 'multiple_choice') {
                    $this->storeMultipleChoiceOptions($question, $request->all());
                } elseif ($validated['question_type'] === 'true_false') {
                    $this->storeTrueFalseOptions($question, $request->all());
                }
            }

            // Log the update
            admin_edit_questions::create([
                'admin_id' => Auth::id(),
                'exam_id' => $question->exam_id,
                'question_id' => $question->id,
                'action' => 'updated',
                'old_data' => $oldData,
                'new_data' => $question->fresh()->toArray(),
                'changes_made' => array_diff_assoc($validated, $oldData),
                'edit_reason' => $request->input('edit_reason', 'Super Admin updated question'),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();

            return redirect()->route('super-admin.questions.index')
                           ->with('success', 'Question updated successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Question update failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to update question: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(Questions $question)
    {
        DB::beginTransaction();
        try {
            $examId = $question->exam_id;
            
            // Delete associated files if any
            if ($question->media) {
                foreach ($question->media as $type => $path) {
                    Storage::disk('public')->delete($path);
                }
            }
            
            // Log the deletion before deleting
            admin_edit_questions::create([
                'admin_id' => Auth::id(),
                'exam_id' => $question->exam_id,
                'question_id' => $question->id,
                'action' => 'deleted',
                'old_data' => $question->toArray(),
                'edit_reason' => 'Super Admin deleted question',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            // Delete options first (due to foreign key constraints)
            $question->options()->delete();
            
            // Delete the question
            $question->delete();

            // Update exam question count
            if ($examId) {
                $exam = Exams::find($examId);
                if ($exam && $exam->total_questions > 0) {
                    $exam->decrement('total_questions');
                }
            }

            DB::commit();

            return redirect()->route('super-admin.questions.index')
                           ->with('success', 'Question deleted successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Question deletion failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to delete question: ' . $e->getMessage()]);
        }
    }

    public function toggleStatus(Questions $question)
    {
        try {
            $question->update(['is_active' => !$question->is_active]);
            
            $status = $question->is_active ? 'activated' : 'deactivated';
            
            // Log the status change
            admin_edit_questions::create([
                'admin_id' => Auth::id(),
                'exam_id' => $question->exam_id,
                'question_id' => $question->id,
                'action' => 'status_changed',
                'new_data' => ['is_active' => $question->is_active],
                'edit_reason' => "Question {$status}",
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
            
            return redirect()->back()->with('success', "Question {$status} successfully!");
        } catch (\Exception $e) {
            Log::error('Status toggle failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to change question status']);
        }
    }

    public function bulkDelete(Request $request)
    {
        $validated = $request->validate([
            'question_ids' => 'required|array|min:1',
            'question_ids.*' => 'exists:questions,id'
        ]);

        DB::beginTransaction();
        try {
            $questions = Questions::whereIn('id', $validated['question_ids'])->get();
            
            foreach ($questions as $question) {
                // Log each deletion
                admin_edit_questions::create([
                    'admin_id' => Auth::id(),
                    'exam_id' => $question->exam_id,
                    'question_id' => $question->id,
                    'action' => 'bulk_deleted',
                    'old_data' => $question->toArray(),
                    'edit_reason' => 'Super Admin bulk deleted questions',
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);

                // Delete associated files
                if ($question->media) {
                    foreach ($question->media as $type => $path) {
                        Storage::disk('public')->delete($path);
                    }
                }
            }

            // Delete options first
            question_options::whereIn('question_id', $validated['question_ids'])->delete();
            
            // Delete questions
            Questions::whereIn('id', $validated['question_ids'])->delete();

            // Update exam question counts
            $examIds = $questions->pluck('exam_id')->filter()->unique();
            foreach ($examIds as $examId) {
                $exam = Exams::find($examId);
                if ($exam) {
                    $currentCount = $exam->questions()->count();
                    $exam->update(['total_questions' => $currentCount]);
                }
            }

            DB::commit();

            $count = count($validated['question_ids']);
            return redirect()->back()->with('success', "{$count} questions deleted successfully!");
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Bulk delete failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to delete questions: ' . $e->getMessage()]);
        }
    }

    public function bulkActivate(Request $request)
    {
        $validated = $request->validate([
                'action' => 'required|in:delete,activate,deactivate',
                'question_ids' => 'required|array|min:1',
                'question_ids.*' => 'exists:questions,id'
            ]);

        DB::beginTransaction();
        try {
            $questions = Questions::whereIn('id', $validated['question_ids'])->get();
            $successCount = 0;
            $errorCount = 0;
            
            foreach ($questions as $question) {
                try {
                    switch ($validated['action']) {
                        case 'delete':
                            // Log the deletion
                            admin_edit_questions::create([
                                'admin_id' => Auth::id(),
                                'exam_id' => $question->exam_id,
                                'question_id' => $question->id,
                                'action' => 'bulk_deleted',
                                'old_data' => $question->toArray(),
                                'edit_reason' => 'Super Admin bulk delete',
                                'ip_address' => $request->ip(),
                                'user_agent' => $request->userAgent(),
                            ]);
                            
                            // Delete options first
                            $question->options()->delete();
                            $question->delete();
                            break;
                            
                        case 'activate':
                            $question->update(['is_active' => true]);
                            break;
                            
                        case 'deactivate':
                            $question->update(['is_active' => false]);
                            break;
                    }
                    $successCount++;
                } catch (\Exception $e) {
                    Log::error('Bulk action error for question ' . $question->id . ': ' . $e->getMessage());
                    $errorCount++;
                }
            }
            
            DB::commit();
            
            $message = "Bulk action completed. Success: {$successCount}";
            if ($errorCount > 0) {
                $message .= ", Errors: {$errorCount}";
            }
            
            return redirect()->route('super-admin.questions.index')
                        ->with('success', $message);
                        
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Bulk action failed: ' . $e->getMessage());
            return back()->with('error', 'Bulk action failed: ' . $e->getMessage());
        }
    }

    public function bulkDeactivate(Request $request)
    {
        $validated = $request->validate([
            'question_ids' => 'required|array|min:1',
            'question_ids.*' => 'exists:questions,id'
        ]);

        try {
            $updated = Questions::whereIn('id', $validated['question_ids'])->update(['is_active' => false]);
            return redirect()->back()->with('success', "{$updated} questions deactivated successfully!");
        } catch (\Exception $e) {
            Log::error('Bulk deactivate failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to deactivate questions']);
        }
    }

    public function duplicate(Questions $question)
    {
        DB::beginTransaction();
        try {
            $newQuestion = $question->replicate();
            $newQuestion->title = $question->title . ' (Copy)';
            $newQuestion->created_by = Auth::id();
            $newQuestion->save();

            // Duplicate options
            foreach ($question->options as $option) {
                $newOption = $option->replicate();
                $newOption->question_id = $newQuestion->id;
                $newOption->save();
            }

            DB::commit();
            return redirect()->back()->with('success', 'Question duplicated successfully!');
        } catch (\Exception $e) {
            DB::rollback();
            Log::error('Question duplication failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to duplicate question']);
        }
    }

    private function getQuestionAnalytics(Questions $question)
    {
        try {
            // Get analytics from exam attempts
            $attempts = DB::table('exam_attempt_details')
                         ->where('question_id', $question->id)
                         ->get();

            $totalAttempts = $attempts->count();
            $correctAttempts = $attempts->where('is_correct', true)->count();
            $averageTime = $attempts->avg('time_taken') ?? 0;

            return [
                'total_attempts' => $totalAttempts,
                'correct_attempts' => $correctAttempts,
                'correct_percentage' => $totalAttempts > 0 ? round(($correctAttempts / $totalAttempts) * 100, 2) : 0,
                'average_time' => round($averageTime, 2),
                'difficulty_rating' => $question->difficulty_level,
                'last_attempted' => $attempts->max('created_at'),
                'most_selected_option' => $this->getMostSelectedOption($question->id),
            ];
        } catch (\Exception $e) {
            Log::error('Analytics calculation failed: ' . $e->getMessage());
            return [
                'total_attempts' => 0,
                'correct_attempts' => 0,
                'correct_percentage' => 0,
                'average_time' => 0,
                'difficulty_rating' => $question->difficulty_level,
            ];
        }
    }

    private function getMostSelectedOption($questionId)
    {
        try {
            return DB::table('exam_attempt_details')
                     ->where('question_id', $questionId)
                     ->select('selected_answer', DB::raw('count(*) as count'))
                     ->groupBy('selected_answer')
                     ->orderBy('count', 'desc')
                     ->first();
        } catch (\Exception $e) {
            return null;
        }
    }

    // API endpoint for subject loading
    public function getSubjectsByUniversity($universityId)
    {
        try {
            $subjects = Subjects::where('university_id', $universityId)
                               ->where('is_active', true)
                               ->with('category')
                               ->orderBy('name')
                               ->get(['id', 'name', 'code', 'credits', 'level', 'category_id']);

            return response()->json($subjects);
        } catch (\Exception $e) {
            Log::error('Failed to load subjects: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to load subjects'], 500);
        }
    }

    public function getUniversitiesByCountry($country)
    {
        $universities = universities::where('country', $country)
                                   ->where('is_active', true)
                                   ->orderBy('name')
                                   ->get(['id', 'name', 'code']);
        
        return response()->json($universities);
    }

    // API endpoint for getting subjects by university
    // public function getSubjectsByUniversity($universityId)
    // {
    //     $subjects = subjects::where('university_id', $universityId)
    //                        ->where('is_active', true)
    //                        ->orderBy('name')
    //                        ->get(['id', 'name', 'code']);
        
    //     return response()->json($subjects);
    // }

    // API endpoint for getting exams by subject
    public function getExamsBySubject($subjectId)
    {
        $exams = exams::where('subject_id', $subjectId)
                     ->where('is_active', true)
                     ->orderBy('title')
                     ->get(['id', 'title', 'level']);
        
        return response()->json($exams);
    }
    
}
