<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Services\SuperAdminService;
use App\Services\AdminService;
use App\Services\UserService;
class ApiService
{
    protected string $baseUrl;
    protected int $timeout;
    protected bool $isLocalApi;

    public function __construct()
    {
        $this->baseUrl = config('app.url') . '/api/v1';
        $this->timeout = 30; // 30 seconds timeout
        $this->isLocalApi = str_contains($this->baseUrl, 'localhost') || str_contains($this->baseUrl, '127.0.0.1');
    }

    // public function fetchData(string $endpoint, array $params = []): array
    // {
    //     // If it's a local API call, use services directly to avoid circular calls
    //     if ($this->isLocalApi) {
    //         return $this->handleLocalApiCall($endpoint, $params, 'GET');
    //     }

    //     // Handle external API calls normally
    //     return $this->makeHttpRequest('GET', $endpoint, $params);
    // }
    public function fetchData(string $endpoint, array $params = [], string $method = 'GET'): array
    {
        try {
            // Add timeout and error handling
            if (str_starts_with($endpoint, '/super-admin')) {
                return $this->handleSuperAdminEndpoint($endpoint, $params, $method);
            }
            
            if (str_starts_with($endpoint, '/admin')) {
                return $this->handleAdminEndpoint($endpoint, $params, $method);
            }
            
            return [
                'success' => false,
                'data' => null,
                'message' => 'Endpoint not found'
            ];
            
        } catch (\Exception $e) {
            Log::error('API Service Error: ' . $e->getMessage(), [
                'endpoint' => $endpoint,
                'params' => $params,
                'method' => $method
            ]);
            
            return [
                'success' => false,
                'data' => null,
                'message' => 'Service temporarily unavailable'
            ];
        }
    }

    protected function handleLocalApiCall(string $endpoint, array $params = [], string $method = 'GET'): array
    {
        try {
            Log::info("Handling local API call", ['endpoint' => $endpoint, 'method' => $method]);
            // Route to appropriate service based on endpoint
            if (str_starts_with($endpoint, '/super-admin/')) {
                return $this->handleSuperAdminEndpoint($endpoint, $params, $method);
            } elseif (str_starts_with($endpoint, '/admin/')) {
                return $this->handleAdminEndpoint($endpoint, $params, $method);
            } elseif (str_starts_with($endpoint, '/user/')) {
                return $this->handleUserEndpoint($endpoint, $params, $method);
            }

            return [
                'success' => false,
                'data' => null,
                'message' => 'Endpoint not found'
            ];

        } catch (\Exception $e) {
            Log::error("Local API call failed", [
                'endpoint' => $endpoint,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'data' => null,
                'message' => 'Service error: ' . $e->getMessage()
            ];
        }
    }

    protected function handleSuperAdminEndpoint(string $endpoint, array $params, string $method): array
    {
        try {
            $service = app(SuperAdminService::class);
            
            return match($endpoint) {
                '/super-admin/dashboard' => [
                    'success' => true,
                    'data' => $service->getDashboardData(),
                    'message' => 'Dashboard data retrieved successfully'
                ],
                '/super-admin/users' => $this->handleSuperAdminUsers
                                        ($service, $params, $method),
                // '/super-admin/users' => [
                //     'success' => true,
                //     'data' => $service->getUsers($params),
                //     'message' => 'Users retrieved successfully'
                // ],
                '/super-admin/system' => [
                    'success' => true,
                    'data' => $service->getSystemStats(),
                    'message' => 'System stats retrieved successfully'
                ],
                '/super-admin/admin' => [
                    'success' => true,
                    'data' => $service->getAdmins(),
                    'message' => 'Admins retrieved successfully'
                ],
                '/super-admin/analytics' => [
                    'success' => true,
                    'data' => $service->getAnalytics(),
                    'message' => 'Analytics retrieved successfully'
                ],
                // default => [
                //     'success' => false,
                //     'data' => null,
                //     'message' => 'Super admin endpoint not found'
                // ]
                default => $this->handleSuperAdminUserOperations
                ($endpoint, $service, $params, $method)

            };
        } catch (\Exception $e) {
            return [
                'success' => false,
                'data' => null,
                'message' => 'Super admin service error: ' . $e->getMessage()
            ];
        }
    }

    protected function handleSuperAdminUsers($service, array $params, string $method): array
    {
        if ($method === 'GET') {
            return [
                'success' => true,
                'data' => $service->getUsers($params),
                'message' => 'Users retrieved successfully'
            ];
        } elseif ($method === 'POST') {
            $user = $service->createUser($params);
            return [
                'success' => true,
                'data' => $user,
                'message' => 'User created successfully'
            ];
        }

        return [
            'success' => false,
            'data' => null,
            'message' => 'Method not allowed for users endpoint'
        ];
    }

    protected function handleSuperAdminUserOperations(string $endpoint, $service, array $params, string $method): array
    {
        // Handle endpoints like /super-admin/users/{id}
        if (preg_match('/^\/super-admin\/users\/(\d+)$/', $endpoint, $matches)) {
            $userId = $matches[1];
            
            return match($method) {
                'GET' => [
                    'success' => true,
                    'data' => $service->getUserById($userId),
                    'message' => 'User retrieved successfully'
                ],
                'PUT' => [
                    'success' => true,
                    'data' => $service->updateUser($userId, $params),
                    'message' => 'User updated successfully'
                ],
                'DELETE' => [
                    'success' => true,
                    'data' => $service->deleteUser($userId),
                    'message' => 'User deleted successfully'
                ],
                default => [
                    'success' => false,
                    'data' => null,
                    'message' => 'Method not allowed'
                ]
            };
        }

        return [
            'success' => false,
            'data' => null,
            'message' => 'Super admin endpoint not found'
        ];
    }

    protected function handleAdminEndpoint(string $endpoint, array $params, string $method): array
    {
        try {
            $service = app(AdminService::class);
            
            return match($endpoint) {
                '/admin/dashboard' => [
                    'success' => true,
                    'data' => $service->getDashboardData(),
                    'message' => 'Admin dashboard data retrieved successfully'
                ],
                '/admin/users' => [
                    'success' => true,
                    'data' => $service->getUsers($params),
                    'message' => 'Users retrieved successfully'
                ],
                '/admin/content' => [
                    'success' => true,
                    'data' => $service->getContent(),
                    'message' => 'Content retrieved successfully'
                ],
                '/admin/reports' => [
                    'success' => true,
                    'data' => $service->getReports(),
                    'message' => 'Reports retrieved successfully'
                ],
                default => [
                    'success' => false,
                    'data' => null,
                    'message' => 'Admin endpoint not found'
                ]
            };
        } catch (\Exception $e) {
            return [
                'success' => false,
                'data' => null,
                'message' => 'Admin service error: ' . $e->getMessage()
            ];
        }
    }

    protected function handleUserEndpoint(string $endpoint, array $params, string $method): array
    {
        try {
            $service = app(UserService::class);
            
            return match($endpoint) {
                '/user/dashboard' => [
                    'success' => true,
                    'data' => $service->getDashboardData(),
                    'message' => 'User dashboard data retrieved successfully'
                ],
                '/user/settings' => $this->handleUserSettings($service, $params, $method),
                '/user/preferences' => $this->handleUserPreferences($service, $params, $method),
                default => [
                    'success' => false,
                    'data' => null,
                    'message' => 'User endpoint not found'
                ]
            };
        } catch (\Exception $e) {
            return [
                'success' => false,
                'data' => null,
                'message' => 'User service error: ' . $e->getMessage()
            ];
        }
    }

    protected function handleUserSettings($service, array $params, string $method): array
    {
        if ($method === 'GET') {
            return [
                'success' => true,
                'data' => $service->getSettings(),
                'message' => 'Settings retrieved successfully'
            ];
        } elseif ($method === 'PUT') {
            return [
                'success' => true,
                'data' => $service->updateSettings($params),
                'message' => 'Settings updated successfully'
            ];
        }

        return [
            'success' => false,
            'data' => null,
            'message' => 'Method not allowed for settings endpoint'
        ];
    }
    protected function handleUserPreferences($service, array $params, string $method): array
    {
        if ($method === 'GET') {
            return [
                'success' => true,
                'data' => $service->getPreferences(),
                'message' => 'Preferences retrieved successfully'
            ];
        } elseif ($method === 'PUT') {
            return [
                'success' => true,
                'data' => $service->updatePreferences($params),
                'message' => 'Preferences updated successfully'
            ];
        }

        return [
            'success' => false,
            'data' => null,
            'message' => 'Method not allowed for preferences endpoint'
        ];
    }

    protected function makeHttpRequest(string $method, string $endpoint, array $data = []): array
    {
        // Your existing HTTP request logic for external APIs
        try {
            Log::info("Making external API request to: {$this->baseUrl}{$endpoint}");

            $response = Http::timeout($this->timeout)
                          ->retry(3, 100)
                          ->acceptJson();

            $response = match(strtoupper($method)) {
                'GET' => $response->get($this->baseUrl . $endpoint, $data),
                'POST' => $response->post($this->baseUrl . $endpoint, $data),
                'PUT' => $response->put($this->baseUrl . $endpoint, $data),
                'DELETE' => $response->delete($this->baseUrl . $endpoint),
                default => throw new \InvalidArgumentException("Unsupported method: {$method}")
            };

            if ($response->successful()) {
                $responseData = $response->json();
                Log::info("External API request successful", ['endpoint' => $endpoint]);
                
                return [
                    'success' => true,
                    'data' => $responseData['data'] ?? $responseData,
                    'message' => $responseData['message'] ?? 'Request successful',
                    'status_code' => $response->status()
                ];
            }

            return [
                'success' => false,
                'data' => null,
                'message' => $this->getErrorMessage($response->status()),
                'status_code' => $response->status()
            ];

        } catch (\Exception $e) {
            Log::error("External API request failed", [
                'endpoint' => $endpoint,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'data' => null,
                'message' => 'External API request failed',
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Post data to API endpoint
     */
    public function postData(string $endpoint, array $data = []): array
    {
        if ($this->isLocalApi) {
            return $this->handleLocalApiCall($endpoint, $data, 'POST');
        }

        return $this->makeHttpRequest('POST', $endpoint, $data);
    }

     /**
     * PUT request to API
     */
    public function putData(string $endpoint, array $data = []): array
    {
        if ($this->isLocalApi) {
            return $this->handleLocalApiCall($endpoint, $data, 'PUT');
        }

        return $this->makeHttpRequest('PUT', $endpoint, $data);
    }

    /**
     * DELETE request to API
     */
    public function deleteData(string $endpoint): array
    {
        if ($this->isLocalApi) {
            return $this->handleLocalApiCall($endpoint, [], 'DELETE');
        }

        return $this->makeHttpRequest('DELETE', $endpoint, []);
    }

    /**
     * Generic API request method
     */
    public function makeRequest(string $method, string $endpoint, array $data = []): array
    {
        return match(strtoupper($method)) {
            'GET' => $this->fetchData($endpoint, $data),
            'POST' => $this->postData($endpoint, $data),
            'PUT' => $this->putData($endpoint, $data),
            'DELETE' => $this->deleteData($endpoint),
            default => [
                'success' => false,
                'data' => null,
                'message' => 'Unsupported HTTP method',
                'error' => "Method {$method} is not supported"
            ]
        };
    }

    /**
     * Get user-friendly error messages based on HTTP status codes
     */
    private function getErrorMessage(int $statusCode): string
    {
        return match($statusCode) {
            400 => 'Bad request. Please check your input.',
            401 => 'Unauthorized access. Please login again.',
            403 => 'Access forbidden. You do not have permission.',
            404 => 'The requested resource was not found.',
            422 => 'Validation error. Please check your input.',
            429 => 'Too many requests. Please try again later.',
            500 => 'Internal server error. Please try again later.',
            502 => 'Bad gateway. The server is temporarily unavailable.',
            503 => 'Service unavailable. Please try again later.',
            default => "Request failed with status code {$statusCode}."
        };
    }

    /**
     * Check if API is available
     */
    public function checkApiHealth(): bool
    {
        try {
            $response = Http::timeout(5)->get($this->baseUrl . '/public/system-status');
            return $response->successful();
        } catch (\Exception $e) {
            Log::error("API health check failed", ['error' => $e->getMessage()]);
            return false;
        }
    }
}