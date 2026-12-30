<?php

namespace App\Http\Middleware;

use App\Auth\AccountAccess;
use App\Auth\EffectiveRole;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureAccountAccess
{
    public function handle(Request $request, Closure $next)
    {
        if (! $request->user() || ! AccountAccess::role($request->user()) || (int) $request->session()->get('access_version', 0) !== (int) $request->user()->access_version) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login');
        }

        if ($request->session()->has(EffectiveRole::SESSION_KEY) && ! EffectiveRole::selected($request->user())) {
            $request->session()->forget(EffectiveRole::SESSION_KEY);
            abort(403);
        }
        if (EffectiveRole::selected($request->user()) && $request->routeIs('password.change*')) abort(403);

        if ($request->user()->must_change_password && ! $request->routeIs('password.change*')) {
            return redirect()->route('password.change');
        }

        return $next($request);
    }
}
