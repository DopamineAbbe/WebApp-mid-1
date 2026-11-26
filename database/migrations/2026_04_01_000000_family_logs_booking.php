<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('babies', fn (Blueprint $t) => $t->string('invite_code', 10)->nullable()->unique());
        Schema::table('appointments', function (Blueprint $t) {
            $t->date('booked_for')->nullable();
            $t->string('parent_note', 500)->nullable();
        });
        Schema::create('baby_user', function (Blueprint $t) {
            $t->id();
            $t->foreignId('baby_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->unique(['baby_id', 'user_id']);
            $t->timestamps();
        });
        Schema::create('activities', function (Blueprint $t) {
            $t->id();
            $t->foreignId('baby_id')->constrained()->cascadeOnDelete();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('kind', 20);
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('activities');
        Schema::dropIfExists('baby_user');
        Schema::table('appointments', fn (Blueprint $t) => $t->dropColumn(['booked_for', 'parent_note']));
        Schema::table('babies', fn (Blueprint $t) => $t->dropColumn('invite_code'));
    }
};
