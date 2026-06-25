<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('player_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_session_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('question_id')->constrained()->onDelete('cascade');
            $table->foreignId('answer_id')->nullable()->constrained()->onDelete('set null');
            $table->boolean('is_correct')->default(false);
            $table->integer('time_taken_ms')->default(0);
            $table->integer('score_earned')->default(0);
            $table->boolean('is_fastest')->default(false);
            $table->timestamp('answered_at');
            $table->timestamps();

            $table->unique(['game_session_id', 'user_id', 'question_id']);
            $table->index(['game_session_id', 'question_id']);
            $table->index(['user_id', 'game_session_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('player_answers');
    }
};
