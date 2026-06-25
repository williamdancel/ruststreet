<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Services\ReportService;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class ReportController extends Controller
{
    public function __construct(protected ReportService $reportService) {}

    public function index(): Response
    {
        $reports = $this->reportService->getPending();

        return Inertia::render('admin/reports/Index', ['reports' => $reports]);
    }

    public function resolve(Report $report): RedirectResponse
    {
        $this->reportService->resolve($report, auth()->user());
        return back()->with('success', 'Report resolved. Content removed.');
    }

    public function dismiss(Report $report): RedirectResponse
    {
        $this->reportService->dismiss($report, auth()->user());
        return back()->with('success', 'Report dismissed.');
    }
}