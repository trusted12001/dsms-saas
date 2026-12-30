<?php

namespace App\Auth;

final class PermissionCatalogue
{
    public const COMMON = ['workspace.business.access', 'dashboard.view', 'students.view', 'payments.view', 'payments.create'];
    public const OPERATIONS = ['students.create', 'instructors.manage', 'vehicles.manage', 'lessons.manage', 'reports.operational.view'];
    public const FINANCE = ['expenses.create', 'reports.financial.view'];
    public const OWNER = ['refunds.approve', 'settings.business.manage', 'packages.manage', 'packages.pricing.manage', 'reports.discounts.view'];
    public const PACKAGE_VIEW = ['packages.view'];
    public const DISCOUNTS = ['discounts.apply'];
    public const ADMIN = ['users.manage', 'roles.business.assign', 'audit.local.view'];
    public const DEVELOPER = ['workspace.developer.access', 'branding.manage', 'settings.technical.manage', 'users.owner.provision', 'diagnostics.view', 'audit.view', 'support.access', 'support.preview'];

    public static function all(): array
    {
        return array_values(array_unique(array_merge(self::COMMON, self::OPERATIONS, self::FINANCE, self::OWNER, self::ADMIN, self::DEVELOPER, self::PACKAGE_VIEW, self::DISCOUNTS)));
    }

    public static function forRole(Role $role): array
    {
        return match ($role) {
            Role::Developer => array_values(array_diff(self::all(), ['packages.manage', 'packages.pricing.manage', 'discounts.apply', 'reports.discounts.view'])),
            Role::BusinessOwner => array_merge(self::COMMON, self::OPERATIONS, self::FINANCE, self::OWNER, self::PACKAGE_VIEW, self::DISCOUNTS, self::ADMIN),
            Role::Manager => array_merge(self::COMMON, self::OPERATIONS, self::PACKAGE_VIEW, self::DISCOUNTS),
            Role::Sales => array_merge(self::COMMON, self::PACKAGE_VIEW, ['students.create']),
            Role::Accounts => array_merge(self::COMMON, self::FINANCE, self::PACKAGE_VIEW),
        };
    }
}
