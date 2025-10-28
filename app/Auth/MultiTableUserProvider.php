<?php

namespace App\Auth;

use App\Models\Admin;
use App\Models\Customer;
use App\Models\User;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;

class MultiTableUserProvider extends EloquentUserProvider
{
    public function retrieveByCredentials(array $credentials)
    {
        if (empty($credentials) || 
            (count($credentials) === 1 && str_contains(array_key_first($credentials), 'password'))) {
            return null;
        }

        $email = $credentials['email'] ?? null;
        
        if (!$email) {
            return null;
        }

        // Try to find user in different tables based on email domain or other logic
        if (str_ends_with($email, '@admin.edu.itc')) {
            return Admin::where('email', $email)->first();
        } elseif (str_ends_with($email, '@customer.edu.itc')) {
            return Customer::where('email', $email)->first();
        } else {
            return User::where('email', $email)->first();
        }
    }
}
