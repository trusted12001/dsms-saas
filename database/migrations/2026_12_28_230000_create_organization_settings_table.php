<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('organization_settings', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();
            $table->string('registered_name', 150)->default('DSMS');
            $table->string('display_name', 80)->default('DSMS');
            $table->string('email')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('website')->nullable();
            $table->text('address')->nullable();
            $table->string('theme', 30)->nullable();
            $table->string('logo_path')->nullable();
            $table->timestamps();
        });
        DB::table('organization_settings')->insert(['id' => 1]);
    }

    public function down(): void
    {
        Schema::dropIfExists('organization_settings');
    }
};
