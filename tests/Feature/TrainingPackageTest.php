<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AuthorizationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TrainingPackageTest extends TestCase
{
    use RefreshDatabase;
    protected function setUp(): void { parent::setUp(); $this->seed(AuthorizationSeeder::class); $this->withoutVite(); }
    private function account(string $role): User { $u=User::factory()->create(['is_active'=>true]); $u->assignRole($role); return $u; }
    private function data(array $overrides=[]): array { return array_replace(['name'=>'Comprehensive','code'=>'pkg1','type'=>'standard','requires_training_log'=>1,'duration'=>3,'duration_unit'=>'weeks','transmission'=>'both','price'=>'75000.00','max_discount_percentage'=>'10','minimum_deposit'=>'10000','allows_instalments'=>1,'is_active'=>1],$overrides); }
    public function test_owner_creates_edits_and_audits_package(): void
    {
        $owner=$this->account('business-owner');
        $this->actingAs($owner)->get('/app/packages/create')->assertOk()->assertSee('Training log required');
        $this->post('/app/packages',$this->data())->assertRedirect('/app/packages');
        $id=DB::table('training_packages')->where('code','PKG1')->value('id');
        $this->get('/app/packages/'.$id.'/edit')->assertOk();
        $this->put('/app/packages/'.$id,$this->data(['price'=>'80000','is_active'=>0]))->assertRedirect('/app/packages');
        $this->assertDatabaseHas('training_packages',['id'=>$id,'price'=>80000,'is_active'=>0]);
        $this->assertDatabaseHas('audit_events',['action'=>'package.updated','actor_id'=>$owner->id]);
        $this->get('/app/audit?action=package.updated')->assertOk()->assertSee('Package Updated');
    }
    public function test_non_training_service_and_invalid_values(): void
    {
        $this->actingAs($this->account('business-owner'));
        $service=$this->data(['name'=>'Registration','type'=>'service','requires_training_log'=>0,'duration'=>null,'duration_unit'=>null,'price'=>3000,'minimum_deposit'=>0]);
        $this->post('/app/packages',$service)->assertRedirect('/app/packages');
        $this->assertDatabaseHas('training_packages',['name'=>'Registration','duration'=>null,'transmission'=>null,'requires_training_log'=>0]);
        $this->post('/app/packages',$this->data(['code'=>'PKG2','max_discount_percentage'=>101]))->assertSessionHasErrors('max_discount_percentage');
        $this->post('/app/packages',$this->data(['code'=>'PKG2','minimum_deposit'=>80000]))->assertSessionHasErrors('minimum_deposit');
        $this->post('/app/packages',$this->data(['code'=>'PKG2','type'=>'service']))->assertSessionHasErrors('requires_training_log');
        $this->post('/app/packages',$this->data(['code'=>'PKG2','duration'=>null]))->assertSessionHasErrors('duration');
        $this->post('/app/packages',$this->data())->assertSessionHasErrors('code');
    }
    public function test_read_only_roles_and_local_developer_switch(): void
    {
        $this->actingAs($this->account('business-owner'))->post('/app/packages',$this->data())->assertRedirect();
        $id=DB::table('training_packages')->value('id');
        foreach (['manager','sales','accounts','developer'] as $role) {
            $this->actingAs($this->account($role))->get('/app/packages')->assertOk()->assertSee('Comprehensive')->assertDontSee('Add package');
            $this->get('/app/packages/create')->assertForbidden();
            $this->post('/app/packages',$this->data())->assertForbidden();
            $this->put('/app/packages/'.$id,$this->data())->assertForbidden();
        }
        $this->post('/developer/testing-role',['role'=>'business-owner'])->assertRedirect('/app');
        $this->get('/app/packages/create')->assertOk();
    }
    public function test_filters_and_inactive_visibility(): void
    {
        $this->actingAs($this->account('business-owner'))->post('/app/packages',$this->data())->assertRedirect();
        $this->post('/app/packages',$this->data(['code'=>'PKG2','name'=>'Hidden package','is_active'=>0]))->assertRedirect();
        $this->get('/app/packages?q=pkg1&status=active&transmission=both')->assertOk()->assertViewHas('packages',fn($rows)=>$rows->total()===1);
        $this->actingAs($this->account('sales'))->get('/app/packages')->assertOk()->assertDontSee('Hidden package');
    }
}
