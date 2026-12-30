<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AuthorizationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AuthorizationSeeder::class);
        $this->withoutVite();
    }

    private function account(string $role, bool $active = true): User
    {
        $user = User::factory()->create(['is_active' => $active, 'password' => 'test-password']);
        $user->assignRole($role);
        return $user;
    }

    public function test_developer_login_and_workspace_access(): void
    {
        $user = $this->account('developer');
        $this->post('/login', ['email' => $user->email, 'password' => 'test-password'])->assertRedirect('/developer');
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);
        foreach (['/developer', '/app/administration', '/app'] as $path) {
            $this->get($path)->assertOk();
        }
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_inactive_and_invalid_credentials_are_denied(): void
    {
        $user = $this->account('developer', false);
        $this->post('/login', ['email' => $user->email, 'password' => 'test-password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_sales_cannot_access_privileged_workspaces_and_loses_access_when_deactivated(): void
    {
        $user = $this->account('sales');
        $this->actingAs($user)->get('/app')->assertOk();
        $this->get('/developer')->assertForbidden();
        $this->get('/app/administration')->assertForbidden();
        $user->forceFill(['is_active' => false])->save();
        $this->get('/app')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_multiple_roles_and_direct_permissions_are_denied(): void
    {
        $user = $this->account('sales');
        $user->assignRole('developer');
        $this->actingAs($user)->get('/developer')->assertRedirect('/login');
        $user->syncRoles(['sales']);
        $user->givePermissionTo('branding.manage');
        $this->actingAs($user)->get('/app')->assertRedirect('/login');
    }

    public function test_login_is_rate_limited(): void
    {
        $user = $this->account('sales');
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'wrong'])->assertSessionHasErrors('email');
        }
        $this->post('/login', ['email' => $user->email, 'password' => 'test-password'])->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
