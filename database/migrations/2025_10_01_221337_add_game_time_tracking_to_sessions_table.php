<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('game_sessions', function (Blueprint $table) {
            $table->integer('setup_time_minutes')->default(0)->after('duration_minutes');
            $table->integer('pure_game_time_minutes')->default(0)->after('setup_time_minutes');
            $table->timestamp('game_started_at')->nullable()->after('pure_game_time_minutes');
            $table->timestamp('game_ended_at')->nullable()->after('game_started_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('game_sessions', function (Blueprint $table) {
            $table->dropColumn(['setup_time_minutes', 'pure_game_time_minutes', 'game_started_at', 'game_ended_at']);
        });
    }
};
