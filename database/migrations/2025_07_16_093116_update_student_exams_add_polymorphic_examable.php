<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('student_exams', function (Blueprint $table) {
            
            $table->dropForeign(['unit_test_id']);
            $table->dropColumn('unit_test_id');

            
            $table->unsignedBigInteger('examable_id');
            $table->string('examable_type');
        });
    }

    public function down(): void
    {
        Schema::table('student_exams', function (Blueprint $table) {
          
            $table->dropColumn(['examable_id', 'examable_type']);

            
            $table->foreignId('unit_test_id')->constrained('unit_tests')->cascadeOnDelete();
        });
    }
};
