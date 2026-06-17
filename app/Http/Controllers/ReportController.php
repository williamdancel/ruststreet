<?php
namespace App\Http\Controllers;

use App\Enums\ReportReasonEnum;
use App\Models\Clan;
use App\Models\Post;
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function __construct(protected ReportService $reportService) {}

    public function reportPost(Request $request, Post $post): RedirectResponse
    {
        return $this->handleReport($request, $post);
    }

    public function reportUser(Request $request, User $user): RedirectResponse
    {
        return $this->handleReport($request, $user);
    }

    public function reportClan(Request $request, Clan $clan): RedirectResponse
    {
        return $this->handleReport($request, $clan);
    }

    private function handleReport(Request $request, $reportable): RedirectResponse
    {
        $data = $request->validate([
            'reason' => ['required', Rule::enum(ReportReasonEnum::class)],
            'notes'  => 'nullable|string|max:500',
        ]);

        $this->reportService->submit(
            reporter: auth()->user(),
            reportable: $reportable,
            reason: $data['reason'],
            notes: $data['notes'] ?? null,
        );

        return back()->with('success', 'Report submitted. Our team will review it.');
    }
}