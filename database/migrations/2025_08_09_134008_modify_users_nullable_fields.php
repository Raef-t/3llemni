<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyUsersNullableFields extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {

            $table->string('email')->nullable()->change();
            $table->string('phone')->nullable()->change();
            $table->string('country_code')->nullable()->change();
            $table->string('surname')->nullable()->change();

            $table->string('platform_type')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {

            $table->string('email')->nullable(false)->change();
            $table->string('phone')->nullable(false)->change();
            $table->string('country_code')->nullable(false)->change();
            $table->string('surname')->nullable(false)->change();

            $table->string('platform_type')->nullable(false)->change();
        });
    }
}
