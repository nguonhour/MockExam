<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();
        // Check if user has admin privileges (includes both admin and super_admin)
        if (!$user->hasAdminAccess()) {
            abort(403, 'Access denied. Admin privileges required.');
        }
        
        if (!$request->user() || !$request->user()->isAdmin()) {
            abort(403, 'Access denied. Admin privileges required.');
        }

        return $next($request);
    }
}