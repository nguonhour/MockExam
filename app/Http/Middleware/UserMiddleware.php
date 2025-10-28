<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserMiddleware
{
    /**
     * Handle an incoming request for regular user access
     * Only allows regular users (not admin or super admin)
     */
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();
        
        // Check if user is a regular user (not admin or super admin)
        // if (!$user->isUser()) {
        //     abort(403, 'Access denied. User account required.');
        // }

        if (!$user->isUser()) {
            if ($user->isAdmin()) {
                return redirect('admin.dashboard');
            } elseif ($user->isSuperAdmin()) {
                return redirect('super-admin.dashboard');
            } elseif ($user->isUser()) {
                return redirect('users.dashboard');
            } elseif ($user->isGuest()) {
                return redirect('guest.dashboard');
            } else {
                abort(403, 'Access denied. User account required.');
            }
        }

        return $next($request);
    }
}