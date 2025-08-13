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
       Schema::table('points_rules', function (Blueprint $table) {
        $table->foreignId('points_type_id')
              ->after('active') 
              ->nullable() 
              ->constrained('points_types')
              ->cascadeOnDelete();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('points_rules', function (Blueprint $table) {
        $table->dropForeign(['points_type_id']);
        $table->dropColumn('points_type_id');
    });
    }
};
