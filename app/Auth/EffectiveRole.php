<?php

namespace App\Auth;

use App\Models\User;
use Spatie\Permission\Models\Role as StoredRole;

final class EffectiveRole
{
    public const SESSION_KEY = 'dsms.testing_role';

    public static function enabled(): bool
    {
        return app()->environment(['local', 'testing']);
    }

    public static function selected(User $user): ?Role
    {
        if (! self::enabled() || ! request()->hasSession() || request()->user()?->id !== $user->id || AccountAccess::role($user) !== Role::Developer) return null;
        $value = request()->session()->get(self::SESSION_KEY);
        $role = is_string($value) ? Role::tryFrom($value) : null;
        return $role === Role::Developer ? null : $role;
    }

    public static function role(User $user): ?Role
    {
        return self::selected($user) ?? AccountAccess::role($user);
    }

    public static function allows(User $user, string $permission): ?bool
    {
        if ($role = self::selected($user)) {
            return in_array($permission, PermissionCatalogue::forRole($role), true)
                && (StoredRole::query()->where('name', $role->value)->where('guard_name', 'web')->first()?->hasPermissionTo($permission) ?? false);
        }
        if (! in_array($permission, PermissionCatalogue::all(), true)) return null;
        return $user->checkPermissionTo($permission);
    }
}
