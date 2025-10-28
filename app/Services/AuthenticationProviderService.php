<?php

namespace App\Services;

use App\Models\User;
use App\Models\AuthenticationProvider;

class AuthenticationProviderService
{
    public function findUserByPhone(string $phoneNumber): ?User
    {
        $provider = AuthenticationProvider::where('provider_name', 'phone')
                                         ->where('identifier', $phoneNumber)
                                         ->first();
                                         
        return $provider?->user;
    }

    public function findUserByFirebaseUid(string $firebaseUid): ?User
    {
        $provider = AuthenticationProvider::where('provider_name', 'firebase')
                                         ->where('provider_id', $firebaseUid)
                                         ->first();
        
        return $provider?->user;
    }

    public function createPhoneProvider(User $user, string $phoneNumber): AuthenticationProvider
    {
        return AuthenticationProvider::create([
            'user_id' => $user->id,
            'provider_name' => 'phone',
            'identifier' => $phoneNumber,
            'verified_at' => now(),
        ]);
    }

    public function createFirebaseProvider(User $user, string $firebaseUid, array $data): AuthenticationProvider
    {
        return AuthenticationProvider::create([
            'user_id' => $user->id,
            'provider_name' => 'firebase',
            'provider_id' => $firebaseUid,
            'identifier' => $data['phone'] ?? $data['email'],
            'provider_data' => $data,
            'verified_at' => now(),
        ]);
    }

    public function getUserProviders(User $user): array
    {
        return $user->authenticationProviders->groupBy('provider_name')->toArray();
    }

    public function verifyPhoneProvider(string $phoneNumber): bool
    {
        $provider = AuthenticationProvider::where('provider_name', 'phone')
                                         ->where('identifier', $phoneNumber)
                                         ->first();

        if ($provider) {
            $provider->update(['verified_at' => now()]);
            return true;
        }

        return false;
    }

    public function hasProvider(User $user, string $providerName, string $identifier): bool
    {
        return $user->authenticationProviders()
                   ->where('provider_name', $providerName)
                   ->where('identifier', $identifier)
                   ->exists();
    }
}