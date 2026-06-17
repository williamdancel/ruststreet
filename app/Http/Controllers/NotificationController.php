<?php
namespace App\Http\Controllers;

use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class NotificationController extends Controller
{
    public function __construct(protected NotificationService $notificationService) {}

    public function index(): Response
    {
        $notifications = $this->notificationService->getForUser(auth()->user());
        return Inertia::render('Notifications/Index', ['notifications' => $notifications]);
    }

    public function markAllRead(): RedirectResponse
    {
        $this->notificationService->markAllRead(auth()->user());
        return back();
    }

    public function markOneRead(Notification $notification): JsonResponse
    {
        abort_if($notification->user_id !== auth()->id(), 403);
        $this->notificationService->markOneRead($notification);
        return response()->json(['success' => true]);
    }
}