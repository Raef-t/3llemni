<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropScoreFromStudentEssayAnswersTable extends Migration
{
    public function up()
    {
        Schema::table('student_essay_answers', function (Blueprint $table) {
            $table->dropColumn('score');
        });
    }

    public function down()
    {
        Schema::table('student_essay_answers', function (Blueprint $table) {
            $table->integer('score')->default(0); 
        });
    }
}
