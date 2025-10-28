<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AdminService;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AdminApiController extends Controller
{
     protected AdminService $adminService;

    public function __construct(AdminService $adminService)
    {
        $this->adminService = $adminService;
    }
    
    public function getDashboardData(): JsonResponse
    {
        try {
            $data = $this->adminService->getDashboardData();

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Admin dashboard data retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve admin dashboard data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getUsers(Request $request): JsonResponse
    {
        try {
            $params = $request->only(['search', 'per_page', 'page']);
            $data = $this->adminService->getUsers($params);

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Users retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve users',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getContent(): JsonResponse
    {
        try {
            $data = $this->adminService->getContent();

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Content retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve content',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getReports(): JsonResponse
    {
        try {
            $data = $this->adminService->getReports();

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Reports retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve reports',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}