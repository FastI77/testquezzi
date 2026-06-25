<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('rules')->nullable();
            $table->integer('rounds')->default(1);
            $table->enum('status', ['draft', 'active', 'live', 'finished'])->default('draft');
            $table->string('cover_image')->nullable();
            $table->string('join_code', 8)->unique()->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('join_code');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
