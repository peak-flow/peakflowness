<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('ai_completions', function (Blueprint $table) {
            $table->id();
            $table->string('provider');              // local-llm, claude, etc
            $table->string('model');                 // qwen/qwen3-vl-30b, claude-sonnet, etc
            $table->string('purpose')->nullable();   // task-breakdown, priority-coach, etc
            $table->text('system_prompt');
            $table->text('user_message');
            $table->text('response');
            $table->integer('prompt_tokens')->nullable();
            $table->integer('completion_tokens')->nullable();
            $table->integer('duration_ms');          // time taken
            $table->boolean('success')->default(true);
            $table->text('error')->nullable();       // if failed
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_completions');
    }
};
