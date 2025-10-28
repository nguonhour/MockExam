<?php

// namespace App\Http\Controllers\Auth;

// use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Auth;
// use Laravel\Socialite\Facades\Socialite;
// use App\Models\User;
// use App\Models\userProfiles;
// use App\Models\AuthenticationProviders;
// use Illuminate\Support\Str;

// class SocialLoginController extends Controller
// {
//     public function redirect($provider)
//     {
//         return Socialite::driver($provider)->redirect();
//     }

//     public function callback($provider)
//     {
//         try {
//             $socialUser = Socialite::driver($provider)->user();

//             $user = User::firstOrCreate(
//                 ['email' => $socialUser->getEmail()],
//                 [
//                     'name' => $socialUser->getName() ?? $socialUser->getNickname(),
//                     'password' => bcrypt(Str::random(16)),
//                     'user_type' => 'user'
//                 ]
//             );

//             Auth::login($user);

//             return redirect('user/dashboard');
//         } catch (\Exception $e) {
//             return redirect('/login')->withErrors(['error' => 'Login failed: '.$e->getMessage()]);
//         }
//     }
// }

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\User;
use App\Models\userProfiles;
use App\Models\AuthenticationProviders;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class SocialLoginController extends Controller
{
    public function redirect($provider)
    {
        return Socialite::driver($provider)->redirect();
    }

    public function callback($provider)
    {
        try {
            $socialUser = Socialite::driver($provider)->user();

            // Check if user exists
            $user = User::where('email', $socialUser->getEmail())->first();

            if (!$user) {
                // Create new user with complete profile
                DB::transaction(function () use ($socialUser, $provider, &$user) {
                    // Create user
                    $user = User::create([
                        'name' => $socialUser->getName() ?? $socialUser->getNickname(),
                        'email' => $socialUser->getEmail(),
                        'password' => bcrypt(Str::random(16)),
                        'user_type' => 'user',
                        'email_verified_at' => now(),
                    ]);

                    // Create user profile to prevent null errors
                    $fullName = $user->name ?? 'User';
                    $names = explode(' ', $fullName, 2);
                    
                    userProfiles::create([
                        'user_id' => $user->id,
                        'first_name' => $names[0] ?? 'User',
                        'last_name' => $names[1] ?? '',
                        'dob' => '1990-01-01', // Default date instead of null
                        'gender' => 'other', // Default gender instead of null
                        'avatar' => $socialUser->getAvatar(),
                        'society' => 'N/A', // Add if required
                        'address' => 'N/A', // Add if required
                        'street' => 'N/A', // Add if required
                        'city' => 'N/A', // Add if required
                        'state' => 'N/A', // Add if required
                        'postal_code' => '00000', // Add if required
                        'country' => 'N/A', // Add if required
                    ]);

                    // Create authentication provider record
                    AuthenticationProviders::create([
                        'user_id' => $user->id,
                        'provider_name' => $provider,
                        'provider_id' => $socialUser->getId(),
                        'identifier' => $socialUser->getEmail(),
                        'is_primary' => true,
                        'verified_at' => now(),
                    ]);
                });
            } else {
                // Ensure existing user has a profile
                if (!$user->profile) {
                    $fullName = $user->name ?? 'User';
                    $names = explode(' ', $fullName, 2);
                    
                    userProfiles::create([
                        'user_id' => $user->id,
                        'first_name' => $names[0] ?? 'User',
                        'last_name' => $names[1] ?? '',
                        'dob' => '1990-01-01',
                        'gender' => 'other',
                        'avatar' => $socialUser->getAvatar(),
                        'society' => 'N/A',
                        'address' => 'N/A',
                        'street' => 'N/A',
                        'city' => 'N/A',
                        'state' => 'N/A',
                        'postal_code' => '00000',
                        'country' => 'N/A',
                    ]);
                }
            }

            Auth::login($user);

            return redirect('/user/dashboard');
        } catch (\Exception $e) {
            Log::error('Social login error: ' . $e->getMessage());
            return redirect('/login')->withErrors(['error' => 'Login failed: '.$e->getMessage()]);
        }
    }
}