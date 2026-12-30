<?php

namespace App\Http\Controllers;

use App\Auth\AccountAccess;
use App\Auth\EffectiveRole;
use App\Auth\Role;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoleSwitchController
{
    public function start(Request $request)
    {
        $user = $request->user();
        abort_unless(EffectiveRole::enabled() && AccountAccess::role($user) === Role::Developer && ! EffectiveRole::selected($user), 403);
        $data = $request->validate(['role' => ['required', Rule::in(['business-owner', 'manager', 'sales', 'accounts'])]]);
        Audit::account($user, Role::Developer, 'testing.started', $user, ['target_role' => $data['role']]);
        $request->session()->forget(\App\Support\Branches::KEY);
        $request->session()->regenerate(true);
        $request->session()->put(EffectiveRole::SESSION_KEY, $data['role']);
        return redirect()->route('business.home');
    }

    public function stop(Request $request)
    {
        $user = $request->user();
        abort_unless(AccountAccess::role($user) === Role::Developer && EffectiveRole::selected($user), 403);
        Audit::account($user, Role::Developer, 'testing.ended', $user, []);
        $request->session()->forget(EffectiveRole::SESSION_KEY);
        $request->session()->forget(\App\Support\Branches::KEY);
        $request->session()->regenerate(true);
        return redirect()->route('developer.home');
    }
}
