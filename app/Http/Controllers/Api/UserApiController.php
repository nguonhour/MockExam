<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class UserApiController extends Controller
{
    protected UserService $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;
    }

    public function getDashboardData(): JsonResponse
    {
        try {
            $data = $this->userService->getDashboardData();

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'User dashboard data retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve dashboard data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getSettings(): JsonResponse
    {
        try {
            $data = $this->userService->getSettings();

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Settings retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve settings',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getPreferences(): JsonResponse
    {
        try {
            $data = $this->userService->getPreferences();

            return response()->json([
                'success' => true,
                'data' => $data,
                'message' => 'Preferences retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve preferences',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updatePreferences(Request $request): JsonResponse
    {
        try {
            $data = $request->all();
            $preferences = $this->userService->updatePreferences($data);

            return response()->json([
                'success' => true,
                'data' => $preferences,
                'message' => 'Preferences updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update preferences',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateSettings(Request $request): JsonResponse
    {
        try {
            $data = $request->only(['name', 'phone']);
            $settings = $this->userService->updateSettings($data);

            return response()->json([
                'success' => true,
                'data' => $settings,
                'message' => 'Settings updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update settings',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}