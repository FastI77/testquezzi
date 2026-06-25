<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('game_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_session_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->integer('total_score')->default(0);
            $table->integer('correct_answers')->default(0);
            $table->integer('wrong_answers')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['game_session_id', 'user_id']);
            $table->index(['game_session_id', 'total_score']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('game_participants');
    }
};
