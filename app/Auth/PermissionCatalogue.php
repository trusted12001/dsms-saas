<?php

namespace App\Auth;

final class PermissionCatalogue
{
    public const COMMON = ['workspace.business.access', 'dashboard.view', 'students.view', 'payments.view', 'payments.create'];
    public const OPERATIONS = ['students.create', 'instructors.manage', 'vehicles.manage', 'lessons.manage', 'reports.operational.view'];
    public const FINANCE = ['expenses.create', 'reports.financial.view'];
    public const OWNER = ['refunds.approve', 'settings.business.manage'];
    public const ADMIN = ['workspace.super-admin.access', 'users.manage', 'roles.business.assign', 'audit.local.view'];
    public const DEVELOPER = ['workspace.developer.access', 'branding.manage', 'settings.technical.manage', 'users.super-admin.provision', 'diagnostics.view', 'audit.view', 'support.access', 'support.preview'];

    public static function all(): array
    {
        return array_values(array_unique(array_merge(self::COMMON, self::OPERATIONS, self::FINANCE, self::OWNER, self::ADMIN, self::DEVELOPER)));
    }

    public static function forRole(Role $role): array
    {
        return match ($role) {
            Role::Developer => self::all(),
            Role::SuperAdmin => self::ADMIN,
            Role::BusinessOwner => array_merge(self::COMMON, self::OPERATIONS, self::FINANCE, self::OWNER),
            Role::Manager => array_merge(self::COMMON, self::OPERATIONS),
            Role::Sales => array_merge(self::COMMON, ['students.create']),
            Role::Accounts => array_merge(self::COMMON, self::FINANCE),
        };
    }
}
