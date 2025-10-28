<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuthenticationProviderService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FirebaseAuthController extends Controller
{
    public function showPhoneLogin()
    {
        return view('auth.phone-login');
    }

    public function showPhoneRegister()
    {
        return view('auth.phone-register');
    }

    public function authenticate(Request $request)
    {
        $request->validate([
            'token' => 'required|string'
        ]);

        try {
            // Resolve the service manually
            $authService = app(AuthenticationProviderService::class);
            
            $firebase = app('firebase.auth');
            $verifiedIdToken = $firebase->verifyIdToken($request->token);
            $firebaseUid = $verifiedIdToken->claims()->get('sub');
            $phoneNumber = $verifiedIdToken->claims()->get('phone_number');

            // Find user by phone or Firebase UID
            $user = $authService->findUserByPhone($phoneNumber) ?? 
                   $authService->findUserByFirebaseUid($firebaseUid);

            if ($user) {
                Auth::login($user);
                return response()->json([
                    'status' => 'success',
                    'redirect' => route('dashboard')
                ]);
            }

            return response()->json([
                'status' => 'error',
                'message' => 'User not found. Please register first.'
            ], 404);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Authentication failed: ' . $e->getMessage()
            ], 500);
        }
    }

    public function registerWithPhone(Request $request)
    {
        $request->validate([
            'token' => 'required|string',
            'phone' => 'required|string',
            'name' => 'nullable|string|max:255',
        ]);

        try {
            // Resolve the service manually
            $authService = app(AuthenticationProviderService::class);
            
            $firebase = app('firebase.auth');
            $verifiedIdToken = $firebase->verifyIdToken($request->token);
            $firebaseUid = $verifiedIdToken->claims()->get('sub');
            $phoneNumber = $verifiedIdToken->claims()->get('phone_number');

            // Check if user already exists with this phone
            $existingUser = $authService->findUserByPhone($phoneNumber);
            
            if ($existingUser) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Phone number already registered. Please login instead.',
                    'redirect' => route('phone.login')
                ], 400);
            }

            // Create new user
            $user = User::create([
                'name' => $request->name ?: 'Phone User',
                'email' => $phoneNumber . '@phone.temp',
                'phone' => $phoneNumber,
                'email_verified_at' => now(),
            ]);

            // Create Firebase provider
            $authService->createFirebaseProvider($user, $firebaseUid, [
                'phone' => $phoneNumber,
                'name' => $request->name,
            ]);

            // Create Phone provider
            $authService->createPhoneProvider($user, $phoneNumber);

            // Log the user in
            Auth::login($user);

            return response()->json([
                'status' => 'success',
                'message' => 'Registration successful!',
                'redirect' => route('dashboard')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Registration failed: ' . $e->getMessage()
            ], 500);
        }
    }
}