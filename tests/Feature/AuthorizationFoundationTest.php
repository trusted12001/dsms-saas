<?php

namespace Tests\Feature;

use App\Auth\PermissionCatalogue;
use App\Auth\Role;
use App\Models\User;
use Database\Seeders\AuthorizationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role as StoredRole;
use Tests\TestCase;

class AuthorizationFoundationTest extends TestCase
{
    use RefreshDatabase;

    public function test_accounts_default_to_inactive_without_a_role(): void
    {
        $user = User::factory()->create()->refresh();
        $this->assertFalse($user->is_active);
        $this->assertNull($user->last_login_at);
        $this->assertCount(0, $user->roles);
        $this->assertFalse($user->isFillable('is_active'));
        $this->assertFalse($user->is_active);
    }

    public function test_seeder_is_repeatable_and_creates_no_accounts(): void
    {
        $this->seed(AuthorizationSeeder::class);
        $this->seed(AuthorizationSeeder::class);
        $this->assertDatabaseCount('roles', 6);
        $this->assertDatabaseCount('permissions', count(PermissionCatalogue::all()));
        $this->assertDatabaseCount('users', 0);
        $this->assertDatabaseCount('model_has_permissions', 0);
        foreach (Role::cases() as $role) {
            $this->assertEqualsCanonicalizing(PermissionCatalogue::forRole($role), StoredRole::findByName($role->value, 'web')->permissions->pluck('name')->all());
        }
    }

    public function test_approved_permission_boundaries(): void
    {
        $this->seed(AuthorizationSeeder::class);
        $expected = [
            'developer' => [true, true, true, true, true, true],
            'super-admin' => [false, false, false, false, true, false],
            'business-owner' => [true, true, true, true, false, false],
            'manager' => [true, true, false, false, false, false],
            'sales' => [true, true, false, false, false, false],
            'accounts' => [true, false, false, true, false, false],
        ];
        $permissions = ['payments.create', 'students.create', 'refunds.approve', 'reports.financial.view', 'users.manage', 'branding.manage'];
        foreach ($expected as $role => $checks) {
            $user = User::factory()->create();
            $user->assignRole($role);
            foreach ($permissions as $index => $permission) {
                $this->assertSame($checks[$index], $user->hasPermissionTo($permission), "$role: $permission");
            }
        }
    }
}
