<?php
use App\Enums\HoursPlayedEnum;
use App\Enums\GroupPreferenceEnum;
use App\Enums\FavoriteWeaponEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('player_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('hours_played', array_column(HoursPlayedEnum::cases(), 'value'))->nullable();
            $table->enum('group_preference', array_column(GroupPreferenceEnum::cases(), 'value'))->nullable();
            $table->enum('favorite_weapon', array_column(FavoriteWeaponEnum::cases(), 'value'))->nullable();
            $table->unsignedTinyInteger('skill_raider')->nullable();
            $table->unsignedTinyInteger('skill_pvp')->nullable();
            $table->unsignedTinyInteger('skill_node_farmer')->nullable();
            $table->unsignedTinyInteger('skill_tea_farmer')->nullable();
            $table->unsignedTinyInteger('skill_fish_farmer')->nullable();
            $table->unsignedTinyInteger('skill_monument_knowledge')->nullable();
            $table->unsignedTinyInteger('skill_components_farmer')->nullable();
            $table->unsignedTinyInteger('skill_electrician')->nullable();
            $table->unsignedTinyInteger('skill_base_build')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('player_stats');
    }
};