<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AuthorizationSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class OrganizationTest extends TestCase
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
        $user = User::factory()->create(['is_active'=>true]);
        $user->assignRole($role);
        return $user;
    }

    private function profile(): array
    {
        return ['registered_name'=>'Example Driving School', 'display_name'=>'Example School', 'theme'=>'neon-aurora'];
    }

    public function test_settings_are_developer_only(): void
    {
        $this->get('/developer/organization')->assertRedirect('/login');
        foreach (['super-admin','business-owner','manager','sales','accounts'] as $role) {
            $this->actingAs($this->account($role))->get('/developer/organization')->assertForbidden();
            $this->put('/developer/organization', $this->profile())->assertForbidden();
        }
    }

    public function test_profile_and_theme_persist_across_workspaces(): void
    {
        $this->actingAs($this->account('developer'))->get('/developer/organization')->assertOk();
        $this->put('/developer/organization', $this->profile())->assertRedirect('/developer/organization');
        $this->assertDatabaseHas('organization_settings', $this->profile()+['id'=>1]);
        foreach (['/developer','/super-admin','/app'] as $url) {
            $this->get($url)->assertOk()->assertSee('Example School')->assertSee('data-theme="neon-aurora"', false);
        }
        $this->post('/logout');
        $this->get('/login')->assertOk()->assertSee('Example School')->assertSee('data-theme="neon-aurora"', false);
    }

    public function test_invalid_theme_and_logo_are_rejected(): void
    {
        $this->actingAs($this->account('developer'))->put('/developer/organization', array_replace($this->profile(), ['theme'=>'arbitrary', 'logo'=>UploadedFile::fake()->create('bad.svg', 1, 'image/svg+xml')]))->assertSessionHasErrors(['theme','logo']);
        $this->assertDatabaseHas('organization_settings', ['id'=>1,'display_name'=>'DSMS']);
    }

    public function test_logo_upload_replacement_and_removal(): void
    {
        Storage::fake('local');
        $this->actingAs($this->account('developer'));
        // A real tiny PNG fixture avoids requiring GD in the local PHP runtime.
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jR1sAAAAASUVORK5CYII=');
        $upload = fn () => UploadedFile::fake()->createWithContent('logo.png', $png);
        $this->put('/developer/organization', $this->profile()+['logo'=>$upload()])->assertRedirect('/developer/organization');
        $old = DB::table('organization_settings')->value('logo_path');
        $this->assertNotNull($old);
        Storage::disk('local')->assertExists($old);
        $this->get('/organization/logo')->assertOk()->assertHeader('X-Content-Type-Options','nosniff');
        $this->put('/developer/organization', $this->profile()+['logo'=>$upload()])->assertRedirect('/developer/organization');
        $new = DB::table('organization_settings')->value('logo_path');
        Storage::disk('local')->assertMissing($old);
        Storage::disk('local')->assertExists($new);
        $this->put('/developer/organization', $this->profile()+['remove_logo'=>1])->assertRedirect('/developer/organization');
        Storage::disk('local')->assertMissing($new);
        $this->get('/organization/logo')->assertNotFound();
    }
}
