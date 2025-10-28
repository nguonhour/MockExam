<?php

namespace App\Http\Controllers;
use App\Models\Questions;
use App\Models\Exams;
use App\Models\Categories;
use App\Models\admin_edit_questions;
use App\Models\admin_edit_exams;
use App\Models\exam_settings;
use App\Models\universities;
use App\Models\subjects;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
class SuperAdminExamsController extends Controller {
    public function index(Request $request)
    {
        $query = Exams::with(['subject', 'university', 'category', 'creator', 'questions']);
        
        if ($request->filled('university_id')) {
            $query->where('university_id', $request->university_id);
        }

        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        // Filter by category
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        
        // Filter by creator
        if ($request->filled('created_by')) {
            $query->where('created_by', $request->created_by);
        }
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }
        
        $exams = $query->latest()->paginate(15);
        $categories = Categories::all();
        
        return view('super_admin.exams.index', compact('exams', 'categories'));
    }
    public function create(Request $request)
    {
        $countries = universities::distinct()->pluck('country')->filter()->sort()->values();
        $universities = collect();
        $subjects = collect();
        $categories = categories::where('is_active', true)->get();

        if ($request->filled('country')) {
            $universities = universities::where('country', $request->country)
                                      ->where('is_active', true)
                                      ->get();
        }

        if ($request->filled('university_id')) {
            $subjects = subjects::where('university_id', $request->university_id)
                               ->where('is_active', true)
                               ->get();
        }

        return view('super_admin.exams.create', compact(
            'countries',
            'universities',
            'subjects',
            'categories'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'university_id' => 'required|exists:universities,id',
            'subject_id' => 'required|exists:subjects,id',
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'level' => 'required|in:basic,mid,advanced',
            'duration_minutes' => 'required|integer|min:1',
            'passing_score' => 'required|numeric|min:0|max:100',
            'is_randomized' => 'boolean',
            'questions_per_exam' => 'nullable|integer|min:1',
            'is_published' => 'boolean',
            'max_attempts' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        // $validated['created_by'] = Auth::id();
        $validated['created_by'] = auth()->id();
        $validated['is_randomized'] = $request->has('is_randomized');
        $validated['is_published'] = $request->has('is_published');
        $validated['is_active'] = $request->has('is_active');
        $validated['total_questions'] = 0; // Will be updated when questions are added

        if ($validated['is_published']) {
            $validated['published_at'] = now();
        }
        
        DB::beginTransaction();
        try {
            $exam = Exams::create($validated);

            // Create default exam settings
            exam_settings::create([
                'exam_id' => $exam->id,
                'shuffle_questions' => $request->boolean('shuffle_questions'),
                'shuffle_choices' => $request->boolean('shuffle_choices'),
                'show_results_immediately' => $request->boolean('show_results_immediately'),
                'allow_retakes' => $request->boolean('allow_retakes'),
                'max_attempts' => $validated['max_attempts'] ?? null,
                'passing_score' => $validated['passing_score'],
                'time_limit_minutes' => $validated['duration_minutes'],
            ]);

            // Log the creation
            admin_edit_exams::create([
                'admin_id' => Auth::id(),
                'exam_id' => $exam->id,
                'actions' => 'created',
                'new_data' => $exam->toArray(),
                'edit_reason' => 'Super Admin created new exam',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();

            return redirect()->route('super-admin.exams.index')
                           ->with('success', 'Exam created successfully');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Failed to create exam: ' . $e->getMessage()])->withInput();
        }
    }
    public function show(Exams $exam)
    {
        $exam->load(['category', 'creator', 'questions', 'setting']);
        
        // Get exam statistics
        $stats = [
            'total_questions' => $exam->questions()->count(),
            'active_questions' => $exam->questions()->where('is_active', true)->count(),
            'total_attempts' => $exam->attempts()->count(),
            'completed_attempts' => $exam->attempts()->where('status', 'completed')->count(),
            'average_score' => $exam->results()->avg('score') ?? 0,
        ];
        
        return view('super_admin.exams.show', compact('exam', 'stats'));
    }

    public function edit(Exams $exam)
    {
        // $categories = Categories::orderBy('name')->get();
        // $exam->load('setting');
        // return view('super_admin.exams.edit', ['exam' => $exam, 'categories' => $categories]);
        $exam->load(['subject', 'university', 'category', 'questions']);
        
        // Get available questions for this exam's subject
        $availableQuestions = questions::where('subject_id', $exam->subject_id)
                                      ->where('university_id', $exam->university_id)
                                      ->where('is_active', true)
                                      ->whereNotIn('id', $exam->questions->pluck('id'))
                                      ->get();

        $categories = categories::where('is_active', true)->get();

        return view('super_admin.exams.edit', compact('exam', 'availableQuestions', 'categories'));
    }

    public function update(Request $request, Exams $exam)
    {
        $oldData = $exam->toArray();
        
        $validated = $request->validate([
            'university_id' => 'required|exists:universities,id',
            'subject_id' => 'required|exists:subjects,id',
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'level' => 'required|in:basic,mid,advanced',
            'duration_minutes' => 'required|integer|min:1',
            'passing_score' => 'required|numeric|min:0|max:100',
            'is_randomized' => 'boolean',
            'questions_per_exam' => 'nullable|integer|min:1',
            'is_published' => 'boolean',
            'max_attempts' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);
        $validated['is_randomized'] = $request->has('is_randomized');
        $validated['is_published'] = $request->has('is_published');
        $validated['is_active'] = $request->has('is_active');

        if ($validated['is_published'] && !$exam->published_at) {
            $validated['published_at'] = now();
        }

        DB::beginTransaction();
        try {
            $exam->update($validated);

            // Update exam settings
            $exam->setting()->updateOrCreate(
                ['exam_id' => $exam->id],
                [
                    'shuffle_questions' => $request->boolean('shuffle_questions'),
                    'shuffle_choices' => $request->boolean('shuffle_choices'),
                    'show_results_immediately' => $request->boolean('show_results_immediately'),
                    'allow_retakes' => $request->boolean('allow_retakes'),
                    'max_attempts' => $validated['max_attempts'] ?? null,
                    'passing_score' => $validated['passing_score'],
                    'time_limit_minutes' => $validated['duration_minutes'],
                ]
            );

            // Log the update
            admin_edit_exams::create([
                'admin_id' => Auth::id(),
                'exam_id' => $exam->id,
                'actions' => 'updated',
                'old_data' => $oldData,
                'new_data' => $exam->fresh()->toArray(),
                'changes_made' => array_diff_assoc($validated, $oldData),
                'edit_reason' => $request->input('edit_reason', 'Super Admin updated exam'),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();

            return redirect()->route('super-admin.exams.index')
                           ->with('success', 'Exam updated successfully');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Failed to update exam: ' . $e->getMessage()])->withInput();
        }
    }
    public function destroy(Exams $exam)
    {
        // Check if exam has attempts - prevent deletion if so
        if ($exam->attempts()->count() > 0) {
            return back()->withErrors(['error' => 'Cannot delete exam that has student attempts. You can deactivate it instead.']);
        }

        DB::beginTransaction();
        try {
            // Log the deletion
            admin_edit_exams::create([
                'admin_id' => Auth::id(),
                'exam_id' => $exam->id,
                'actions' => 'deleted',
                'old_data' => $exam->toArray(),
                'edit_reason' => 'Super Admin deleted exam',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            $exam->delete();

            DB::commit();

            return redirect()->route('super-admin.exams.index')
                           ->with('success', 'Exam deleted successfully');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Failed to delete exam: ' . $e->getMessage()]);
        }
    }
    public function toggleStatus(Exams $exam)
    {
        $exam->update(['is_active' => !$exam->is_active]);
        
        $status = $exam->is_active ? 'activated' : 'deactivated';
        
        return redirect()->back()->with('success', "Exam {$status} successfully");
    }

    public function questions(Exams $exam)
    {
        $questions = $exam->questions()->orderBy('order')->paginate(15);

        return view('super_admin.exams.questions', ['exam' => $exam, 'questions' => $questions]);
    }

    public function addQuestions(Request $request, exams $exam)
    {
        $validated = $request->validate([
            'question_ids' => 'required|array',
            'question_ids.*' => 'exists:questions,id',
        ]);

        $questionData = [];
        $order = $exam->questions()->count();

        foreach ($validated['question_ids'] as $questionId) {
            $question = questions::find($questionId);
            $questionData[$questionId] = [
                'question_order' => ++$order,
                'marks' => $question->marks,
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        $exam->questions()->attach($questionData);
        
        // Update total questions count
        $exam->update(['total_questions' => $exam->questions()->count()]);

        return redirect()
            ->route('super-admin.exams.edit', $exam)
            ->with('success', count($validated['question_ids']) . ' questions added to exam!');
    }

    // Remove question from exam
    public function removeQuestion(exams $exam, questions $question)
    {
        $exam->questions()->detach($question->id);
        
        // Reorder remaining questions
        $exam->questions()->get()->each(function ($q, $index) use ($exam) {
            $exam->questions()->updateExistingPivot($q->id, ['question_order' => $index + 1]);
        });

        // Update total questions count
        $exam->update(['total_questions' => $exam->questions()->count()]);

        return redirect()
            ->route('super-admin.exams.edit', $exam)
            ->with('success', 'Question removed from exam!');
    }

    // Randomize question order
    public function randomizeQuestions(exams $exam)
    {
        $questions = $exam->questions()->get()->shuffle();
        
        $questions->each(function ($question, $index) use ($exam) {
            $exam->questions()->updateExistingPivot($question->id, [
                'question_order' => $index + 1
            ]);
        });

        return redirect()
            ->route('super-admin.exams.edit', $exam)
            ->with('success', 'Questions randomized successfully!');
    }

    public function settings(Exams $exam)
    {
        $exam->load('setting');
        
        return view('super_admin.exams.settings', compact('exam'));
    }

    public function updateSettings(Request $request, Exams $exam)
    {
        $validated = $request->validate([
            'shuffle_questions' => 'boolean',
            'shuffle_choices' => 'boolean',
            'show_results_immediately' => 'boolean',
            'allow_retakes' => 'boolean',
            'max_attempts' => 'nullable|integer|min:1',
            'passing_score' => 'required|numeric|min:0|max:100',
            'time_limit_minutes' => 'required|integer|min:1',
        ]);

        $exam->setting()->updateOrCreate(
            ['exam_id' => $exam->id],
            $validated
        );

        return redirect()->back()->with('success', 'Exam settings updated successfully');
    }

    public function preview(Exams $exam)
    {
        $exam->load(['questions' => function($query) {
            $query->where('is_active', true)->orderBy('order');
        }]);
        
        return view('super_admin.exams.preview', compact('exam'));
    }

    public function duplicate(Exams $exam)
    {
        DB::beginTransaction();
        try {
            $newExam = $exam->replicate();
            $newExam->title = $exam->title . ' (Copy)';
            $newExam->created_by = Auth::id();
            $newExam->save();

            // Copy questions
            foreach ($exam->questions as $question) {
                $newQuestion = $question->replicate();
                $newQuestion->exam_id = $newExam->id;
                $newQuestion->save();
            }

            // Copy settings
            if ($exam->setting) {
                $newSettings = $exam->setting->replicate();
                $newSettings->exam_id = $newExam->id;
                $newSettings->save();
            }

            DB::commit();

            return redirect()->route('super-admin.exams.show', $newExam)
                           ->with('success', 'Exam duplicated successfully');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Failed to duplicate exam: ' . $e->getMessage()]);
        }
    }

    public function analytics(Exams $exam)
    {
        // Get analytics data
        $analytics = [
            'total_attempts' => $exam->attempts()->count(),
            'completed_attempts' => $exam->attempts()->where('status', 'completed')->count(),
            'average_score' => $exam->results()->avg('score') ?? 0,
            'pass_rate' => $exam->results()->where('is_passed', true)->count() / max($exam->results()->count(), 1) * 100,
            'average_time' => $exam->attempts()->where('status', 'completed')->avg('time_taken') ?? 0,
        ];
        
        return view('super_admin.exams.analytics', compact('exam', 'analytics'));
    }

    public function results(Exams $exam)
    {
        $results = $exam->results()
                       ->with('user')
                       ->orderBy('created_at', 'desc')
                       ->paginate(15);
        
        return view('super_admin.exams.results', compact('exam', 'results'));
    }

    public function attempts(Exams $exam)
    {
        $attempts = $exam->attempts()
                        ->with('user')
                        ->orderBy('created_at', 'desc')
                        ->paginate(15);
        
        return view('super_admin.exams.attempts', compact('exam', 'attempts'));
    }

}