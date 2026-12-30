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
        $this->assertDatabaseCount('roles', 5);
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
            'business-owner' => [true, true, true, true, true, false],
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
    public function test_legacy_super_admin_is_retired_without_elevation(): void
    {
        $this->seed(AuthorizationSeeder::class);
        $legacy = StoredRole::create(['name'=>'super-admin','guard_name'=>'web']);
        $user = User::factory()->create(['is_active'=>true]);
        $user->assignRole($legacy);
        // Simulate a pre-upgrade installation; the archive table is already present in fresh test databases.
        \Illuminate\Support\Facades\Schema::drop('retired_super_admin_accounts');
        $migration = require database_path('migrations/2026_12_30_210000_retire_super_admin_role.php');
        $migration->up();
        $this->assertFalse($user->fresh()->is_active);
        $this->assertCount(0,$user->fresh()->roles);
        $this->assertSame(1,$user->fresh()->access_version);
        $this->assertDatabaseHas('retired_super_admin_accounts',['user_id'=>$user->id,'was_active'=>true]);
        $this->assertDatabaseMissing('roles',['name'=>'super-admin']);
    }
}
