<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('training_packages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 32)->unique();
            $table->text('description')->nullable();
            $table->string('type', 16);
            $table->boolean('requires_training_log');
            $table->unsignedInteger('duration')->nullable();
            $table->string('duration_unit', 16)->nullable();
            $table->string('transmission', 16)->nullable();
            $table->unsignedInteger('lesson_count')->nullable();
            $table->string('currency', 3);
            $table->decimal('price', 12, 2);
            $table->decimal('max_discount_percentage', 5, 2)->default(0);
            $table->decimal('minimum_deposit', 12, 2)->default(0);
            $table->boolean('allows_instalments');
            $table->boolean('is_active')->default(true)->index();
            $table->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('training_packages'); }
};
