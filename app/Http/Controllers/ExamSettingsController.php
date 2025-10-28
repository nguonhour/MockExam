<?php

namespace App\Http\Controllers;

use App\Models\Exam_settings;
use App\Models\Exams;
use Illuminate\Http\Request;

class ExamSettingsController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'admin']);
    }

    public function index(Request $request)
    {
        $query = Exam_settings::with('exam');
        
        if ($request->filled('exam_id')) {
            $query->where('exam_id', $request->exam_id);
        }

        $settings = $query->paginate(15);
        $exams = Exams::select('id', 'exam_name')->get();

        return view('admin.exam-settings.index', compact('settings', 'exams'));
    }

    public function create()
    {
        $exams = Exams::select('id', 'exam_name')->get();
        return view('admin.exam-settings.create', compact('exams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'time_limit' => 'required|integer|min:1',
            'passing_score' => 'required|numeric|min:0|max:100',
            'max_attempts' => 'nullable|integer|min:1',
            'shuffle_questions' => 'boolean',
            'shuffle_options' => 'boolean',
            'show_results_immediately' => 'boolean',
            'allow_review' => 'boolean',
            'proctoring_enabled' => 'boolean',
        ]);

        Exam_settings::create($validated);

        return redirect()->route('admin.exam-settings.index')
            ->with('success', 'Exam settings created successfully');
    }

    public function edit(Exam_settings $setting)
    {
        $exams = Exams::select('id', 'exam_name')->get();
        return view('admin.exam-settings.edit', compact('setting', 'exams'));
    }

    public function update(Request $request, Exam_settings $setting)
    {
        $validated = $request->validate([
            'exam_id' => 'required|exists:exams,id',
            'time_limit' => 'required|integer|min:1',
            'passing_score' => 'required|numeric|min:0|max:100',
            'max_attempts' => 'nullable|integer|min:1',
            'shuffle_questions' => 'boolean',
            'shuffle_options' => 'boolean',
            'show_results_immediately' => 'boolean',
            'allow_review' => 'boolean',
            'proctoring_enabled' => 'boolean',
        ]);

        $setting->update($validated);

        return redirect()->route('admin.exam-settings.index')
            ->with('success', 'Exam settings updated successfully');
    }

    public function destroy(Exam_settings $setting)
    {
        $setting->delete();

        return redirect()->route('admin.exam-settings.index')
            ->with('success', 'Exam settings deleted successfully');
    }
}