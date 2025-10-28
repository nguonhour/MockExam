<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\subject_performances;
use App\Services\ApiService;
use App\Services\AdminService;
use Illuminate\Support\Facades\Log;
class SubjectPerformancesController extends Controller
{
    protected ApiService $apiService;
    public function index()
    {
        try {
            $performances = subject_performances::all();
            return response()->json($performances);
        } catch (\Exception $e) {
            Log::error('Error fetching subject performances: ' . $e->getMessage());
            return response()->json(['error' => 'Failed to fetch subject performances'], 500);
        }
    }
}
