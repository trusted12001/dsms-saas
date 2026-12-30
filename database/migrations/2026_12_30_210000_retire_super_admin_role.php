<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Spatie\Permission\PermissionRegistrar;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('retired_super_admin_accounts', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->primary();
            $table->boolean('was_active');
            $table->timestamp('retired_at');
        });
        DB::transaction(function () {
            $role = DB::table('roles')->where('name', 'super-admin')->where('guard_name', 'web')->first();
            if ($role) {
                $ids = DB::table('model_has_roles')->where('role_id', $role->id)->where('model_type', \App\Models\User::class)->pluck('model_id');
                foreach (DB::table('users')->whereIn('id', $ids)->lockForUpdate()->get() as $user) {
                    DB::table('retired_super_admin_accounts')->insert(['user_id'=>$user->id,'was_active'=>$user->is_active,'retired_at'=>now()]);
                    DB::table('users')->where('id',$user->id)->update(['is_active'=>false,'access_version'=>$user->access_version+1,'remember_token'=>null]);
                    DB::table('model_has_roles')->where('model_type', \App\Models\User::class)->where('model_id',$user->id)->delete();
                    DB::table('model_has_permissions')->where('model_type', \App\Models\User::class)->where('model_id',$user->id)->delete();
                    if (config('session.driver') === 'database') DB::connection(config('session.connection'))->table(config('session.table'))->where('user_id',$user->id)->delete();
                }
                DB::table('roles')->where('id',$role->id)->delete();
            }
            DB::table('permissions')->where('guard_name','web')->whereIn('name',['workspace.super-admin.access','users.super-admin.provision'])->delete();
        });
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }

    public function down(): void
    {
        // Never automatically restore retired privileges. Restore a verified backup if needed.
        throw new \RuntimeException('Role retirement is irreversible; restore the pre-upgrade backup.');
    }
};
