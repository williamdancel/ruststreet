<?php
use App\Enums\ReportReasonEnum;
use App\Enums\ReportStatusEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
            // Polymorphic — can be Post, User, or Clan
            $table->string('reportable_type');
            $table->unsignedBigInteger('reportable_id');
            $table->index(['reportable_type', 'reportable_id']);
            $table->enum('reason', array_column(ReportReasonEnum::cases(), 'value'));
            $table->text('notes')->nullable();
            $table->enum('status', array_column(ReportStatusEnum::cases(), 'value'))
                  ->default(ReportStatusEnum::Pending->value);
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};