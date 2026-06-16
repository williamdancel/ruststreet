<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar')->nullable()->after('email');
            $table->string('background_image')->nullable()->after('avatar');
            $table->string('background_music')->nullable()->after('background_image');
            $table->text('bio')->nullable()->after('background_music');
            $table->string('status')->default('active')->after('bio');
            $table->boolean('is_admin')->default(false)->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['avatar','background_image','background_music','bio','status','is_admin']);
        });
    }
};