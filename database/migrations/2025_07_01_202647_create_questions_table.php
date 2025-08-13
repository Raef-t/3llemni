<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('unit_lessons_id')->nullable()->constrained('unit_lessons')->cascadeOnDelete();
            $table->enum('type', ['mcq', 'true_false', 'match', 'fill_blank', 'essay', 'image_match', 'drag_drop']);
            $table->text('question_text');
            $table->enum('media_type', ['none', 'image', 'video', 'audio', 'html'])->default('none');
            $table->string('media_url')->nullable();
            $table->enum('source_type', ['information_bank', 'lesson', 'exam', 'course']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('questions');
    }
};
