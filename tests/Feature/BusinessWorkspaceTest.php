<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AuthorizationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessWorkspaceTest extends TestCase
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

    public function test_business_workspace_access_and_pending_data(): void
    {
        $this->get('/app')->assertRedirect('/login');
        foreach (['developer','business-owner','manager','sales','accounts'] as $role) {
            $this->actingAs($this->account($role))->get('/app')->assertOk()
                ->assertSee('Training Packages')->assertSee('Module pending')
                ->assertSee('Student and payment modules not connected yet.')
                ->assertDontSee('₦185,000')->assertDontSee('Student 001');
        }
    }

    public function test_dashboard_navigation_and_actions_follow_permissions(): void
    {
        $this->actingAs($this->account('business-owner'))->get('/app')->assertOk()
            ->assertSee('Branch Management')->assertSee('Revenue overview')->assertSee('Register student');
        $this->actingAs($this->account('manager'))->get('/app')->assertOk()
            ->assertSee('Register student')->assertDontSee('Branch Management')->assertDontSee('Revenue overview');
        $this->actingAs($this->account('sales'))->get('/app')->assertOk()
            ->assertSee('Top up payment')->assertDontSee('Instructors')->assertDontSee('Revenue overview');
        $this->actingAs($this->account('accounts'))->get('/app')->assertOk()
            ->assertSee('Revenue overview')->assertSee('Record payment')->assertDontSee('Register student');
    }

    public function test_commercial_permissions_are_owner_controlled(): void
    {
        foreach (['developer','business-owner','manager','sales','accounts'] as $role) {
            $user = $this->account($role);
            $this->assertTrue($user->can('packages.view'));
            foreach (['packages.manage','packages.pricing.manage','reports.discounts.view'] as $permission) {
                $this->assertSame($role === 'business-owner', $user->can($permission), "$role: $permission");
            }
            $this->assertSame(in_array($role, ['business-owner','manager'], true), $user->can('discounts.apply'));
        }
    }
}
