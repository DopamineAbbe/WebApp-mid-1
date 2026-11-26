<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('babies', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('name');
            $t->date('birth_date');
            $t->string('gender', 10);
            $t->decimal('birth_weight_kg', 4, 2)->nullable();
            $t->timestamps();
        });
        Schema::create('vaccine_templates', function (Blueprint $t) {
            $t->id();
            $t->string('name')->unique();
            $t->string('type', 10)->default('vaccine'); // vaccine | checkup
            $t->unsignedInteger('age_days');
            $t->text('description')->nullable();
            $t->timestamps();
        });
        Schema::create('appointments', function (Blueprint $t) {
            $t->id();
            $t->foreignId('baby_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->string('type', 10);
            $t->text('notes')->nullable();
            $t->date('due_date');
            $t->timestamp('done_at')->nullable();
            $t->timestamp('reminded_at')->nullable();
            $t->timestamps();
        });
        Schema::create('checklist_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('baby_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->text('details')->nullable();
            $t->unsignedSmallInteger('sort')->default(0);
            $t->boolean('is_done')->default(false);
            $t->timestamps();
        });
        Schema::create('clinics', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('city');
            $t->string('address')->nullable();
            $t->string('phone')->nullable();
            $t->string('hours')->nullable();
            $t->decimal('lat', 9, 6);
            $t->decimal('lng', 9, 6);
            $t->timestamps();
        });
        Schema::create('health_records', function (Blueprint $t) {
            $t->id();
            $t->foreignId('baby_id')->constrained()->cascadeOnDelete();
            $t->date('recorded_on');
            $t->decimal('weight_kg', 5, 2)->nullable();
            $t->decimal('height_cm', 5, 1)->nullable();
            $t->text('note')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        foreach (['health_records', 'clinics', 'checklist_items', 'appointments', 'vaccine_templates', 'babies'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
