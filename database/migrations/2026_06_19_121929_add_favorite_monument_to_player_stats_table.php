<?php
use App\Enums\FavoriteMonumentEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('player_stats', function (Blueprint $table) {
            $table->enum('favorite_monument', array_column(FavoriteMonumentEnum::cases(), 'value'))
                  ->nullable()
                  ->after('favorite_weapon');
        });
    }

    public function down(): void
    {
        Schema::table('player_stats', function (Blueprint $table) {
            $table->dropColumn('favorite_monument');
        });
    }
};