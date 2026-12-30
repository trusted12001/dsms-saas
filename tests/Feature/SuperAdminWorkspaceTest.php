<?php

namespace Tests\Feature;

use App\Auth\Role;
use App\Models\User;
use App\Support\Audit;
use Database\Seeders\AuthorizationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SuperAdminWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(AuthorizationSeeder::class);
        $this->withoutVite();
    }

    private function account(string $role, string $name): User
    {
        $user = User::factory()->create(['is_active'=>true, 'name'=>$name]);
        $user->assignRole($role);
        return $user;
    }

    public function test_workspace_is_restricted_to_administrators(): void
    {
        $paths = ['/super-admin','/super-admin/roles','/super-admin/audit'];
        foreach ($paths as $path) $this->get($path)->assertRedirect('/login');
        foreach (['business-owner','manager','sales','accounts'] as $role) {
            $this->actingAs($this->account($role,$role));
            foreach ($paths as $path) $this->get($path)->assertForbidden();
        }
        foreach (['developer','super-admin'] as $role) {
            $this->actingAs($this->account($role,$role));
            foreach ($paths as $path) $this->get($path)->assertOk();
        }
    }

    public function test_dashboard_and_role_matrix_are_business_scoped(): void
    {
        $admin = $this->account('super-admin','Local Administrator');
        $this->account('developer','Protected Developer');
        $this->account('sales','Sales Person');
        $this->account('manager','Inactive Manager')->forceFill(['is_active'=>false])->save();
        $this->actingAs($admin)->get('/super-admin')->assertOk()->assertViewHas('total',2)->assertViewHas('active',1)->assertDontSee('Protected Developer');
        $this->get('/super-admin/roles')->assertOk()->assertSee('payments.create')->assertDontSee('branding.manage')->assertDontSee('users.super-admin.provision');
        $this->post('/super-admin/roles',[])->assertStatus(405);
    }

    public function test_audit_is_filtered_and_never_exposes_protected_events_or_details(): void
    {
        $admin = $this->account('super-admin','Local Administrator');
        $developer = $this->account('developer','Protected Developer');
        $sales = $this->account('sales','Visible Sales');
        $manager = $this->account('manager','Visible Manager');
        Audit::account($admin,Role::SuperAdmin,'account.created',$sales,['private'=>'SECRET_DETAIL']);
        Audit::account($admin,Role::SuperAdmin,'account.updated',$manager,[]);
        Audit::account($developer,Role::Developer,'account.created',$sales,[]);
        Audit::account($admin,Role::SuperAdmin,'account.updated',$developer,[]);
        Audit::account($admin,Role::SuperAdmin,'unknown.event',$sales,[]);
        $this->actingAs($admin)->get('/super-admin/audit')->assertOk()->assertViewHas('events',fn($events)=>$events->total()===2)->assertSee('Visible Sales')->assertDontSee('Protected Developer')->assertDontSee('SECRET_DETAIL');
        $this->get('/super-admin/audit?q=sales&action=account.created')->assertOk()->assertViewHas('events',fn($events)=>$events->total()===1)->assertDontSee('Visible Manager');
        $this->get('/super-admin')->assertOk()->assertViewHas('recent',fn($events)=>$events->count()===2);
    }
}
