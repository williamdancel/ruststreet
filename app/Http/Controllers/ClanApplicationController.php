<?php
namespace App\Http\Controllers;

use App\Models\Clan;
use App\Models\ClanApplication;
use App\Services\ClanApplicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class ClanApplicationController extends Controller
{
    public function __construct(protected ClanApplicationService $applicationService) {}

    public function index(Clan $clan): Response
    {
        // Only leader and captain can access
        $role = $clan->getMemberRole(auth()->user());
        abort_if(!in_array($role, ['leader', 'captain']), 403);

        $applications = $this->applicationService->getPendingForClan($clan);

        return Inertia::render('clan/Recruitment', [
            'clan'         => $clan->load('owner'),
            'applications' => $applications,
            'myRole'       => $role,
        ]);
    }

    public function apply(Request $request, Clan $clan): RedirectResponse
    {
        $data = $request->validate([
            'message' => 'nullable|string|max:500',
        ]);

        try {
            $this->applicationService->apply(auth()->user(), $clan, $data['message'] ?? null);
            return back()->with('success', 'Application submitted! The clan will review it.');
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function approve(ClanApplication $application): RedirectResponse
    {
        $role = $application->clan->getMemberRole(auth()->user());
        abort_if(!in_array($role, ['leader', 'captain']), 403);

        $this->applicationService->approve($application, auth()->user());
        return back()->with('success', 'Application approved. Player added as Recruit.');
    }

    public function reject(ClanApplication $application): RedirectResponse
    {
        $role = $application->clan->getMemberRole(auth()->user());
        abort_if(!in_array($role, ['leader', 'captain']), 403);

        $this->applicationService->reject($application, auth()->user());
        return back()->with('success', 'Application rejected.');
    }
}