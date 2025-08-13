<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('country_code', 10)->nullable()->after('phone');
            $table->string('platform_type')->nullable()->after('referred_by'); // android | ios | web
            $table->string('fcm_id')->nullable()->after('platform_type');
            $table->boolean('registration')->default(true)->after('fcm_id');
            $table->string('type')->default('email')->after('registration'); // email | phone | social
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'country_code',
                'platform_type',
                'fcm_id',
                'registration',
                'type',
            ]);
        });
    }
};
