<?php

namespace App\Livewire\Actions;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;

class Logout
{
    /**
     * Log the current user out of the application.
     */
    public function __invoke(): void
    {
        Log::info('Logout action invoked');
        // Log::info('User before logout: ' . (Auth::check() ? Auth::user()->email : 'Not authenticated'));
        
        Auth::guard('web')->logout();

        Session::invalidate();
        Session::regenerateToken();
        
        Log::info('Logout completed');
    }
}
