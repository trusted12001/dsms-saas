<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AuthorizationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DeveloperDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AuthorizationSeeder::class);
        $this->withoutVite();
    }

    public function test_developer_dashboard_displays_current_configuration(): void
    {
        config(['dsms.theme' => 'cyber-mint']);
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('developer');
        $this->actingAs($user)->get('/developer')->assertOk()
            ->assertSee('Developer Control Centre')->assertSee('Cyber Mint')
            ->assertSee('Connected')->assertSee(PHP_VERSION)->assertSee('Role testing')->assertSee('Start role testing');
    }

    public function test_dashboard_is_restricted_to_developer(): void
    {
        $this->get('/developer')->assertRedirect('/login');
        foreach (['business-owner', 'manager', 'sales', 'accounts'] as $role) {
            $user = User::factory()->create(['is_active' => true]);
            $user->assignRole($role);
            $this->actingAs($user)->get('/developer')->assertForbidden();
        }
    }
}
