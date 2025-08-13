php artisan migrate
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
   

        // إنشاء الجدول من جديد مع تعديل الحقل correct_answer ليكون nullable
        Schema::create('fill_blank_segments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->integer('part_index');
            $table->string('text');
            $table->boolean('is_blank');
            $table->string('correct_answer')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fill_blank_segments');
    }
};
