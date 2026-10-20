<?php

namespace App\Http\Controllers;

use App\Models\AdminLoginEvent;
use App\Models\TicketSubmittedEvent;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    /**
     * Poll for new events (ticket submissions + admin logins) newer than
     * the client's last-seen timestamp.
     *
     * Only accessible to authenticated Admin and Technician users.
     * Returns at most 20 combined events, ordered by time ascending.
     *
     * Query param: since (ISO-8601 datetime string, optional)
     *   If omitted, looks back 30 seconds (safe default for 10 s polling).
     */
    public function poll(Request $request): JsonResponse
    {
        $user = auth()->user();

        if (!$user || !in_array($user->role, ['Admin', 'Technician'])) {
            return response()->json(['events' => [], 'server_time' => now()->toISOString()], 403);
        }

        $since = null;
        if ($request->filled('since')) {
            try {
                $since = \Carbon\Carbon::parse($request->input('since'))
                    ->setTimezone(config('app.timezone'));
            } catch (\Throwable) {
                $since = null;
            }
        }

        // Hard cap: never look back more than 30 s regardless of what client sends
        $floor = now()->subSeconds(30);
        if ($since === null || $since->lt($floor)) {
            $since = $floor;
        }

        // ── Ticket submission events ──────────────────────────────────────────
        $ticketEvents = TicketSubmittedEvent::where('occurred_at', '>', $since)
            ->orderBy('occurred_at', 'asc')
            ->limit(10)
            ->get()
            ->map(fn($e) => [
                'id'            => 'ticket-' . $e->id,
                'type'          => 'ticket_submitted',
                'occurred_at'   => $e->occurred_at->toISOString(),
                'ticket_number' => $e->ticket_number,
                'employee_name' => $e->employee_name,
                'department'    => $e->department,
                'category'      => $e->category,
                'priority'      => $e->priority,
                'message'       => "New {$e->priority} ticket submitted by {$e->employee_name} ({$e->department}) — {$e->ticket_number}",
            ]);

        // ── Admin login events ────────────────────────────────────────────────
        $loginEvents = AdminLoginEvent::where('occurred_at', '>', $since)
            ->orderBy('occurred_at', 'asc')
            ->limit(10)
            ->get()
            ->map(fn($e) => [
                'id'          => 'login-' . $e->id,
                'type'        => 'admin_login',
                'occurred_at' => $e->occurred_at->toISOString(),
                'admin_name'  => $e->admin_name,
                'role'        => $e->role,
                'message'     => "Administrator ({$e->role}) {$e->admin_name} logged in.",
            ]);

        // Merge and sort by occurred_at ascending
        $events = $ticketEvents->concat($loginEvents)
            ->sortBy('occurred_at')
            ->values();

        return response()->json([
            'events'      => $events,
            'server_time' => now()->toISOString(),
        ]);
    }

    /**
     * Return the current authenticated user's notification preference.
     */
    public function getPreference(Request $request): JsonResponse
    {
        $enabled = $request->session()->get('notif_desktop_enabled', true);
        return response()->json(['enabled' => (bool) $enabled]);
    }

    /**
     * Save the authenticated user's notification preference to the session.
     */
    public function setPreference(Request $request): JsonResponse
    {
        $request->validate(['enabled' => 'required|boolean']);
        $request->session()->put('notif_desktop_enabled', (bool) $request->input('enabled'));
        return response()->json(['enabled' => (bool) $request->input('enabled')]);
    }

    /**
     * Send a test desktop notification to the requesting user only.
     * Does NOT create any real event records.
     */
    public function test(Request $request): JsonResponse
    {
        $user = auth()->user();
        if (!$user || !in_array($user->role, ['Admin', 'Technician'])) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        return response()->json([
            'test'    => true,
            'type'    => 'test',
            'message' => 'IMS IT Ticketing — Test notification from ' . $user->name,
        ]);
    }
}
