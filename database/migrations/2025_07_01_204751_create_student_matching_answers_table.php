<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_matching_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_exam_id')->constrained('student_exams')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->string('left_text');
            $table->string('matched_right_text');
            $table->boolean('is_correct');
            $table->timestamp('answered_at');   
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_matching_answers');
    }
};
