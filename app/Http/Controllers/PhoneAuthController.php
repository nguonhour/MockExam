<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\userProfiles;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Str;

class PhoneAuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.phone-register');
    }

    public function showLogin()
    {
        return view('auth.phone-login');
    }

    public function sendOTP(Request $request)
    {
        $request->validate([
            'phone' => 'required|string|min:10|max:15',
            'action' => 'required|in:register,login'
        ]);

        $phone = $this->formatPhone($request->phone);
        
        // Check if user exists for login
        if ($request->action === 'login') {
            $exists = DB::table('authentication_providers')
                ->where('provider_name', 'phone')
                ->where('provider_id', $phone)
                ->exists();
                
            if (!$exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Phone number not registered. Please register first.'
                ], 404);
            }
        }

        // Check if phone already exists for registration
        if ($request->action === 'register') {
            $exists = DB::table('authentication_providers')
                ->where('provider_name', 'phone')
                ->where('provider_id', $phone)
                ->exists();
                
            if ($exists) {
                return response()->json([
                    'success' => false,
                    'message' => 'Phone number already registered. Please login instead.'
                ], 409);
            }
        }

        // Generate OTP
        $otp = rand(100000, 999999);
        
        // Store OTP in session with expiry (5 minutes)
        session([
            'phone_otp' => $otp,
            'phone_number' => $phone,
            'otp_expires_at' => now()->addMinutes(5),
            'otp_action' => $request->action
        ]);

        // In production, send SMS using services like Twilio, AWS SNS, etc.
        // For development, we'll just return the OTP
        return response()->json([
            'success' => true,
            'message' => 'OTP sent successfully',
            'otp' => $otp, // Remove this in production
            'phone' => $phone
        ]);
    }

    public function verifyOTP(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'otp' => 'required|string|size:6',
            'action' => 'required|in:register,login',
            'first_name' => 'required_if:action,register|string|max:255',
            'last_name' => 'required_if:action,register|string|max:255',
        ]);

        // Check if OTP is valid
        if (!session('phone_otp') || 
            !session('otp_expires_at') || 
            session('otp_expires_at') < now() ||
            session('phone_otp') != $request->otp ||
            session('phone_number') != $request->phone ||
            session('otp_action') != $request->action) {
            
            return response()->json([
                'success' => false,
                'message' => 'Invalid or expired OTP'
            ], 400);
        }

        if ($request->action === 'register') {
            return $this->registerUser($request);
        } else {
            return $this->loginUser($request);
        }
    }

    private function registerUser(Request $request)
    {
        try {
            DB::transaction(function () use ($request) {
                // Create user
                $user = User::create([
                    'name' => $request->first_name . ' ' . $request->last_name,
                    'email' => $request->phone . '@phone.local', // Dummy email
                    'password' => Hash::make(Str::random(32)), // Random password
                    'user_type' => 'user',
                    'email_verified_at' => now(), // Auto verify phone users
                ]);

                // Create user profile
                userProfiles::create([
                    'user_id' => $user->id,
                    'first_name' => $request->first_name,
                    'last_name' => $request->last_name,
                ]);

                // Create authentication provider record
                DB::table('authentication_providers')->insert([
                    'user_id' => $user->id,
                    'provider_name' => 'phone',
                    'provider_id' => $request->phone,
                    'is_primary' => true,
                    'verified_at' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Fire registered event and login user
                event(new Registered($user));
                Auth::login($user);
            });

            // Clear OTP session data
            session()->forget(['phone_otp', 'phone_number', 'otp_expires_at', 'otp_action']);

            return response()->json([
                'success' => true,
                'message' => 'Registration successful',
                'redirect_url' => route('dashboard')
            ]);

        } catch (\Exception $e) {
        // Log the actual error for debugging
        Log::error('Phone registration failed', [
            'error' => $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'phone' => $request->phone,
            'first_name' => $request->first_name,
            'last_name' => $request->last_name
        ]);

        return response()->json([
            'success' => false,
            'message' => 'Registration failed: ' . $e->getMessage(), // Show actual error in development
            'debug' => [
                'error' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]
        ], 500);
    }
    }

    private function loginUser(Request $request)
    {
        try {
            // Find user by phone number
            $authProvider = DB::table('authentication_providers')
                ->where('provider_name', 'phone')
                ->where('provider_id', $request->phone)
                ->first();

            if (!$authProvider) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            $user = User::find($authProvider->user_id);
            
            if (!$user) {
                return response()->json([
                    'success' => false,
                    'message' => 'User account not found'
                ], 404);
            }

            // Login user
            Auth::login($user);

            // Clear OTP session data
            session()->forget(['phone_otp', 'phone_number', 'otp_expires_at', 'otp_action']);

            return response()->json([
                'success' => true,
                'message' => 'Login successful',
                'redirect_url' => route('dashboard')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Login failed. Please try again.'
            ], 500);
        }
    }

    private function formatPhone($phone)
    {
        // Remove any non-numeric characters
        $phone = preg_replace('/[^0-9]/', '', $phone);
        
        // Add country code if not present (assuming +1 for US)
        if (strlen($phone) === 10) {
            $phone = '1' . $phone;
        }
        
        return '+' . $phone;
    }
}