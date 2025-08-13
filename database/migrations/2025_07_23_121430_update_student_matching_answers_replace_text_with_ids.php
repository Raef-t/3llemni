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
        Schema::table('student_matching_answers', function (Blueprint $table) {
            // حذف الحقول النصية القديمة
            $table->dropColumn(['left_text', 'matched_right_text']);

            // إضافة الحقول الجديدة من نوع foreign key
            $table->unsignedBigInteger('left_pair_id')->after('question_id');
            $table->unsignedBigInteger('matched_right_pair_id')->after('left_pair_id');

           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
          Schema::table('student_matching_answers', function (Blueprint $table) {
            // حذف الحقول الجديدة
            $table->dropForeign(['left_pair_id']);
            $table->dropForeign(['matched_right_pair_id']);
            $table->dropColumn(['left_pair_id', 'matched_right_pair_id']);

            // إعادة الحقول النصية
            $table->string('left_text')->after('question_id');
            $table->string('matched_right_text')->after('left_text');
        });
    }
};
