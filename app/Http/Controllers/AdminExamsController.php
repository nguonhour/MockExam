<?php

namespace App\Http\Controllers;

use App\Models\Exams;
use App\Models\Categories;
use App\Models\exam_settings;
use App\Models\admin_edit_exams;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminExamsController extends Controller
{
    public function index(Request $request)
    {
        // Admin can only see their own exams
        $query = Exams::where('created_by', Auth::id())
                      ->with(['category', 'questions']);
        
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
        
        // Filter by status
        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }
        
        $exams = $query->orderBy('created_at', 'desc')->paginate(15);
        $categories = Categories::where('is_active', true)->get();
        
        return view('admin.exams.index', compact('exams', 'categories'));
    }

    public function create()
    {
        $categories = Categories::where('is_active', true)->get();
        
        if ($categories->isEmpty()) {
            return redirect()->route('admin.dashboard')
                           ->with('info', 'No categories available. Please contact Super Admin to create categories.');
        }
        
        return view('admin.exams.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'level' => 'required|in:basic,mid,advanced',
            'duration_minutes' => 'required|integer|min:1',
            'passing_score' => 'required|numeric|min:0|max:100',
            'max_attempts' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

        $validated['created_by'] = Auth::id();
        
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
                'edit_reason' => 'Admin created new exam',
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();

            return redirect()->route('admin.exams.index')
                           ->with('success', 'Exam created successfully. You can now add questions to it.');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Failed to create exam: ' . $e->getMessage()])->withInput();
        }
    }

    public function show(Exams $exam)
    {
        // Verify admin owns this exam
        if ($exam->created_by !== Auth::id()) {
            abort(403, 'Unauthorized access to this exam.');
        }

        $exam->load(['category', 'questions', 'setting']);
        
        // Get exam statistics
        $stats = [
            'total_questions' => $exam->questions()->count(),
            'active_questions' => $exam->questions()->where('is_active', true)->count(),
            'total_attempts' => $exam->attempts()->count(),
            'completed_attempts' => $exam->attempts()->where('status', 'completed')->count(),
            'average_score' => $exam->results()->avg('score') ?? 0,
        ];
        
        return view('admin.exams.show', compact('exam', 'stats'));
    }

    public function edit(Exams $exam)
    {
        // Verify admin owns this exam
        if ($exam->created_by !== Auth::id()) {
            abort(403, 'Unauthorized access to this exam.');
        }

        $categories = Categories::where('is_active', true)->get();
        return view('admin.exams.edit', compact('exam', 'categories'));
    }

    public function update(Request $request, Exams $exam)
    {
        // Verify admin owns this exam
        if ($exam->created_by !== Auth::id()) {
            abort(403, 'Unauthorized access to this exam.');
        }

        $oldData = $exam->toArray();
        
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'level' => 'required|in:basic,mid,advanced',
            'duration_minutes' => 'required|integer|min:1',
            'passing_score' => 'required|numeric|min:0|max:100',
            'max_attempts' => 'nullable|integer|min:1',
            'is_active' => 'boolean',
        ]);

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
                'edit_reason' => $request->input('edit_reason', 'Admin updated exam'),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);

            DB::commit();

            return redirect()->route('admin.exams.index')
                           ->with('success', 'Exam updated successfully');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Failed to update exam: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(Exams $exam)
    {
        // Verify admin owns this exam
        if ($exam->created_by !== Auth::id()) {
            abort(403, 'Unauthorized access to this exam.');
        }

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
                'edit_reason' => 'Admin deleted exam',
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);

            $exam->delete();

            DB::commit();

            return redirect()->route('admin.exams.index')
                           ->with('success', 'Exam deleted successfully');
        } catch (\Exception $e) {
            DB::rollback();
            return back()->withErrors(['error' => 'Failed to delete exam: ' . $e->getMessage()]);
        }
    }

    public function toggleStatus(Exams $exam)
    {
        // Verify admin owns this exam
        if ($exam->created_by !== Auth::id()) {
            abort(403, 'Unauthorized access to this exam.');
        }

        $exam->update(['is_active' => !$exam->is_active]);
        
        $status = $exam->is_active ? 'activated' : 'deactivated';
        
        return redirect()->back()->with('success', "Exam {$status} successfully");
    }

    public function questions(Exams $exam)
    {
        // Verify admin owns this exam
        if ($exam->created_by !== Auth::id()) {
            abort(403, 'Unauthorized access to this exam.');
        }

        $questions = $exam->questions()->orderBy('order')->paginate(15);
        
        return view('admin.exams.questions', compact('exam', 'questions'));
    }

    public function settings(Exams $exam)
    {
        // Verify admin owns this exam
        if ($exam->created_by !== Auth::id()) {
            abort(403, 'Unauthorized access to this exam.');
        }

        $exam->load('setting');
        
        return view('admin.exams.settings', compact('exam'));
    }

    public function preview(Exams $exam)
    {
        // Verify admin owns this exam
        if ($exam->created_by !== Auth::id()) {
            abort(403, 'Unauthorized access to this exam.');
        }

        $exam->load(['questions' => function($query) {
            $query->where('is_active', true)->orderBy('order');
        }]);
        
        return view('admin.exams.preview', compact('exam'));
    }

    public function results(Exams $exam)
    {
        // Verify admin owns this exam
        if ($exam->created_by !== Auth::id()) {
            abort(403, 'Unauthorized access to this exam.');
        }

        $results = $exam->results()
                       ->with('user')
                       ->orderBy('created_at', 'desc')
                       ->paginate(15);
        
        return view('admin.exams.results', compact('exam', 'results'));
    }

    public function attempts(Exams $exam)
    {
        // Verify admin owns this exam
        if ($exam->created_by !== Auth::id()) {
            abort(403, 'Unauthorized access to this exam.');
        }

        $attempts = $exam->attempts()
                        ->with('user')
                        ->orderBy('created_at', 'desc')
                        ->paginate(15);
        
        return view('admin.exams.attempts', compact('exam', 'attempts'));
    }

    public function analytics(Exams $exam)
    {
        // Verify admin owns this exam
        if ($exam->created_by !== Auth::id()) {
            abort(403, 'Unauthorized access to this exam.');
        }

        // Get analytics data
        $analytics = [
            'total_attempts' => $exam->attempts()->count(),
            'completed_attempts' => $exam->attempts()->where('status', 'completed')->count(),
            'average_score' => $exam->results()->avg('score') ?? 0,
            'pass_rate' => $exam->results()->where('is_passed', true)->count() / max($exam->results()->count(), 1) * 100,
            'average_time' => $exam->attempts()->where('status', 'completed')->avg('time_taken') ?? 0,
        ];
        
        return view('admin.exams.analytics', compact('exam', 'analytics'));
    }
}