<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('player_servers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('server_name');
            $table->enum('region', ['EU', 'US', 'AS', 'OCE', 'SA']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('player_servers');
    }
};