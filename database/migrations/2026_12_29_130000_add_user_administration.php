<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('must_change_password')->default(false);
            $table->unsignedBigInteger('access_version')->default(0);
        });
        Schema::create('audit_events', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('actor_id');
            $table->string('actor_role');
            $table->string('action');
            $table->unsignedBigInteger('subject_id');
            $table->json('details');
            $table->timestamp('created_at');
            $table->index(['subject_id', 'created_at']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('audit_events');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['must_change_password', 'access_version']));
    }
};
