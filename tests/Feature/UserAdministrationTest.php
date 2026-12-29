<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AuthorizationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserAdministrationTest extends TestCase
{
    use RefreshDatabase;
    protected function setUp(): void { parent::setUp(); $this->seed(AuthorizationSeeder::class); $this->withoutVite(); }
    private function account(string $role): User { $u=User::factory()->create(['is_active'=>true]); $u->assignRole($role); return $u; }
    private function payload(array $extra=[]): array { return array_replace(['name'=>'New Account','email'=>'new@example.com','role'=>'sales','is_active'=>0,'password'=>'Temporary-password-123','password_confirmation'=>'Temporary-password-123'],$extra); }
    public function test_developer_can_provision_inactive_super_admin_and_audit(): void
    {
        $dev=$this->account('developer'); $this->actingAs($dev)->get('/developer/users')->assertOk();
        $this->get('/developer/users/create')->assertOk();
        $this->post('/developer/users',$this->payload(['role'=>'super-admin']))->assertRedirect('/developer/users');
        $u=User::where('email','new@example.com')->firstOrFail(); $this->assertTrue($u->hasRole('super-admin')); $this->assertFalse($u->is_active); $this->assertTrue($u->must_change_password);
        $this->assertDatabaseHas('audit_events',['actor_id'=>$dev->id,'subject_id'=>$u->id,'action'=>'account.created']);
        $this->assertStringNotContainsString('Temporary-password-123',DB::table('audit_events')->value('details'));
    }
    public function test_super_admin_cannot_manage_privileged_accounts_or_escalate(): void
    {
        $dev=$this->account('developer'); $admin=$this->account('super-admin'); $sales=$this->account('sales');
        $this->actingAs($admin)->get('/super-admin/users')->assertOk()->assertDontSee($dev->email);
        $this->post('/super-admin/users',$this->payload(['role'=>'super-admin']))->assertSessionHasErrors('role');
        $this->put('/super-admin/users/'.$dev->id,$this->payload())->assertForbidden();
        $this->put('/super-admin/users/'.$admin->id,$this->payload())->assertForbidden();
        $this->put('/super-admin/users/'.$sales->id,$this->payload(['role'=>'developer']))->assertSessionHasErrors('role');
        $this->actingAs($sales)->get('/super-admin/users')->assertForbidden();
    }
    public function test_first_login_requires_password_change(): void
    {
        $u=$this->account('sales'); $u->forceFill(['password'=>'Temporary-password-123','must_change_password'=>true])->save();
        $this->post('/login',['email'=>$u->email,'password'=>'Temporary-password-123'])->assertRedirect('/password/change');
        $this->get('/app')->assertRedirect('/password/change'); $this->get('/password/change')->assertOk();
        $this->put('/password/change',['current_password'=>'Temporary-password-123','password'=>'Private-password-456','password_confirmation'=>'Private-password-456'])->assertRedirect('/home');
        $this->assertFalse($u->fresh()->must_change_password); $this->assertTrue(Hash::check('Private-password-456',$u->fresh()->password)); $this->get('/app')->assertOk();
    }
    public function test_sensitive_changes_invalidate_old_sessions_and_protect_developer(): void
    {
        $dev=$this->account('developer'); $u=$this->account('sales');
        $this->actingAs($dev)->put('/developer/users/'.$dev->id,$this->payload())->assertForbidden();
        $this->put('/developer/users/'.$u->id,$this->payload(['email'=>$u->email,'role'=>'manager','is_active'=>1,'password'=>null,'password_confirmation'=>null]))->assertRedirect('/developer/users');
        $this->assertSame(1,$u->fresh()->access_version); $this->assertTrue($u->fresh()->hasRole('manager'));
        $this->actingAs($u->fresh())->withSession(['access_version'=>0])->get('/app')->assertRedirect('/login');
    }
    public function test_role_password_minimums_and_common_password_rejection(): void
    {
        $dev=$this->account('developer'); $this->actingAs($dev);
        $this->post('/developer/users',$this->payload(['password'=>'seven77','password_confirmation'=>'seven77']))->assertSessionHasErrors('password');
        $this->post('/developer/users',$this->payload(['password'=>'password','password_confirmation'=>'password']))->assertSessionHasErrors('password');
        $this->post('/developer/users',$this->payload(['role'=>'super-admin','password'=>'RiverOak','password_confirmation'=>'RiverOak']))->assertSessionHasErrors('password');
        $this->post('/developer/users',$this->payload(['password'=>'RiverOak','password_confirmation'=>'RiverOak']))->assertRedirect('/developer/users');
        $u=User::where('email','new@example.com')->firstOrFail();
        $this->put('/developer/users/'.$u->id,$this->payload(['role'=>'super-admin','password'=>null,'password_confirmation'=>null]))->assertSessionHasErrors('password');
        $this->put('/developer/users/'.$u->id,$this->payload(['role'=>'super-admin','password'=>'RiverOakHill','password_confirmation'=>'RiverOakHill']))->assertRedirect('/developer/users');
        $this->assertTrue($u->fresh()->hasRole('super-admin'));
    }
    public function test_business_password_change_accepts_eight_characters_and_revokes_old_version(): void
    {
        $u=$this->account('sales'); $u->forceFill(['password'=>'Temporary-password-123','must_change_password'=>true])->save();
        $this->post('/login',['email'=>$u->email,'password'=>'Temporary-password-123'])->assertRedirect('/password/change');
        $this->put('/password/change',['current_password'=>'Temporary-password-123','password'=>'RiverOak','password_confirmation'=>'RiverOak'])->assertRedirect('/home');
        $this->get('/app')->assertOk();
        $this->assertSame(1,$u->fresh()->access_version);
        $this->withSession(['access_version'=>0])->get('/app')->assertRedirect('/login');
    }
    public function test_account_filters_combine_and_preserve_workspace_boundaries(): void
    {
        $dev=$this->account('developer');
        $admin=$this->account('super-admin');
        $sales=$this->account('sales'); $sales->update(['name'=>'Test Sales','email'=>'sales-filter@example.com']);
        $manager=$this->account('manager'); $manager->forceFill(['name'=>'Test Manager','email'=>'manager-filter@example.com','is_active'=>false])->save();
        $this->assertFalse($manager->fresh()->is_active);
        $this->actingAs($dev)->get('/developer/users?q=TEST')->assertOk()->assertSee($sales->email)->assertSee($manager->email)->assertDontSee($admin->email);
        $this->get('/developer/users?q=sales-filter')->assertOk()->assertSee($sales->email)->assertDontSee($manager->email);
        $this->get('/developer/users?role=sales')->assertOk()->assertSee($sales->email)->assertDontSee($manager->email);
        $this->get('/developer/users?status=inactive')->assertOk()->assertSee($manager->email)->assertDontSee($sales->email);
        $this->get('/developer/users?q=Test&role=manager&status=inactive')->assertOk()->assertSee($manager->email)->assertDontSee($sales->email);
        $this->get('/developer/users?q=Test&role=sales&status=inactive')->assertOk()->assertSee('No matching accounts.');
        $this->actingAs($admin)->get('/super-admin/users?role=developer')->assertOk()->assertSee('No matching accounts.')->assertDontSee($dev->email);
        $this->get('/super-admin/users?q=Test')->assertOk()->assertSee($sales->email)->assertSee($manager->email)->assertDontSee($dev->email);
    }
}
