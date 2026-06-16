<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('player_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('hours_played', [
                'under_100',
                '100_500',
                '500_1000',
                '1000_2000',
                '2000_5000',
                '5000_plus',
            ])->nullable();
            $table->unsignedInteger('wipes_played')->nullable();
            $table->json('roles')->nullable();
            $table->decimal('kd_ratio', 5, 2)->nullable();
            $table->unsignedInteger('raid_score')->nullable();
            $table->string('favorite_weapon')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('player_stats');
    }
};