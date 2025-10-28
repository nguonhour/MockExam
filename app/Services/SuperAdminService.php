<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Collection;

class SuperAdminService
{
    public function getDashboardData(): array
    {
        return [
            'total_users' => User::count(),
            'total_admins' => User::where('role', 'admin')->count(),
            'total_super_admins' => User::where('role', 'super_admin')->count(),
            'recent_users' => User::latest()->take(5)->get()->toArray(),
            'system_stats' => [
                'uptime' => '99.9%',
                'storage_used' => '45GB',
                'active_sessions' => rand(10, 100)
            ]
        ];
    }

    public function getUsers(array $params = []): array
    {
        $query = User::query();
        
        if (!empty($params['search'])) {
            $search = $params['search'];
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $perPage = $params['per_page'] ?? 15;
        $users = $query->paginate($perPage);

        return [
            'users' => $users->items(),
            'meta' => [
                'current_page' => $users->currentPage(),
                'last_page' => $users->lastPage(),
                'per_page' => $users->perPage(),
                'total' => $users->total(),
            ]
        ];
    }

    public function getSystemStats(): array
    {
        return [
            'server_info' => [
                'php_version' => PHP_VERSION,
                'laravel_version' => app()->version(),
                'server_time' => now()->format('Y-m-d H:i:s'),
            ],
            'database' => [
                'total_users' => User::count(),
                'active_sessions' => rand(10, 50),
            ],
            'performance' => [
                'memory_usage' => memory_get_usage(true),
                'peak_memory' => memory_get_peak_usage(true),
            ]
        ];
    }

    public function getAdmins(): array
    {
        $admins = User::where('role', 'admin')->get();
        $stats = [
            'total_admins' => $admins->count(),
            'active_admins' => $admins->where('updated_at', '>=', now()->subDays(7))->count(),
        ];

        return [
            'admins' => $admins->toArray(),
            'stats' => $stats
        ];
    }

    public function getAnalytics(): array
    {
        return [
            'user_growth' => [
                'this_month' => User::whereMonth('created_at', now()->month)->count(),
                'last_month' => User::whereMonth('created_at', now()->subMonth()->month)->count(),
            ],
            'role_distribution' => [
                'users' => User::where('role', 'user')->count(),
                'admins' => User::where('role', 'admin')->count(),
                'super_admins' => User::where('role', 'super_admin')->count(),
            ]
        ];
    }

    public function createUser(array $data): array
    {
        $data['password'] = bcrypt($data['password']);
        $user = User::create($data);
        return $user->toArray();
    }

    public function getUserById(int $id): ?array
    {
        $user = User::find($id);
        return $user ? $user->toArray() : null;
    }

    public function updateUser(int $id, array $data): ?array
    {
        $user = User::find($id);
        if (!$user) return null;
        
        if (isset($data['password'])) {
            $data['password'] = bcrypt($data['password']);
        }
        
        $user->update($data);
        return $user->fresh()->toArray();
    }

    public function deleteUser(int $id): bool
    {
        $user = User::find($id);
        return $user ? $user->delete() : false;
    }
}