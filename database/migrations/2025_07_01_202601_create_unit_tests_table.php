<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_id')->constrained('units')->cascadeOnDelete();
            $table->string('title');
            $table->integer('passing_score');
            $table->integer('duration_minutes');
            $table->integer('question_count');
            $table->boolean('randomize_questions');
            $table->boolean('randomize_answers');
            $table->boolean('show_score_immediately');
            $table->boolean('allow_review');
            $table->integer('max_attempts')->nullable();
            $table->timestamp('available_from')->nullable();
            $table->timestamp('available_to')->nullable();
            $table->boolean('published');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_tests');
    }
};
