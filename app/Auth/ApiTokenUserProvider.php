<?php

namespace App\Auth;

use App\Models\User;
use Illuminate\Auth\EloquentUserProvider;
use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Hash;

class ApiTokenUserProvider extends EloquentUserProvider
{
    /**
     * Retrieve a user by API token
     */
    public function retrieveByCredentials(array $credentials)
    {
        // Check if this is an API token request
        if (isset($credentials['api_token'])) {
            return $this->retrieveByApiToken($credentials['api_token']);
        }

        // Fall back to standard email/password
        return parent::retrieveByCredentials($credentials);
    }

    /**
     * Retrieve user by API token
     */
    protected function retrieveByApiToken($token)
    {
        if (empty($token)) {
            return null;
        }

        // Hash the token for secure comparison
        return User::where('api_token', hash('sha256', $token))->first();
    }

    /**
     * Validate credentials - handle both password and API token
     */
    public function validateCredentials(Authenticatable $user, array $credentials)
    {
        // If API token authentication
        if (isset($credentials['api_token'])) {
            return $user->api_token === hash('sha256', $credentials['api_token']);
        }

        // Standard password validation
        return parent::validateCredentials($user, $credentials);
    }
}
