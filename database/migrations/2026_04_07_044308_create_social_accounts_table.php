<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('provider_name');
            $table->string('provider_id');
            $table->string('provider_email')->nullable();
            $table->text('provider_avatar')->nullable();
            $table->timestamps();

            $table->unique(['provider_name', 'provider_id']);
            $table->unique(['user_id', 'provider_name']);
            $table->index('provider_email');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_accounts');
    }
};
