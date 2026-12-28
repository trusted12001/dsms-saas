<?php

namespace App\Auth;

use App\Models\User;

final class AccountAccess
{
    public static function role(User $user): ?Role
    {
        $roles = $user->roles()->get();
        if (! $user->is_active || $roles->count() !== 1 || $roles->first()->guard_name !== 'web' || $user->permissions()->exists()) {
            return null;
        }

        return Role::tryFrom($roles->first()->name);
    }

    public static function destination(Role $role): string
    {
        return match ($role) {
            Role::Developer => 'developer.home',
            Role::SuperAdmin => 'super-admin.home',
            default => 'business.home',
        };
    }
}
