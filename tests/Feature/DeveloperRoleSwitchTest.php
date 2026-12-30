<?php

namespace Tests\Feature;

use App\Auth\EffectiveRole;
use App\Models\User;
use Database\Seeders\AuthorizationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeveloperRoleSwitchTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AuthorizationSeeder::class);
        $this->withoutVite();
    }

    private function account(string $role): User
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole($role);
        return $user;
    }

    public function test_each_role_has_its_own_navigation_and_can_return(): void
    {
        $dev = $this->account('developer');
        $this->actingAs($dev);
        foreach (['business-owner', 'manager', 'sales', 'accounts'] as $role) {
            $this->post('/developer/testing-role', ['role' => $role])->assertRedirect('/app');
            $page = $this->get('/app')->assertOk()->assertSee('Developer Testing Mode')->assertSee('Return to Developer');
            if ($role === 'accounts') $page->assertDontSee('Register student');
            else $page->assertSee('Register student');
            $this->get('/developer')->assertForbidden();
            $this->get('/developer/organization')->assertForbidden();
            $this->get('/app/users')->assertStatus($role === 'business-owner' ? 200 : 403);
            $this->post('/developer/testing-role/exit')->assertRedirect('/developer');
            $this->get('/developer')->assertOk();
            $this->assertSame(['developer'], $dev->fresh()->getRoleNames()->all());
        }
    }

    public function test_owner_testing_can_write_but_cannot_provision_owner_and_audit_preserves_identity(): void
    {
        $dev = $this->account('developer');
        $this->actingAs($dev)->post('/developer/testing-role', ['role' => 'business-owner'])->assertRedirect('/app');
        $payload = ['name' => 'Testing Sales', 'email' => 'testing-sales@example.com', 'role' => 'sales', 'is_active' => 0, 'password' => 'RiverOakHill', 'password_confirmation' => 'RiverOakHill'];
        $this->post('/app/users', array_replace($payload, ['role' => 'business-owner']))->assertSessionHasErrors('role');
        $this->post('/app/users', $payload)->assertRedirect('/app/users');
        $subject = User::where('email', $payload['email'])->firstOrFail();
        $this->assertDatabaseHas('audit_events', ['actor_id' => $dev->id, 'actor_role' => 'developer', 'effective_role' => 'business-owner', 'subject_id' => $subject->id, 'action' => 'account.created']);
        $this->post('/developer/testing-role/exit')->assertRedirect('/developer');
        $this->assertDatabaseHas('audit_events', ['actor_id' => $dev->id, 'action' => 'testing.ended', 'effective_role' => 'business-owner']);
    }

    public function test_switching_rejects_non_developer_invalid_roles_and_production(): void
    {
        $this->actingAs($this->account('sales'))->post('/developer/testing-role', ['role' => 'business-owner'])->assertForbidden();
        $this->actingAs($this->account('developer'))->post('/developer/testing-role', ['role' => 'developer'])->assertSessionHasErrors('role');
        $this->app->instance('env', 'production');
        $token = \Illuminate\Support\Str::random(40);
        $this->withSession(['_token' => $token])
            ->post('/developer/testing-role', [
                'role' => 'business-owner',
                '_token' => $token,
            ])
            ->assertForbidden()
            ->assertSessionMissing(EffectiveRole::SESSION_KEY);
        $this->withSession([EffectiveRole::SESSION_KEY => 'business-owner'])->get('/app')->assertForbidden();
    }

    public function test_logout_clears_testing_role(): void
    {
        $this->actingAs($this->account('developer'))->post('/developer/testing-role', ['role' => 'sales'])->assertRedirect('/app');
        $this->post('/logout')->assertRedirect('/login')->assertSessionMissing(EffectiveRole::SESSION_KEY);
        $this->assertGuest();
    }
}
