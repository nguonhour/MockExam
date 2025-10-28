<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\FirebaseAuthController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Api\AdminApiController;
use App\Http\Controllers\Api\SuperAdminApiController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');





Route::middleware(['auth:sanctum'])->group(function(){

    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    Route::prefix('v1')->group(function (){

        Route::prefix('super-admin')->group(function (){
            Route::get('/dashboard-data', [SuperAdminApiController::class, 'getDashboardData']);
            Route::get('/users-list', [SuperAdminApiController::class, 'getUsers']);
            Route::get('/admin-list', [SuperAdminApiController::class, 'getAdmin']);
            Route::get('/analytics-data', [SuperAdminApiController::class, 'getAnalytics']);
            Route::get('/system-stats', [SuperAdminApiController::class, 'getSystemStats']);
            // Route::post('/users', [SuperAdminApiController::class, 'createUser']);
            // Route::get('/users/{id}', [SuperAdminApiController::class, 'getUser']);
            // Route::put('/users/{id}', [SuperAdminApiController::class, 'updateUser']);
            // Route::delete('/users/{id}', [SuperAdminApiController::class, 'deleteUser']);
        });

        // Admin API routes
        Route::prefix('admin')->group(function () {
            Route::get('/dashboard-data', [AdminApiController::class, 'getDashboardData']);
            Route::get('/users-list', [AdminApiController::class, 'getUsers']);
            Route::get('/content-data', [AdminApiController::class, 'getContent']);
            Route::get('/reports-data', [AdminApiController::class, 'getReports']);
            // Route::post('/users', [AdminApiController::class, 'createUser']);
            // Route::get('/users/{id}', [AdminApiController::class, 'getUser']);
            // Route::put('/users/{id}', [AdminApiController::class, 'updateUser']);
            // Route::delete('/users/{id}', [AdminApiController::class, 'deleteUser']);
        });
        
        // User API routes
        Route::prefix('user')->group(function () {
            Route::get('/dashboard-data', [UserApiController::class, 'getDashboardData']);
            Route::get('/settings-data', [UserApiController::class, 'getSettings']);
            Route::get('/preferences-data', [UserApiController::class, 'getPreferences']);
        });

    });
});

Route::post('/firebase/login', [FirebaseAuthController::class, 'login']);

Route::prefix('v1/public')->group(function (){

    Route::get('/system-status', function () {
        return response()->json([
            'status' => 'operational',
            'timestamp' => now(),
            'version' => '1.0.0'
        ]);
    });
});