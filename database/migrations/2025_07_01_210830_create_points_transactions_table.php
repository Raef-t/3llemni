<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('points_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('points_rule_id')->constrained('points_rules')->cascadeOnDelete();
            $table->integer('points');
            $table->foreignId('points_type_id')->constrained('points_types')->cascadeOnDelete();
            $table->text('description')->nullable();
            $table->timestamps(); // لإضافة created_at و updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('points_transactions');
    }
};
