<?php

namespace App\Http\Controllers;

use App\Models\Categories;
use App\Models\Exams;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class CategoriesController extends Controller
{
    public function index(Request $request)
    {
        try {
            // Start with base query
            $query = Categories::query();
            
            // Check if Exams table exists before trying to count
            $examTableExists = Schema::hasTable('exams');
            
            if ($examTableExists) {
                // Use conditional withCount only if exams table exists
                try {
                    $query->withCount([
                        'exams',
                        'exams as active_exams_count' => function ($query) {
                            $query->where('is_active', true);
                        }
                    ]);
                } catch (\Exception $e) {
                    Log::warning('Could not load exam counts: ' . $e->getMessage());
                }
            }
            
            // Search functionality
            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%");
                });
            }
            
            // Filter by status
            if ($request->filled('status')) {
                $query->where('is_active', $request->status === 'active');
            }
            
            // Order and paginate
            $categories = $query->orderBy('created_at', 'desc')->paginate(15);
            
            // Add exam counts manually if table doesn't exist
            if (!$examTableExists) {
                foreach ($categories as $category) {
                    $category->exams_count = 0;
                    $category->active_exams_count = 0;
                }
            }
            
            // If no categories exist, create some sample data for demonstration
            if ($categories->isEmpty() && !$request->filled('search')) {
                $this->createSampleCategories();
                // Reload the categories after creating samples
                $categories = $query->orderBy('created_at', 'desc')->paginate(15);
            }
            
            return view('super_admin.categories.index', compact('categories'));
            
        } catch (\Exception $e) {
            Log::error('Categories Index Error: ' . $e->getMessage());
            
            // Return view with empty collection and error message
            return view('super_admin.categories.index', [
                'categories' => new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15)
            ])->with('error', 'Unable to load categories: ' . $e->getMessage());
        }
    }

    public function create()
    {
        // Only super admin can create categories
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
        return view('super_admin.categories.create');
    }

    public function store(Request $request)
    {
        try {
            // Only super admin can create categories
            if (!Auth::user()->isSuperAdmin()) {
                abort(403, 'Unauthorized access.');
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:categories,name',
                'description' => 'nullable|string|max:1000',
                'color' => 'nullable|string|max:7',
                'icon' => 'nullable|string|max:50',
                'is_active' => 'sometimes|boolean',
            ]);

            $validated['slug'] = Str::slug($validated['name']);
            $validated['created_by'] = Auth::id();
            $validated['is_active'] = $request->boolean('is_active', true);

            $category = Categories::create($validated);

            return redirect()->route('super-admin.categories.index')
                ->with('success', 'Category created successfully.');
                
        } catch (\Exception $e) {
            Log::error('Categories Store Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to create category: ' . $e->getMessage());
        }
    }

    public function show(Categories $category)
    {
        try {
            // Load exam counts if exams table exists
            if (Schema::hasTable('exams')) {
                try {
                    $category->loadCount(['exams', 'exams as active_exams_count' => function($query) {
                        $query->where('is_active', true);
                    }]);
                    
                    $category->load(['exams.creator', 'exams' => function($query) {
                        $query->orderBy('created_at', 'desc');
                    }]);
                } catch (\Exception $e) {
                    Log::warning('Could not load exam relationships: ' . $e->getMessage());
                }
            }
            
            // Get category statistics
            $stats = [
                'total_exams' => $category->exams_count ?? 0,
                'active_exams' => $category->active_exams_count ?? 0,
                'total_questions' => 0,
                'total_attempts' => 0,
            ];
            
            return view('super_admin.categories.show', compact('category', 'stats'));
            
        } catch (\Exception $e) {
            Log::error('Categories Show Error: ' . $e->getMessage());
            return back()->with('error', 'Unable to load category details: ' . $e->getMessage());
        }
    }

    public function edit(Categories $category)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Unauthorized access.');
        }
        
        return view('super_admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Categories $category)
    {
        try {
            if (!Auth::user()->isSuperAdmin()) {
                abort(403, 'Unauthorized access.');
            }

            $validated = $request->validate([
                'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
                'description' => 'nullable|string|max:1000',
                'color' => 'nullable|string|max:7',
                'icon' => 'nullable|string|max:50',
                'is_active' => 'sometimes|boolean',
            ]);

            $validated['slug'] = Str::slug($validated['name']);
            $validated['is_active'] = $request->boolean('is_active', $category->is_active);

            $category->update($validated);

            return redirect()->route('super-admin.categories.index')
                ->with('success', 'Category updated successfully.');
                
        } catch (\Exception $e) {
            Log::error('Categories Update Error: ' . $e->getMessage());
            return back()->withInput()->with('error', 'Failed to update category: ' . $e->getMessage());
        }
    }

    public function destroy(Categories $category)
    {
        try {
            if (!Auth::user()->isSuperAdmin()) {
                abort(403, 'Unauthorized access.');
            }
            DB::beginTransaction();

            // Check if category has exams (if exams table exists)
            if (Schema::hasTable('exams')) {
                try {
                    if ($category->exams()->count() > 0) {
                        return back()->with('error', 'Cannot delete category that has exams. Please move or delete the exams first.');
                    }
                } catch (\Exception $e) {
                    Log::warning('Could not check exams before deletion: ' . $e->getMessage());
                }
            }
            // Check if category has associated questions
            if (Schema::hasTable('questions')) {
                $questionCount = $category->questions()->count();
                if ($questionCount > 0) {
                    return back()->with('error', 'Cannot delete category that has ' . $questionCount . ' questions. Please move or delete the questions first.');
                }
            }

            $category->delete();
            DB::commit();

            return redirect()->route('super-admin.categories.index')
                ->with('success', 'Category deleted successfully.');
                
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Categories Destroy Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to delete category: ' . $e->getMessage());
        }
    }

    public function toggleStatus(Categories $category)
    {
        try {
            if (!Auth::user()->isSuperAdmin()) {
                abort(403, 'Unauthorized access.');
            }

            $category->update(['is_active' => !$category->is_active]);
            
            $status = $category->is_active ? 'activated' : 'deactivated';
            
            return redirect()->back()->with('success', "Category {$status} successfully.");
            
        } catch (\Exception $e) {
            Log::error('Categories Toggle Status Error: ' . $e->getMessage());
            return back()->with('error', 'Failed to update category status: ' . $e->getMessage());
        }
    }

    /**
     * Create sample categories for demonstration
     */
    private function createSampleCategories()
    {
        try {
            $sampleCategories = [
                [
                    'name' => 'Mathematics',
                    'description' => 'Mathematical concepts, algebra, geometry, and problem solving',
                    'slug' => 'mathematics',
                    'color' => '#3B82F6',
                    'icon' => 'calculator',
                    'is_active' => true,
                    'created_by' => Auth::id(),
                ],
                [
                    'name' => 'Science',
                    'description' => 'Physics, Chemistry, Biology and general science topics',
                    'slug' => 'science',
                    'color' => '#10B981',
                    'icon' => 'beaker',
                    'is_active' => true,
                    'created_by' => Auth::id(),
                ],
                [
                    'name' => 'History',
                    'description' => 'Historical events, timelines, and cultural studies',
                    'slug' => 'history',
                    'color' => '#F59E0B',
                    'icon' => 'book',
                    'is_active' => true,
                    'created_by' => Auth::id(),
                ],
                [
                    'name' => 'Language Arts',
                    'description' => 'Reading comprehension, writing, and communication skills',
                    'slug' => 'language-arts',
                    'color' => '#EF4444',
                    'icon' => 'pencil',
                    'is_active' => false,
                    'created_by' => Auth::id(),
                ],
                [
                    'name' => 'Computer Science',
                    'description' => 'Programming, algorithms, and technology concepts',
                    'slug' => 'computer-science',
                    'color' => '#8B5CF6',
                    'icon' => 'code',
                    'is_active' => true,
                    'created_by' => Auth::id(),
                ],
            ];

            foreach ($sampleCategories as $categoryData) {
                Categories::firstOrCreate(
                    ['slug' => $categoryData['slug']],
                    $categoryData
                );
            }
            
        } catch (\Exception $e) {
            Log::error('Failed to create sample categories: ' . $e->getMessage());
        }
    }
}