<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SuperAdminMiddleware
{
    /**
     * Handle an incoming request for super admin access
     * Only allows super admins (@admin.edu.itc)
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();
        
        // Check if user is specifically a super admin
        if (!$user->isSuperAdmin()) {
            abort(403, 'Access denied. Super Admin privileges required.');
        }

        // if ($user->user_type !== 'super_admin') {
        //     abort(403, 'Unauthorized. Super Admin access required.');
        // }
        if (! method_exists($user, 'isSuperAdmin') || ! $user->isSuperAdmin()) {
            abort(403, 'Unauthorized. Super Admin access required.');
        }

        return $next($request);
    }
}