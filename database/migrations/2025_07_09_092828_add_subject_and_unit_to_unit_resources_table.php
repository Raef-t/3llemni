<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('unit_resources', function (Blueprint $table) {
            // إضافة subject_id
            $table->foreignId('subject_id')
                ->after('id') 
                ->constrained('subjects')
                ->cascadeOnDelete();

            // إضافة unit_id
            $table->foreignId('unit_id')
                ->after('subject_id')
                ->constrained('units')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('unit_resources', function (Blueprint $table) {
            $table->dropForeign(['subject_id']);
            $table->dropColumn('subject_id');

            $table->dropForeign(['unit_id']);
            $table->dropColumn('unit_id');
        });
    }
};
