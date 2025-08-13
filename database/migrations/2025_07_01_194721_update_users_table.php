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
        Schema::table('users', function (Blueprint $table) {

            $table->string('surname')->after('name');
            $table->string('phone', 50)->after('email');
            $table->integer('age')->after('password');
            $table->string('avatar')->after('age');
            $table->string('identity_file')->after('avatar');
            $table->enum('role', ['student', 'admin', 'data_entry'])->default('student')->after('password');
            $table->timestamp('verified_at')->nullable()->after('role');
            $table->timestamp('last_login_at')->nullable()->after('verified_at');
            $table->foreignId('referred_by')->nullable()->constrained('users')->nullOnDelete()->after('last_login_at');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'surname',
                'phone',
                'age',
                'avatar',
                'identity_file',
                'role',
                'verified_at',
                'last_login_at',
                'referred_by',
            ]);
            $table->dropSoftDeletes();
        });
    }
};
