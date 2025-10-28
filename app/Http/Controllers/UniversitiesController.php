<?php

// namespace App\Http\Controllers;

// use App\Models\Universities;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\DB;
// use Illuminate\Support\Str;
// use Illuminate\Support\Facades\Storage;

// use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
// use Illuminate\Foundation\Validation\ValidatesRequests;
// use Illuminate\Routing\Controller as BaseController;
// class Controller extends BaseController
// {
//     use AuthorizesRequests, ValidatesRequests;
// }
// class UniversitiesController extends Controller
// {
//     public function __construct()
//     {
//         $this->middleware(['auth', 'admin'])->except(['index', 'show']);
//     }

//     protected function getSearchableFields()
//     {
//         return ['name', 'code', 'description', 'location'];
//     }

//     /**
//      * Display listing of universities
//      */
//     public function index(Request $request)
//     {
//         $query = Universities::query();
        
//         // Apply filters
//         $query = $this->applyFilters($query, $request);
        
//         // Additional filters
//         if ($request->filled('country')) {
//             $query->where('country', $request->country);
//         }
        
//         if ($request->filled('type')) {
//             $query->where('type', $request->type);
//         }
        
//         if ($request->filled('is_active')) {
//             $query->where('is_active', $request->boolean('is_active'));
//         }

//         $universities = $query->orderBy('name')->paginate(15);
        
//         // Get filter options
//         $countries = Universities::distinct()->pluck('country')->filter();
//         $types = Universities::distinct()->pluck('type')->filter();
        
//         if ($request->wantsJson()) {
//             return $this->successResponse($universities);
//         }

//         return view('super_admin.universities.index', compact('universities', 'countries', 'types'));
//     }

//     /**
//      * Show form for creating new university
//      */
//     public function create()
//     {
//         return view('super_admin.universities.create');
//     }

//     /**
//      * Store new university
//      */
//     public function store(Request $request)
//     {
//         $validated = $this->validateRequest($request, [
//             'name' => 'required|string|max:255|unique:universities',
//             'code' => 'required|string|max:10|unique:universities',
//             'description' => 'nullable|string',
//             'website' => 'nullable|url',
//             'email' => 'nullable|email',
//             'phone' => 'nullable|string|max:20',
//             'address' => 'nullable|string',
//             'city' => 'nullable|string|max:100',
//             'state' => 'nullable|string|max:100',
//             'country' => 'required|string|max:100',
//             'postal_code' => 'nullable|string|max:20',
//             'type' => 'required|in:public,private,international',
//             'established_year' => 'nullable|integer|min:1800|max:' . date('Y'),
//             'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
//             'is_active' => 'boolean'
//         ]);

//         DB::beginTransaction();
//         try {
//             // Handle logo upload
//             if ($request->hasFile('logo')) {
//                 $logoPath = $request->file('logo')->store('universities/logos', 'public');
//                 $validated['logo'] = $logoPath;
//             }

//             // Generate slug
//             $validated['slug'] = Str::slug($validated['name']);

//             $university = Universities::create($validated);

//             DB::commit();

//             if ($request->wantsJson()) {
//                 return $this->successResponse($university, 'University created successfully', 201);
//             }

//             return redirect()->route('super_admin.universities.index')
//                 ->with('success', 'University created successfully');

//         } catch (\Exception $e) {
//             DB::rollback();
//             return $this->errorResponse('Failed to create university: ' . $e->getMessage());
//         }
//     }

//     /**
//      * Display university
//      */
//     public function show(Universities $university)
//     {
//         $university->load(['users', 'exams']);
        
//         $stats = [
//             'total_students' => $university->users()->where('role', 'student')->count(),
//             'total_exams' => $university->exams()->count(),
//             'active_exams' => $university->exams()->where('is_active', true)->count(),
//         ];

//         if (request()->wantsJson()) {
//             return $this->successResponse(['university' => $university, 'stats' => $stats]);
//         }

//         return view('super_admin.universities.show', compact('university', 'stats'));
//     }

//     /**
//      * Show edit form
//      */
//     public function edit(Universities $university)
//     {
//         return view('super_admin.universities.edit', compact('university'));
//     }

//     /**
//      * Update university
//      */
//     public function update(Request $request, Universities $university)
//     {
//         $validated = $this->validateRequest($request, [
//             'name' => 'required|string|max:255|unique:universities,name,' . $university->id,
//             'code' => 'required|string|max:10|unique:universities,code,' . $university->id,
//             'description' => 'nullable|string',
//             'website' => 'nullable|url',
//             'email' => 'nullable|email',
//             'phone' => 'nullable|string|max:20',
//             'address' => 'nullable|string',
//             'city' => 'nullable|string|max:100',
//             'state' => 'nullable|string|max:100',
//             'country' => 'required|string|max:100',
//             'postal_code' => 'nullable|string|max:20',
//             'type' => 'required|in:public,private,international',
//             'established_year' => 'nullable|integer|min:1800|max:' . date('Y'),
//             'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
//             'is_active' => 'boolean'
//         ]);

//         DB::beginTransaction();
//         try {
//             // Handle logo upload
//             if ($request->hasFile('logo')) {
//                 // Delete old logo if exists
//                 if ($university->logo) {
//                     Storage::disk('public')->delete($university->logo);
//                 }
//                 $logoPath = $request->file('logo')->store('universities/logos', 'public');
//                 $validated['logo'] = $logoPath;
//             }

//             // Update slug if name changed
//             if ($validated['name'] !== $university->name) {
//                 $validated['slug'] = Str::slug($validated['name']);
//             }

//             $university->update($validated);

//             DB::commit();

//             if ($request->wantsJson()) {
//                 return $this->successResponse($university, 'University updated successfully');
//             }

//             return redirect()->route('super_admin.universities.index')
//                 ->with('success', 'University updated successfully');

//         } catch (\Exception $e) {
//             DB::rollback();
//             return $this->errorResponse('Failed to update university: ' . $e->getMessage());
//         }
//     }

//     /**
//      * Delete university
//      */
//     public function destroy(Universities $university)
//     {
//         DB::beginTransaction();
//         try {
//             // Check if university has associated records
//             $hasUsers = $university->users()->exists();
//             $hasExams = $university->exams()->exists();

//             if ($hasUsers || $hasExams) {
//                 return $this->errorResponse('Cannot delete university with associated students or exams');
//             }

//             // Delete logo if exists
//             if ($university->logo) {
//                 Storage::disk('public')->delete($university->logo);
//             }

//             $university->delete();

//             DB::commit();

//             if (request()->wantsJson()) {
//                 return $this->successResponse(null, 'University deleted successfully');
//             }

//             return redirect()->route('super_admin.universities.index')
//                 ->with('success', 'University deleted successfully');

//         } catch (\Exception $e) {
//             DB::rollback();
//             return $this->errorResponse('Failed to delete university: ' . $e->getMessage());
//         }
//     }

//     /**
//      * Toggle university status
//      */
//     public function toggleStatus(Universities $university)
//     {
//         $university->update(['is_active' => !$university->is_active]);
        
//         $status = $university->is_active ? 'activated' : 'deactivated';
        
//         return $this->successResponse($university, "University {$status} successfully");
//     }

//     /**
//      * Get university statistics
//      */
//     public function statistics()
//     {
//         $stats = [
//             'total' => Universities::count(),
//             'active' => Universities::where('is_active', true)->count(),
//             'by_type' => Universities::select('type', DB::raw('count(*) as count'))
//                 ->groupBy('type')
//                 ->pluck('count', 'type'),
//             'by_country' => Universities::select('country', DB::raw('count(*) as count'))
//                 ->groupBy('country')
//                 ->orderBy('count', 'desc')
//                 ->limit(10)
//                 ->pluck('count', 'country'),
//             'recent' => Universities::where('created_at', '>=', now()->subDays(30))->count()
//         ];

//         return $this->successResponse($stats);
//     }
// }

namespace App\Http\Controllers;

use App\Models\Universities;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class UniversitiesController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin'])->except(['index', 'show']);
    }

    protected function getSearchableFields()
    {
        return ['name', 'code', 'description', 'location'];
    }

    /**
     * Display listing of universities
     */
    public function index(Request $request)
    {
        $query = Universities::query();
        
        // Apply filters
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('code', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        // Additional filters
        if ($request->filled('country')) {
            $query->where('country', $request->country);
        }
        
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }
        
        if ($request->filled('is_active')) {
            $query->where('is_active', $request->boolean('is_active'));
        }

        $universities = $query->orderBy('name')->paginate(15);
        
        // Get filter options
        $countries = Universities::distinct()->pluck('country')->filter();
        $types = Universities::distinct()->pluck('type')->filter();
        
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => $universities
            ]);
        }

        return view('super_admin.universities.index', compact('universities', 'countries', 'types'));
    }

    /**
     * Show form for creating new university
     */
    public function create()
    {
        return view('super_admin.universities.create');
    }

    /**
     * Store new university
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:universities',
            'code' => 'required|string|max:10|unique:universities',
            'description' => 'nullable|string',
            'website' => 'nullable|url',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'type' => 'required|in:public,private,international',
            'established_year' => 'nullable|integer|min:1800|max:' . date('Y'),
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean'
        ]);

        DB::beginTransaction();
        try {
            // Handle logo upload
            if ($request->hasFile('logo')) {
                $logoPath = $request->file('logo')->store('universities/logos', 'public');
                $validated['logo'] = $logoPath;
            }

            // Generate slug
            $validated['slug'] = Str::slug($validated['name']);

            $university = Universities::create($validated);

            DB::commit();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $university,
                    'message' => 'University created successfully'
                ], 201);
            }

            return redirect()->route('super_admin.universities.index')
                ->with('success', 'University created successfully');

        } catch (\Exception $e) {
            DB::rollback();
            
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to create university: ' . $e->getMessage()
                ], 500);
            }

            return back()->withErrors(['error' => 'Failed to create university: ' . $e->getMessage()]);
        }
    }

    /**
     * Display university
     */
    public function show(Universities $university)
    {
        $university->load(['users', 'exams']);
        
        $stats = [
            'total_students' => $university->users()->where('role', 'student')->count(),
            'total_exams' => $university->exams()->count(),
            'active_exams' => $university->exams()->where('is_active', true)->count(),
        ];

        if (request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => ['university' => $university, 'stats' => $stats]
            ]);
        }

        return view('super_admin.universities.show', compact('university', 'stats'));
    }

    /**
     * Show edit form
     */
    public function edit(Universities $university)
    {
        return view('super_admin.universities.edit', compact('university'));
    }

    /**
     * Update university
     */
    public function update(Request $request, Universities $university)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:universities,name,' . $university->id,
            'code' => 'required|string|max:10|unique:universities,code,' . $university->id,
            'description' => 'nullable|string',
            'website' => 'nullable|url',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string|max:100',
            'state' => 'nullable|string|max:100',
            'country' => 'required|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'type' => 'required|in:public,private,international',
            'established_year' => 'nullable|integer|min:1800|max:' . date('Y'),
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'is_active' => 'boolean'
        ]);

        DB::beginTransaction();
        try {
            // Handle logo upload
            if ($request->hasFile('logo')) {
                // Delete old logo if exists
                if ($university->logo) {
                    Storage::disk('public')->delete($university->logo);
                }
                $logoPath = $request->file('logo')->store('universities/logos', 'public');
                $validated['logo'] = $logoPath;
            }

            // Update slug if name changed
            if ($validated['name'] !== $university->name) {
                $validated['slug'] = Str::slug($validated['name']);
            }

            $university->update($validated);

            DB::commit();

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'data' => $university,
                    'message' => 'University updated successfully'
                ]);
            }

            return redirect()->route('super_admin.universities.index')
                ->with('success', 'University updated successfully');

        } catch (\Exception $e) {
            DB::rollback();
            
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to update university: ' . $e->getMessage()
                ], 500);
            }

            return back()->withErrors(['error' => 'Failed to update university: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete university
     */
    public function destroy(Universities $university)
    {
        DB::beginTransaction();
        try {
            // Check if university has associated records
            $hasUsers = $university->users()->exists();
            $hasExams = $university->exams()->exists();

            if ($hasUsers || $hasExams) {
                if (request()->wantsJson()) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Cannot delete university with associated students or exams'
                    ], 422);
                }

                return back()->withErrors(['error' => 'Cannot delete university with associated students or exams']);
            }

            // Delete logo if exists
            if ($university->logo) {
                Storage::disk('public')->delete($university->logo);
            }

            $university->delete();

            DB::commit();

            if (request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'University deleted successfully'
                ]);
            }

            return redirect()->route('super_admin.universities.index')
                ->with('success', 'University deleted successfully');

        } catch (\Exception $e) {
            DB::rollback();
            
            if (request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to delete university: ' . $e->getMessage()
                ], 500);
            }

            return back()->withErrors(['error' => 'Failed to delete university: ' . $e->getMessage()]);
        }
    }

    /**
     * Toggle university status
     */
    public function toggleStatus(Universities $university)
    {
        $university->update(['is_active' => !$university->is_active]);
        
        $status = $university->is_active ? 'activated' : 'deactivated';
        
        return response()->json([
            'success' => true,
            'data' => $university,
            'message' => "University {$status} successfully"
        ]);
    }

    /**
     * Get university statistics
     */
    public function statistics()
    {
        $stats = [
            'total' => Universities::count(),
            'active' => Universities::where('is_active', true)->count(),
            'by_type' => Universities::select('type', DB::raw('count(*) as count'))
                ->groupBy('type')
                ->pluck('count', 'type'),
            'by_country' => Universities::select('country', DB::raw('count(*) as count'))
                ->groupBy('country')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->pluck('count', 'country'),
            'recent' => Universities::where('created_at', '>=', now()->subDays(30))->count()
        ];

        return response()->json([
            'success' => true,
            'data' => $stats
        ]);
    }
}