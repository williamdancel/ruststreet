<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('player_stats', function (Blueprint $table) {
            $table->unsignedTinyInteger('skill_base_automation')->nullable()->after('skill_base_build');
            $table->unsignedTinyInteger('skill_minicopter_pilot')->nullable()->after('skill_base_automation');
            $table->unsignedTinyInteger('skill_scrap_heli_pilot')->nullable()->after('skill_minicopter_pilot');
            $table->unsignedTinyInteger('skill_attack_heli_pilot')->nullable()->after('skill_scrap_heli_pilot');
            $table->unsignedTinyInteger('skill_fertilizer_farmer')->nullable()->after('skill_attack_heli_pilot');
            $table->unsignedTinyInteger('skill_car_enthusiast')->nullable()->after('skill_fertilizer_farmer');
            $table->unsignedTinyInteger('skill_boat_builder')->nullable()->after('skill_car_enthusiast');
            $table->unsignedTinyInteger('skill_scrap_gambler')->nullable()->after('skill_boat_builder');
        });
    }

    public function down(): void
    {
        Schema::table('player_stats', function (Blueprint $table) {
            $table->dropColumn([
                'skill_base_automation', 'skill_minicopter_pilot', 'skill_scrap_heli_pilot',
                'skill_attack_heli_pilot', 'skill_fertilizer_farmer', 'skill_car_enthusiast',
                'skill_boat_builder', 'skill_scrap_gambler',
            ]);
        });
    }
};