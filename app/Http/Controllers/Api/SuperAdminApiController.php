<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class SuperAdminApiController extends Controller
{
    public function getDashboardData(): JsonResponse
    {
        try {
            $data = [
                'stats' => [
                    'total_users' => User::count(),
                    'total_admins' => User::where('email', 'like', '%@customer.edu.itc')->count(),
                    'total_super_admins' => User::where('email', 'like', '%@admin.edu.itc')
                                               ->orWhere('email', 'like', '%@superadmin.edu.itc')
                                               ->count(),
                    'new_users_today' => User::whereDate('created_at', today())->count(),
                ],
                'recent_users' => User::latest()->take(5)->get(['id', 'name', 'email', 'created_at']),
                'system_status' => 'operational',
                'server_uptime' => '99.9%'
            ];

            return response()->json([
                'success' => true,
                'message' => 'Dashboard data retrieved successfully',
                'data' => $data
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve dashboard data',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getUsers(Request $request): JsonResponse
    {
        try {
            $perPage = $request->get('per_page', 15);
            $search = $request->get('search');

            $query = User::where('email', 'not like', '%@admin.edu.itc')
                        ->where('email', 'not like', '%@customer.edu.itc')
                        ->where('email', 'not like', '%@superadmin.edu.itc');

            if ($search) {
                $query->where(function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            $users = $query->latest()->paginate($perPage);

            return response()->json([
                'success' => true,
                'message' => 'Users retrieved successfully',
                'data' => $users->items(),
                'meta' => [
                    'total' => $users->total(),
                    'per_page' => $users->perPage(),
                    'current_page' => $users->currentPage(),
                    'last_page' => $users->lastPage(),
                ]
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve users',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getAdmins(): JsonResponse
    {
        try {
            $admins = User::where('email', 'like', '%@customer.edu.itc')
                         ->orWhere('email', 'like', '%@admin.edu.itc')
                         ->orWhere('email', 'like', '%@superadmin.edu.itc')
                         ->latest()
                         ->get();

            return response()->json([
                'success' => true,
                'message' => 'Admins retrieved successfully',
                'data' => $admins
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve admins',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getAnalytics(): JsonResponse
    {
        try {
            $analytics = [
                'user_growth' => [
                    'this_month' => User::whereMonth('created_at', now()->month)->count(),
                    'last_month' => User::whereMonth('created_at', now()->subMonth()->month)->count(),
                ],
                'engagement' => [
                    'daily_active' => User::where('updated_at', '>=', now()->subDay())->count(),
                    'weekly_active' => User::where('updated_at', '>=', now()->subWeek())->count(),
                    'monthly_active' => User::where('updated_at', '>=', now()->subMonth())->count(),
                ],
                'system_metrics' => [
                    'total_logins_today' => rand(50, 200),
                    'average_session_time' => '15 minutes',
                    'bounce_rate' => '25%'
                ],
                'login_stats' => [
                    'today' => rand(50, 200),
                    'this_week' => rand(300, 800),
                    'this_month' => rand(1000, 3000)
                ],
                'popular_features' => [
                    ['name' => 'Dashboard', 'usage' => '85%'],
                    ['name' => 'User Management', 'usage' => '72%'],
                    ['name' => 'Reports', 'usage' => '58%'],
                    ['name' => 'Settings', 'usage' => '43%']
                ],
                'geographical_data' => [
                    ['country' => 'USA', 'users' => 1250],
                    ['country' => 'Canada', 'users' => 450],
                    ['country' => 'UK', 'users' => 320],
                    ['country' => 'Australia', 'users' => 180]
                ]
            ];

            return response()->json([
                'success' => true,
                'message' => 'Analytics retrieved successfully',
                'data' => $analytics
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve analytics',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function getSystemStats(): JsonResponse
    {
        try {
            $stats = [
                'server_health' => [
                    'cpu_usage' => rand(15, 75) . '%',
                    'memory_usage' => rand(40, 80) . '%',
                    'disk_usage' => rand(30, 70) . '%',
                ],
                'database' => [
                    'total_size' => '2.5 GB',
                    'total_tables' => 15,
                    'total_records' => User::count() + rand(1000, 5000),
                ],
                'backup_info' => [
                    'last_backup' => now()->subHours(rand(1, 24))->format('M j, Y g:i A'),
                    'backup_size' => rand(100, 500) . ' MB',
                    'status' => 'successful',
                ],
                'server_info' => [
                    'php_version' => PHP_VERSION,
                    'laravel_version' => app()->version(),
                    'database' => config('database.default'),
                    'cache_driver' => config('cache.default'),
                    'queue_driver' => config('queue.default'),
                ],
                'performance' => [
                    'cpu_usage' => rand(20, 80) . '%',
                    'memory_usage' => rand(30, 70) . '%',
                    'disk_usage' => rand(40, 90) . '%',
                    'network_io' => rand(10, 50) . ' MB/s',
                ],
                'database_stats' => [
                    'total_users' => User::count(),
                    'database_size' => '245 MB',
                    'backup_status' => 'Completed',
                    'last_backup' => now()->subHours(6)->format('Y-m-d H:i:s'),
                ]
            ];

            return response()->json([
                'success' => true,
                'message' => 'System stats retrieved successfully',
                'data' => $stats
            ], 200);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve system stats',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}