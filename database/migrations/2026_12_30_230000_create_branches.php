<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('branches', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('code', 32)->unique();
            $t->text('address')->nullable(); $t->string('phone', 40)->nullable(); $t->string('email')->nullable();
            $t->boolean('is_primary')->default(false); $t->boolean('is_active')->default(true); $t->timestamps();
        });
        Schema::create('branch_user', function (Blueprint $t) {
            $t->foreignId('branch_id')->constrained()->restrictOnDelete();
            $t->foreignId('user_id')->constrained()->restrictOnDelete();
            $t->primary(['branch_id','user_id']);
        });
        DB::table('branches')->insert(['name'=>'Head Office','code'=>'HQ','is_primary'=>true,'is_active'=>true,'created_at'=>now(),'updated_at'=>now()]);
    }
    public function down(): void { Schema::dropIfExists('branch_user'); Schema::dropIfExists('branches'); }
};
