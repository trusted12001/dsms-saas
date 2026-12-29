<?php

namespace App\Http\Controllers;

use App\Auth\AccountAccess;
use App\Auth\PasswordPolicy;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Support\Audit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class PasswordChangeController
{
    public function update(Request $request)
    {
        $role = AccountAccess::role($request->user());
        abort_unless($role, 403);
        $data = $request->validate(['current_password'=>['required','string','max:72'],'password'=>['required', ...PasswordPolicy::rules($role), 'confirmed','different:current_password']]);
        if (strlen($data['password']) > 72 || strlen($data['current_password']) > 72) throw ValidationException::withMessages(['password'=>'Password exceeds 72 bytes.']);
        $version = DB::transaction(function () use ($request,$data) {
            $user = User::lockForUpdate()->findOrFail($request->user()->id);
            $role = AccountAccess::role($user);
            abort_unless($role && (int)$request->session()->get('access_version',0) === (int)$user->access_version,403);
            validator($data, ['password'=>PasswordPolicy::rules($role)])->validate();
            if (!Hash::check($data['current_password'],$user->password)) throw ValidationException::withMessages(['current_password'=>'Current password is incorrect.']);
            $user->forceFill(['password'=>$data['password'],'must_change_password'=>false,'access_version'=>$user->access_version+1,'remember_token'=>null])->save();
            if (config('session.driver') === 'database') DB::connection(config('session.connection'))->table(config('session.table'))->where('user_id',$user->id)->delete();
            Audit::account($user,$role,'account.password_changed',$user,[]);
            return $user->access_version;
        });
        // Replace the guard's cached pre-change user with the persisted account.
        Auth::guard('web')->setUser($request->user()->fresh());
        $request->session()->regenerate(true);
        $request->session()->put('access_version',$version);
        return redirect()->route('home');
    }
}
