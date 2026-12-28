<?php

namespace App\Http\Middleware;

use App\Auth\AccountAccess;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureAccountAccess
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->user() || ! AccountAccess::role($request->user())) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        return $next($request);
    }
}
