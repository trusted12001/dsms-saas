<?php

namespace App\Http\Controllers;

use App\Auth\AccountAccess;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginController
{
    public function store(Request $request)
    {
        $data = $request->validate(['email' => ['required', 'string', 'email', 'max:254'], 'password' => ['required', 'string', 'max:72']]);
        if (strlen($data["password"]) > 72) {
            throw ValidationException::withMessages(["email" => "Unable to sign in with these credentials."]);
        }
        $email = Str::lower(trim($data['email']));
        $key = 'dsms-login:'.hash('sha256', $email.'|'.$request->ip());
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['email' => 'Too many attempts. Try again in '.RateLimiter::availableIn($key).' seconds.']);
        }
        RateLimiter::hit($key, 60);
        $user = User::where('email', $email)->first();
        $valid = Auth::getProvider()->validateCredentials($user ?? new User(['password' => Hash::make(Str::random(32))]), ['password' => $data['password']]);
        $role = $user && $valid ? AccountAccess::role($user) : null;
        if (! $role) {
            throw ValidationException::withMessages(['email' => 'Unable to sign in with these credentials.']);
        }
        Auth::getProvider()->rehashPasswordIfRequired($user, ['password' => $data['password']]);
        $user->forceFill(['last_login_at' => now()])->save();
        Auth::login($user, false);
        $request->session()->regenerate();
        $request->session()->forget(\App\Auth\EffectiveRole::SESSION_KEY);
        $request->session()->put('access_version', (int) $user->access_version);
        RateLimiter::clear($key);

        return redirect()->route($user->must_change_password ? 'password.change' : AccountAccess::destination($role));
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
