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
        Schema::create('student_wrong_mcq_with_multiple_answers', function (Blueprint $table) {
            $table->id();
            
         
            $table->foreignId('student_exam_id')
                ->constrained('student_exams')
                ->cascadeOnDelete();
            
           
            $table->foreignId('question_id')
                ->constrained('questions')
                ->cascadeOnDelete();

         
            $table->json('chosen_answer_ids');
            $table->timestamp('answered_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_wrong_mcq_with_multiple_answers');
    }
};
