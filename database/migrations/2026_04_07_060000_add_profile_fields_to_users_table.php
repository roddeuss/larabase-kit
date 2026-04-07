<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 30)->nullable()->after('email');
            $table->text('bio')->nullable()->after('phone');
            $table->string('timezone', 64)->default('Asia/Jakarta')->after('bio');
            $table->string('locale', 10)->default('en')->after('timezone');
            $table->string('profile_photo_path')->nullable()->after('locale');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone',
                'bio',
                'timezone',
                'locale',
                'profile_photo_path',
            ]);
        });
    }
};
