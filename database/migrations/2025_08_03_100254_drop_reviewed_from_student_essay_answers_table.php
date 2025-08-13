<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropReviewedFromStudentEssayAnswersTable extends Migration
{
    public function up()
    {
        Schema::table('student_essay_answers', function (Blueprint $table) {
            $table->dropColumn('reviewed');
        });
    }

    public function down()
    {
        Schema::table('student_essay_answers', function (Blueprint $table) {
            $table->boolean('reviewed')->default(false); 
        });
    }
}
