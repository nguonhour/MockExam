<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\imageProfile;
use App\Models\userProfiles;
use App\Models\AuthenticationProviders;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            //
            'phone' => ['nullable', 'string', 'max:20'],
            'user_type' => ['nullable', 'string', 'in:admin,customer,user'],
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif', 'max:2048'],

            // 'first_name' => ['nullable', 'string', 'max:255'],
            // 'last_name' => ['nullable', 'string', 'max:255'],
            // 'dob' => ['nullable', 'date'],
            // 'gender' => ['nullable', 'string', 'in:male,female,other'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            //
            'phone' => $request->phone,
            'user_type' => $request->user_type ?? 'user',
            'avatar' => $request->file('avatar')->store('avatars', 'public'),
        ]);

        // Create user profile record
        $userProfile = userProfiles::create([
            'user_id' => $user->id,
            'first_name' => $request->first_name ?? '',
            'last_name' => $request->last_name ?? '',
            'dob' => $request->dob ?? null,
            'gender' => $request->gender ?? null,
            'avatar' => null, // This will store the avatar path
        ]);

        // Handle avatar upload and create image profile
        $avatarPath = null;
        if ($request->hasFile('avatar')) {
            $avatarFile = $request->file('avatar');
            $avatarPath = $avatarFile->store('avatars', 'public');
            
            // Create image profile record
            imageProfile::create(attributes: [
                'user_profile_id' => $userProfile->id, // ✅ Correct relationship
                'image_path' => $avatarPath,
                'image_name' => $avatarFile->getClientOriginalName(),
                'image_type' => $avatarFile->getMimeType(),
                'image_size' => $avatarFile->getSize(),
                'mime_type' => $avatarFile->getMimeType(),
                'is_primary' => true,
            ]);
            $userProfile->update(['avatar' => $avatarPath]);
        }


        // Create authentication provider record (for phone auth)
        if ($request->phone) {
            AuthenticationProviders::create([
                'user_id' => $user->id,
                'provider' => 'phone',
                'provider_id' => $request->phone,
                'identifier' => $request->phone,
                'provider_data' => json_encode([
                    'phone_number' => $request->phone,
                    'verified' => false,
                    'registered_at' => now()->toDateTimeString(),
                    'registration_method' => 'web'
                ]),
                'is_primary' => false,
                'verified_at' => null,
            ]);
        }

         // Create email provider record
        AuthenticationProviders::create([
            'user_id' => $user->id,
            'provider' => 'email',
            'provider_id' => $user->email,
            'identifier' => $user->email,
            // 'provider_id' => $request->email,
            // 'identifier' => $request->email,
            'provider_data' => json_encode([
                'email' => $request->email,
                'verified' => false,
                'registered_at' => now()->toDateTimeString(),
            ]),
            'is_primary' => true,
            'verified_at' => now(),
        ]);


        // $user->sendEmailVerificationNotification();

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}
