<?php

namespace App\Http\Controllers;

use App\Models\Subjects;
use App\Models\Categories;
use App\Models\Universities;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubjectsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin'])->except(['index', 'show']);
    }

    protected function getSearchableFields()
    {
        return ['name', 'code', 'description'];
    }

    /**
     * Display listing of subjects
     */
    public function index(Request $request)
    {
        $query = Subjects::with(['category', 'university']);
        
        // Apply filters
        $query = $this->applyFilters($query, $request);
        
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        
        if ($request->filled('university_id')) {
            $query->where('university_id', $request->university_id);
        }
        
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }
        
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $subjects = $query->orderBy('name')->paginate(15);
        
        // Get filter options
        $categories = Categories::where('is_active', true)->get();
        $universities = Universities::where('is_active', true)->get();
        $levels = Subjects::distinct()->pluck('level')->filter();
        
        if ($request->wantsJson()) {
            return $this->successResponse($subjects);
        }
        
        return view('admin.subjects.index', compact('subjects', 'categories', 'universities', 'levels'));
    }

    /**
     * Show form for creating new subject
     */
    public function create()
    {
        $categories = Categories::where('is_active', true)->get();
        $universities = Universities::where('is_active', true)->get();
        
        return view('admin.subjects.create', compact('categories', 'universities'));
    }

    /**
     * Store new subject
     */
    public function store(Request $request)
    {
        $validated = $this->validateRequest($request, [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:subjects',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'university_id' => 'nullable|exists:universities,id',
            'level' => 'required|in:beginner,intermediate,advanced',
            'credits' => 'nullable|integer|min:1|max:10',
            'duration_weeks' => 'nullable|integer|min:1|max:52',
            'prerequisites' => 'nullable|string',
            'learning_objectives' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        DB::beginTransaction();
        try {
            $validated['slug'] = Str::slug($validated['name'] . '-' . $validated['code']);
            
            $subject = Subjects::create($validated);

            DB::commit();

            if ($request->wantsJson()) {
                return $this->successResponse($subject, 'Subject created successfully', 201);
            }

            return redirect()->route('admin.subjects.index')
                ->with('success', 'Subject created successfully');

        } catch (\Exception $e) {
            DB::rollback();
            return $this->errorResponse('Failed to create subject: ' . $e->getMessage());
        }
    }

    /**
     * Display subject
     */
    public function show(Subjects $subject)
    {
        $subject->load(['category', 'university', 'exams', 'questions']);
        
        $stats = [
            'total_exams' => $subject->exams()->count(),
            'active_exams' => $subject->exams()->where('is_active', true)->count(),
            'total_questions' => $subject->questions()->count(),
            'total_students' => $subject->getStudentCount(),
        ];

        if (request()->wantsJson()) {
            return $this->successResponse(['subject' => $subject, 'stats' => $stats]);
        }

        return view('admin.subjects.show', compact('subject', 'stats'));
    }

    /**
     * Show edit form
     */
    public function edit(Subjects $subject)
    {
        $categories = Categories::where('is_active', true)->get();
        $universities = Universities::where('is_active', true)->get();
        
        return view('admin.subjects.edit', compact('subject', 'categories', 'universities'));
    }

    /**
     * Update subject
     */
    public function update(Request $request, Subjects $subject)
    {
        $validated = $this->validateRequest($request, [
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20|unique:subjects,code,' . $subject->id,
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,id',
            'university_id' => 'nullable|exists:universities,id',
            'level' => 'required|in:beginner,intermediate,advanced',
            'credits' => 'nullable|integer|min:1|max:10',
            'duration_weeks' => 'nullable|integer|min:1|max:52',
            'prerequisites' => 'nullable|string',
            'learning_objectives' => 'nullable|string',
            'is_active' => 'boolean'
        ]);

        DB::beginTransaction();
        try {
            // Update slug if name or code changed
            if ($validated['name'] !== $subject->name || $validated['code'] !== $subject->code) {
                $validated['slug'] = Str::slug($validated['name'] . '-' . $validated['code']);
            }

            $subject->update($validated);

            DB::commit();

            if ($request->wantsJson()) {
                return $this->successResponse($subject, 'Subject updated successfully');
            }

            return redirect()->route('admin.subjects.index')
                ->with('success', 'Subject updated successfully');

        } catch (\Exception $e) {
            DB::rollback();
            return $this->errorResponse('Failed to update subject: ' . $e->getMessage());
        }
    }

    /**
     * Delete subject
     */
    public function destroy(Subjects $subject)
    {
        DB::beginTransaction();
        try {
            // Check if subject has associated records
            $hasExams = $subject->exams()->exists();
            $hasQuestions = $subject->questions()->exists();

            if ($hasExams || $hasQuestions) {
                return $this->errorResponse('Cannot delete subject with associated exams or questions');
            }

            $subject->delete();

            DB::commit();

            if (request()->wantsJson()) {
                return $this->successResponse(null, 'Subject deleted successfully');
            }

            return redirect()->route('admin.subjects.index')
                ->with('success', 'Subject deleted successfully');

        } catch (\Exception $e) {
            DB::rollback();
            return $this->errorResponse('Failed to delete subject: ' . $e->getMessage());
        }
    }

    /**
     * Toggle subject status
     */
    public function toggleStatus(Subjects $subject)
    {
        $subject->update(['is_active' => !$subject->is_active]);
        
        $status = $subject->is_active ? 'activated' : 'deactivated';
        
        return $this->successResponse($subject, "Subject {$status} successfully");
    }

    /**
     * Get subjects by category
     */
    public function getByCategory($categoryId)
    {
        $subjects = Subjects::where('category_id', $categoryId)
            ->where('is_active', true)
            ->select('id', 'name', 'code', 'level')
            ->orderBy('name')
            ->get();

        return $this->successResponse($subjects);
    }

    /**
     * Get subject statistics
     */
    public function statistics()
    {
        $stats = [
            'total' => Subjects::count(),
            'active' => Subjects::where('is_active', true)->count(),
            'by_level' => Subjects::select('level', DB::raw('count(*) as count'))
                ->groupBy('level')
                ->pluck('count', 'level'),
            'by_category' => Subjects::join('categories', 'subjects.category_id', '=', 'categories.id')
                ->select('categories.name', DB::raw('count(*) as count'))
                ->groupBy('categories.id', 'categories.name')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->pluck('count', 'name'),
            'recent' => Subjects::where('created_at', '>=', now()->subDays(30))->count()
        ];

        return $this->successResponse($stats);
    }
}