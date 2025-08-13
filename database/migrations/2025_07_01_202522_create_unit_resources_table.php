<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('unit_resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained('unit_lessons')->cascadeOnDelete();
            $table->enum('type', ['video', 'audio', 'pdf', 'note', 'ppt']);
            $table->string('title');
            $table->string('file_url');
            $table->timestamps();  
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('unit_resources');
    }
};
