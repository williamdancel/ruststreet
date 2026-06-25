<?php
use App\Enums\RegionEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('clans', function (Blueprint $table) {
            $table->enum('region', array_column(RegionEnum::cases(), 'value'))->nullable()->after('discord');
            $table->json('platforms')->nullable()->after('region');
        });
    }

    public function down(): void
    {
        Schema::table('clans', function (Blueprint $table) {
            $table->dropColumn(['region', 'platforms']);
        });
    }
};