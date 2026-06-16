<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Enums\ClanRoleEnum;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('clan_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('clan_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->enum('role', array_column(ClanRoleEnum::cases(), 'value'))->nullable();
            $table->timestamp('joined_at')->useCurrent();
            $table->unique(['clan_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clan_members');
    }
};