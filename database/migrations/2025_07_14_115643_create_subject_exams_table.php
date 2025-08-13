<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSubjectExamsTable extends Migration
{
    public function up()
    {
         Schema::create('subject_exams', function (Blueprint $table) {
        $table->id();
        $table->foreignId('study_path_id')->constrained('study_paths')->cascadeOnDelete();
        $table->foreignId('subject_id')->constrained('subjects')->cascadeOnDelete();
        $table->string('name');
        $table->text('description')->nullable();
        $table->integer('duration')->nullable(); 
        $table->integer('question_count')->nullable();
        $table->integer('pass_score')->nullable();
        $table->boolean('randomize_questions')->default(false);
        $table->timestamp('start_at')->nullable();
        $table->timestamp('end_at')->nullable();
        $table->integer('max_attempts')->nullable();
        $table->boolean('is_active')->default(true);
        $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('subject_exams');
    }
}

