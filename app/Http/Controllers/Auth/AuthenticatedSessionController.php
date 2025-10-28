<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }

    public function createPhone()
{
    return view('auth.phone-login');
}

public function storePhone(Request $request)
{
    $request->validate([
        'phone'    => 'required',
        'password' => 'required',
    ]);

    $authProvider = DB::table('authentication_providers')
        ->where('provider_name', 'phone')
        ->where('provider_id', $request->phone)
        ->first();

    if (!$authProvider) {
        return back()->withErrors(['phone' => 'Phone not found']);
    }

    $user = User::find($authProvider->user_id);

    if ($user && Hash::check($request->password, $user->password)) {
        Auth::login($user);
        return redirect()->route('dashboard');
    }

    return back()->withErrors(['password' => 'Invalid credentials']);
}

}
