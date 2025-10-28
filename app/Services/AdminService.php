<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Log;

class AdminService
{
    public function getDashboardData(): array
    {
        try {
            // Get admin-level statistics
            $totalUsers = User::count();
            $activeUsers = User::whereNotNull('email_verified_at')->count();
            $newUsersThisMonth = User::whereMonth('created_at', now()->month)
                                   ->whereYear('created_at', now()->year)
                                   ->count();

            // Get recent users (last 5)
            $recentUsers = User::latest()
                              ->take(5)
                              ->get()
                              ->map(function ($user) {
                                  return [
                                      'id' => $user->id,
                                      'name' => $user->name,
                                      'email' => $user->email,
                                      'created_at' => $user->created_at,
                                      'role' => $user->getUserRole()
                                  ];
                              })
                              ->toArray();

            return [
                'total_users' => $totalUsers,
                'active_users' => $activeUsers,
                'new_users_this_month' => $newUsersThisMonth,
                'recent_users' => $recentUsers,
                'admin_stats' => [
                    'reports_generated' => rand(15, 50),
                    'active_sessions' => rand(10, 30),
                    'content_items' => rand(100, 500),
                ]
            ];
        } catch (\Exception $e) {
            Log::error('AdminService::getDashboardData failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            
            throw $e;
        }
    }

    public function getUsers(array $params = []): array
    {
        try {
            $query = User::query();

            // Search functionality
            if (!empty($params['search'])) {
                $search = $params['search'];
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            }

            // Pagination
            $perPage = $params['per_page'] ?? 10;
            $page = $params['page'] ?? 1;
            
            $total = $query->count();
            $users = $query->skip(($page - 1) * $perPage)
                          ->take($perPage)
                          ->latest()
                          ->get()
                          ->map(function ($user) {
                              return [
                                  'id' => $user->id,
                                  'name' => $user->name,
                                  'email' => $user->email,
                                  'role' => $user->getUserRole(),
                                  'created_at' => $user->created_at,
                                  'email_verified_at' => $user->email_verified_at,
                              ];
                          })
                          ->toArray();

            return [
                'users' => $users,
                'meta' => [
                    'current_page' => $page,
                    'per_page' => $perPage,
                    'total' => $total,
                    'last_page' => ceil($total / $perPage),
                ]
            ];
        } catch (\Exception $e) {
            Log::error('AdminService::getUsers failed', [
                'params' => $params,
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }

    public function getContent(): array
    {
        try {
            // Mock content data - replace with actual content model queries
            return [
                'total_content' => rand(50, 200),
                'published_content' => rand(30, 150),
                'draft_content' => rand(10, 50),
                'recent_content' => [
                    [
                        'id' => 1,
                        'title' => 'Sample Article 1',
                        'status' => 'published',
                        'created_at' => now()->subDays(1),
                    ],
                    [
                        'id' => 2,
                        'title' => 'Sample Article 2',
                        'status' => 'draft',
                        'created_at' => now()->subDays(2),
                    ],
                ],
                'content_stats' => [
                    'views_this_month' => rand(1000, 5000),
                    'comments_this_month' => rand(50, 200),
                    'shares_this_month' => rand(20, 100),
                ]
            ];
        } catch (\Exception $e) {
            Log::error('AdminService::getContent failed', [
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }

    public function getReports(): array
    {
        try {
            // Mock reports data - replace with actual reports
            return [
                'user_reports' => [
                    'total_users' => User::count(),
                    'verified_users' => User::whereNotNull('email_verified_at')->count(),
                    'unverified_users' => User::whereNull('email_verified_at')->count(),
                ],
                'activity_reports' => [
                    'logins_today' => rand(10, 50),
                    'active_sessions' => rand(5, 25),
                    'page_views' => rand(100, 1000),
                ],
                'recent_reports' => [
                    [
                        'id' => 1,
                        'name' => 'User Activity Report',
                        'generated_at' => now()->subHours(2),
                        'type' => 'user_activity'
                    ],
                    [
                        'id' => 2,
                        'name' => 'Content Performance Report',
                        'generated_at' => now()->subHours(5),
                        'type' => 'content_performance'
                    ],
                ]
            ];
        } catch (\Exception $e) {
            Log::error('AdminService::getReports failed', [
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }

    public function createUser(array $data): array
    {
        try {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => bcrypt($data['password']),
                'email_verified_at' => now(), // Auto-verify admin created users
            ]);

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->getUserRole(),
                'created_at' => $user->created_at,
            ];
        } catch (\Exception $e) {
            Log::error('AdminService::createUser failed', [
                'data' => $data,
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }

    public function updateUser(int $userId, array $data): array
    {
        try {
            $user = User::findOrFail($userId);
            
            $updateData = [
                'name' => $data['name'],
                'email' => $data['email'],
            ];

            if (!empty($data['password'])) {
                $updateData['password'] = bcrypt($data['password']);
            }

            $user->update($updateData);

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->getUserRole(),
                'updated_at' => $user->updated_at,
            ];
        } catch (\Exception $e) {
            Log::error('AdminService::updateUser failed', [
                'userId' => $userId,
                'data' => $data,
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }

    public function deleteUser(int $userId): bool
    {
        try {
            $user = User::findOrFail($userId);
            
            // Don't allow deletion of super admins
            if ($user->getUserRole() === 'super_admin') {
                throw new \Exception('Cannot delete super admin users');
            }

            return $user->delete();
        } catch (\Exception $e) {
            Log::error('AdminService::deleteUser failed', [
                'userId' => $userId,
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }

    public function getUserById(int $userId): array
    {
        try {
            $user = User::findOrFail($userId);

            return [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->getUserRole(),
                'created_at' => $user->created_at,
                'email_verified_at' => $user->email_verified_at,
            ];
        } catch (\Exception $e) {
            Log::error('AdminService::getUserById failed', [
                'userId' => $userId,
                'error' => $e->getMessage()
            ]);
            
            throw $e;
        }
    }
}