<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTotalScoreToSubjectExamsTable extends Migration
{
    public function up()
    {
        Schema::table('subject_exams', function (Blueprint $table) {
            $table->integer('total_score')->nullable()->after('pass_score');
        });
    }

    public function down()
    {
        Schema::table('subject_exams', function (Blueprint $table) {
            $table->dropColumn('total_score');
        });
    }
}
