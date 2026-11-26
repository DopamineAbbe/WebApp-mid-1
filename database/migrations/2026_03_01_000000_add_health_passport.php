<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('babies', function (Blueprint $t) {
            $t->string('share_token', 64)->nullable()->unique();
            $t->timestamp('share_expires_at')->nullable();
        });
        Schema::table('appointments', function (Blueprint $t) {
            $t->string('verified_by', 100)->nullable();
            $t->timestamp('verified_at')->nullable();
        });
    }
    public function down(): void
    {
        Schema::table('babies', fn (Blueprint $t) => $t->dropColumn(['share_token', 'share_expires_at']));
        Schema::table('appointments', fn (Blueprint $t) => $t->dropColumn(['verified_by', 'verified_at']));
    }
};
