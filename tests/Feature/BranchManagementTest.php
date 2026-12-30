<?php
namespace Tests\Feature;

use App\Models\User;
use App\Support\Branches;
use Database\Seeders\AuthorizationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class BranchManagementTest extends TestCase
{
    use RefreshDatabase;
    protected function setUp(): void { parent::setUp(); $this->seed(AuthorizationSeeder::class); $this->withoutVite(); }
    private function account(string $role): User { $u=User::factory()->create(['is_active'=>true]); $u->assignRole($role); return $u; }
    public function test_owner_creates_branch_and_assigns_staff(): void
    {
        $staff=$this->account('sales'); $owner=$this->account('business-owner');
        $this->actingAs($owner)->get('/app/branches')->assertOk()->assertSee('Head Office');
        $this->get('/app/branches/create')->assertOk()->assertSee('Assigned staff');
        $this->post('/app/branches',['name'=>'North','code'=>'north','is_active'=>1,'is_primary'=>0,'staff'=>[$staff->id]])->assertRedirect('/app/branches');
        $id=DB::table('branches')->where('code','NORTH')->value('id');
        $this->assertDatabaseHas('branch_user',['branch_id'=>$id,'user_id'=>$staff->id]);
        $this->assertDatabaseHas('audit_events',['action'=>'branch.created','actor_id'=>$owner->id]);
        $this->actingAs($staff)->get('/app/branches')->assertForbidden();
        $this->post('/app/working-branch',['branch_id'=>$id])->assertRedirect('/app')->assertSessionHas(Branches::KEY,$id);
        $this->post('/app/working-branch',['branch_id'=>DB::table('branches')->where('code','HQ')->value('id')])->assertForbidden();
    }
    public function test_primary_and_last_active_branch_are_protected(): void
    {
        $id=DB::table('branches')->where('code','HQ')->value('id');
        $this->actingAs($this->account('business-owner'))->put('/app/branches/'.$id,['name'=>'Head Office','code'=>'HQ','is_active'=>0,'is_primary'=>1])->assertSessionHasErrors('is_primary');
        $this->assertDatabaseHas('branches',['id'=>$id,'is_active'=>1,'is_primary'=>1]);
    }
    public function test_developer_must_switch_to_owner_to_manage_branches(): void
    {
        $this->actingAs($this->account('developer'))->get('/app/branches')->assertForbidden();
        $this->post('/developer/testing-role',['role'=>'business-owner'])->assertRedirect('/app');
        $this->get('/app/branches')->assertOk();
    }
    public function test_staff_scope_is_rechecked_after_assignment_and_status_changes(): void
    {
        $staff = $this->account('sales');
        $hq = (int) DB::table('branches')->where('code', 'HQ')->value('id');
        $north = DB::table('branches')->insertGetId(['name'=>'North','code'=>'NORTH','is_active'=>true]);
        $this->actingAs($staff)->post('/app/working-branch', ['branch_id'=>$hq])->assertForbidden();
        DB::table('branch_user')->insert([['branch_id'=>$hq,'user_id'=>$staff->id], ['branch_id'=>$north,'user_id'=>$staff->id]]);
        $this->post('/app/working-branch', ['branch_id'=>$north])->assertRedirect('/app');
        DB::table('branch_user')->where('branch_id',$north)->where('user_id',$staff->id)->delete();
        $this->get('/app')->assertOk();
        $this->assertSame($hq, Branches::current($staff));
        $this->post('/app/working-branch', ['branch_id'=>$north])->assertForbidden();
        DB::table('branch_user')->insert(['branch_id'=>$north,'user_id'=>$staff->id]);
        DB::table('branches')->where('id',$north)->update(['is_active'=>false]);
        $this->post('/app/working-branch', ['branch_id'=>$north])->assertForbidden();
        DB::table('branch_user')->where('user_id',$staff->id)->delete();
        $this->assertNull(Branches::current($staff));
    }

    public function test_branch_filters_and_local_audit_events(): void
    {
        $owner = $this->account('business-owner');
        $this->actingAs($owner)->post('/app/branches', ['name'=>'North','code'=>'NORTH','is_active'=>1,'is_primary'=>0])->assertRedirect('/app/branches');
        $id = DB::table('branches')->where('code','NORTH')->value('id');
        $this->get('/app/branches?q=north&status=active')->assertOk()->assertViewHas('branches', fn ($rows) => $rows->total() === 1);
        $this->put('/app/branches/'.$id, ['name'=>'North','code'=>'NORTH','is_active'=>0,'is_primary'=>0])->assertRedirect('/app/branches');
        $this->get('/app/branches?q=north&status=active')->assertOk()->assertViewHas('branches', fn ($rows) => $rows->total() === 0);
        $this->get('/app/audit?action=branch.created')->assertOk()->assertSee('Branch Created')->assertViewHas('events', fn ($rows) => $rows->total() === 1);
        $this->get('/app/audit?action=branch.updated')->assertOk()->assertSee('Branch Updated');
    }
}
