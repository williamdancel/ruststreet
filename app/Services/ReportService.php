<?php
namespace App\Services;

use App\Models\Report;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;

class ReportService
{
    public function submit(
        User $reporter,
        Model $reportable,
        string $reason,
        ?string $notes = null
    ): Report {
        return Report::create([
            'reporter_id'     => $reporter->id,
            'reportable_type' => get_class($reportable),
            'reportable_id'   => $reportable->id,
            'reason'          => $reason,
            'notes'           => $notes,
            'status'          => 'pending',
        ]);
    }

    public function getPending(int $perPage = 20): LengthAwarePaginator
    {
        return Report::with(['reporter', 'reportable'])
            ->where('status', 'pending')
            ->latest()
            ->paginate($perPage);
    }

    public function resolve(Report $report, User $admin): void
    {
        $report->resolve($admin);
    }

    public function dismiss(Report $report, User $admin): void
    {
        $report->dismiss($admin);
    }
}