<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            $table->string('discord')->nullable()->after('roles');
            $table->string('youtube')->nullable()->after('discord');
            $table->string('steam')->nullable()->after('youtube');
        });
    }

    public function down(): void
    {
        Schema::table('user_profiles', function (Blueprint $table) {
            $table->dropColumn(['discord', 'youtube', 'steam']);
        });
    }
};