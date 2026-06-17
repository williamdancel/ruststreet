<?php
namespace App\Models;

use App\Enums\ReportReasonEnum;
use App\Enums\ReportStatusEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Report extends Model
{
    protected $fillable = [
        'reporter_id', 'reportable_type', 'reportable_id',
        'reason', 'notes', 'status', 'reviewed_by', 'reviewed_at',
    ];

    protected $casts = [
        'reason'      => ReportReasonEnum::class,
        'status'      => ReportStatusEnum::class,
        'reviewed_at' => 'datetime',
    ];

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function reportable(): MorphTo
    {
        return $this->morphTo();
    }

    public function isPending(): bool
    {
        return $this->status === ReportStatusEnum::Pending;
    }

    public function resolve(User $admin): void
    {
        $this->update([
            'status'      => ReportStatusEnum::Resolved,
            'reviewed_by' => $admin->id,
            'reviewed_at' => now(),
        ]);

        // Soft delete the reported content
        $this->reportable?->delete();
    }

    public function dismiss(User $admin): void
    {
        $this->update([
            'status'      => ReportStatusEnum::Dismissed,
            'reviewed_by' => $admin->id,
            'reviewed_at' => now(),
        ]);
    }
}