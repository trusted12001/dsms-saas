<?php

namespace Database\Seeders;

use App\Auth\PermissionCatalogue;
use App\Auth\Role as DsRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class AuthorizationSeeder extends Seeder
{
    public function run(): void
    {
        $registrar = app(PermissionRegistrar::class);
        $registrar->forgetCachedPermissions();

        DB::transaction(function () {
            foreach (PermissionCatalogue::all() as $name) {
                Permission::findOrCreate($name, 'web');
            }

            foreach (DsRole::cases() as $role) {
                Role::findOrCreate($role->value, 'web')
                    ->syncPermissions(PermissionCatalogue::forRole($role));
            }
        });

        $registrar->forgetCachedPermissions();
    }
}
