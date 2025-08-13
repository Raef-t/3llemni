<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_points_balance', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('points_type_id')->constrained('points_types')->cascadeOnDelete();
            $table->decimal('points_balance', 10, 2)->default(0);
            $table->timestamps();

            $table->unique(['user_id', 'points_type_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_points_balance');
    }
};
