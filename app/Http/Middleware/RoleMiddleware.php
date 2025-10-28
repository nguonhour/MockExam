<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        // $userRole = auth()->user()->getUserRole();

        $user = Auth::user();
        $userRole = $user->getUserRole();

        // Define role hierarchy
        // $roleHierarchy = [
        //     'super_admin' => 3,  // Highest level (@admin.edu.itc)
        //     'admin' => 2,        // Middle level (@customer.edu.itc)  
        //     'user' => 1          // Lowest level (other emails)
        // ];

        // $requiredLevel = $roleHierarchy[$role] ?? 0;
        // $userLevel = $roleHierarchy[$userRole] ?? 0;

        // Special case: admin routes accessible by both admin and super_admin
        if ($role === 'admin' && in_array($userRole, ['admin', 'super_admin'])) {
            return $next($request);
        }

        // Check exact role match for specific roles
        if ($userRole !== $role) {
            abort(403, 'Access denied. Insufficient privileges.');
        }

        return $next($request);
    }
}
