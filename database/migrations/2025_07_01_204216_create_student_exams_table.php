<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_exams', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('unit_test_id')->constrained('unit_tests')->cascadeOnDelete();
            $table->timestamp('started_at');
            $table->timestamp('completed_at')->nullable();
            $table->integer('duration_seconds');
            $table->decimal('score', 5, 2);
            $table->boolean('passed');
            $table->enum('status', ['in_progress', 'completed', 'cancelled']);
            $table->softDeletes();
            $table->timestamps();
            
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_exams');
    }
};
