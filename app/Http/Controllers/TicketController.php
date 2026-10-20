<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\TicketLog;
use App\Models\TicketAttachment;
use App\Models\TicketSubmittedEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class TicketController extends Controller
{
    /**
     * Display a listing of tickets.
     */
    public function index(Request $request)
    {
        $query = Ticket::query();

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ticket_number', 'like', "%{$search}%")
                  ->orWhere('employee_name', 'like', "%{$search}%")
                  ->orWhere('computer_name', 'like', "%{$search}%")
                  ->orWhere('department', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by priority
        if ($request->filled('priority')) {
            $query->where('priority', $request->priority);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Sort
        $sortField = $request->get('sort', 'created_at');
        $sortDirection = $request->get('direction', 'desc');
        $query->orderBy($sortField, $sortDirection);

        $tickets = $query->paginate(25);

        return view('tickets.index', compact('tickets'));
    }

    /**
     * Show the form for creating a new ticket.
     */
    public function create()
    {
        return view('tickets.create');
    }

    /**
     * Store a newly created ticket.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_name' => 'required|string|max:160',
            'department' => 'required|string|max:120',
            'contact' => 'nullable|string|max:80',
            'computer_name' => 'required|string|max:120',
            'category' => 'required|in:Hardware,Software,Network,Printer,Email,Account,Other',
            'priority' => 'required|in:Low,Normal,High,Critical',
            'description' => 'required|string',
            'screenshot' => 'nullable|file|mimes:jpeg,png,gif,webp|max:5120',
        ]);

        // Generate ticket number
        $year = date('Y');
        $seq = DB::table('ticket_number_seq')
            ->where('year', $year)
            ->lockForUpdate()
            ->value('seq');

        if ($seq === null) {
            DB::table('ticket_number_seq')->insert(['year' => $year, 'seq' => 1]);
            $seq = 1;
        } else {
            DB::table('ticket_number_seq')
                ->where('year', $year)
                ->increment('seq');
            $seq++;
        }

        $ticketNumber = sprintf('IT-%s-%06d', $year, $seq);

        $ticket = Ticket::create([
            'ticket_number' => $ticketNumber,
            'employee_name' => $validated['employee_name'],
            'department' => $validated['department'],
            'contact' => $validated['contact'] ?? '',
            'computer_name' => $validated['computer_name'],
            'category' => $validated['category'],
            'priority' => $validated['priority'],
            'description' => $validated['description'],
            'status' => 'Pending',
        ]);

        // Handle screenshot upload
        if ($request->hasFile('screenshot')) {
            $file = $request->file('screenshot');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('tickets', $filename, 'tickets');

            $ticket->update(['screenshot_path' => $path]);

            TicketAttachment::create([
                'ticket_id' => $ticket->id,
                'filename' => $filename,
                'original' => $file->getClientOriginalName(),
                'mime_type' => $file->getMimeType(),
                'size_bytes' => $file->getSize(),
                'path' => $path,
                'uploaded_by' => auth()->user()->name ?? 'Employee',
            ]);
        }

        // Log creation
        TicketLog::create([
            'ticket_id' => $ticket->id,
            'action' => 'created',
            'admin' => auth()->user()->name ?? 'Employee',
            'notes' => 'Ticket created',
        ]);

        // Record event for admin desktop notification polling
        TicketSubmittedEvent::create([
            'ticket_id'     => $ticket->id,
            'ticket_number' => $ticket->ticket_number,
            'employee_name' => $ticket->employee_name,
            'department'    => $ticket->department,
            'category'      => $ticket->category,
            'priority'      => $ticket->priority,
        ]);

        // Keep the table lean — prune records older than 24 hours
        TicketSubmittedEvent::where('occurred_at', '<', now()->subHours(24))->delete();

        // Guests go to the public confirmation page; admins go to the ticket detail
        if (auth()->check()) {
            return redirect()->route('tickets.show', $ticket)
                ->with('success', 'Ticket created successfully.');
        }

        return redirect()->route('tickets.submitted', $ticket);
    }

    /**
     * Public page for employees to track their own tickets by PC name.
     */
    public function myTickets(Request $request)
    {
        $pcName = $request->query('pc');

        $tickets = collect();

        if ($pcName) {
            $tickets = Ticket::where('computer_name', $pcName)
                ->orderBy('created_at', 'desc')
                ->get();
        }

        return view('tickets.my-tickets', compact('tickets', 'pcName'));
    }

    /**
     * Resolve the requesting client's hostname via reverse DNS.
     * Used by the ticket creation form to auto-fill the Computer Name field.
     */
    public function getComputerName(Request $request)
    {
        $ip = $request->ip();

        // On localhost the IP will be 127.0.0.1 or ::1 — use the server hostname instead
        if (in_array($ip, ['127.0.0.1', '::1'])) {
            return response()->json(['computer_name' => gethostname(), 'source' => 'server']);
        }

        // Attempt reverse DNS lookup
        $hostname = @gethostbyaddr($ip);

        // gethostbyaddr returns the IP unchanged when it fails
        if ($hostname && $hostname !== $ip) {
            // Strip fully-qualified domain suffix, keep just the machine name
            $shortName = explode('.', $hostname)[0];
            return response()->json(['computer_name' => strtoupper($shortName), 'source' => 'rdns']);
        }

        // Fallback: return the raw IP so the user knows what was detected
        return response()->json(['computer_name' => '', 'source' => 'unknown', 'ip' => $ip]);
    }

    /**
     * Show the public confirmation page after a guest submits a ticket.
     */
    public function submitted(Ticket $ticket)
    {
        return view('tickets.submitted', compact('ticket'));
    }

    /**
     * Display the specified ticket.
     */
    public function show(Ticket $ticket)
    {
        $ticket->load(['logs', 'attachments']);
        return view('tickets.show', compact('ticket'));
    }

    /**
     * Update the specified ticket.
     */
    public function update(Request $request, Ticket $ticket)
    {
        $validated = $request->validate([
            'status'               => 'required|in:Pending,In Progress,Waiting for User,Resolved,Closed,Cancelled',
            'assigned_technician'  => 'nullable|string|max:160',
            'admin_notes'          => 'nullable|string',
            'attachment'           => 'nullable|file|mimes:jpeg,png,gif,webp,pdf,doc,docx,xls,xlsx|max:5120',
        ]);

        $oldStatus     = $ticket->status;
        $oldAssigned   = $ticket->assigned_technician;
        $oldNotes      = $ticket->admin_notes;

        $newStatus     = $validated['status'];
        $newAssigned   = $validated['assigned_technician'] ?? $oldAssigned;
        $newNotes      = $validated['admin_notes'] ?? $oldNotes;

        $ticket->update([
            'status'              => $newStatus,
            'assigned_technician' => $newAssigned,
            'admin_notes'         => $newNotes,
        ]);

        // Collect all field changes into one log entry
        $changes = [];

        if ($oldStatus !== $newStatus) {
            $changes[] = ['field' => 'Status', 'from' => $oldStatus, 'to' => $newStatus];
        }

        if ($oldAssigned !== $newAssigned) {
            $changes[] = ['field' => 'Assigned To', 'from' => $oldAssigned ?: '—', 'to' => $newAssigned ?: '—'];
        }

        if (trim((string) $oldNotes) !== trim((string) $newNotes)) {
            $changes[] = ['field' => 'Admin Notes', 'from' => $oldNotes ?: '—', 'to' => $newNotes ?: '—'];
        }

        if (!empty($changes)) {
            $fieldLabels = array_column($changes, 'field');
            $summary     = 'Updated: ' . implode(', ', $fieldLabels);

            $action = count($changes) === 1
                ? match($changes[0]['field']) {
                    'Status'      => 'status_changed',
                    'Assigned To' => 'assigned',
                    'Admin Notes' => 'notes_updated',
                    default       => 'ticket_updated',
                }
                : 'ticket_updated';

            TicketLog::create([
                'ticket_id'  => $ticket->id,
                'action'     => $action,
                'old_status' => $oldStatus !== $newStatus ? $oldStatus : null,
                'new_status' => $oldStatus !== $newStatus ? $newStatus : null,
                'admin'      => auth()->user()->name,
                'notes'      => json_encode([
                    'summary' => $summary,
                    'changes' => $changes,
                ]),
            ]);

            // Set resolved_at if newly resolved
            if ($oldStatus !== $newStatus && $newStatus === 'Resolved' && !$ticket->resolved_at) {
                $ticket->update(['resolved_at' => now()]);
            }
        }

        // Handle optional attachment upload
        if ($request->hasFile('attachment')) {
            $file     = $request->file('attachment');
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path     = $file->storeAs('tickets', $filename, 'tickets');

            TicketAttachment::create([
                'ticket_id'   => $ticket->id,
                'filename'    => $filename,
                'original'    => $file->getClientOriginalName(),
                'mime_type'   => $file->getMimeType(),
                'size_bytes'  => $file->getSize(),
                'path'        => $path,
                'uploaded_by' => auth()->user()->name,
            ]);

            TicketLog::create([
                'ticket_id' => $ticket->id,
                'action'    => 'attachment_added',
                'admin'     => auth()->user()->name,
                'notes'     => json_encode([
                    'summary' => "Attachment uploaded: {$file->getClientOriginalName()}",
                    'changes' => [
                        ['field' => 'Attachment', 'from' => '—', 'to' => $file->getClientOriginalName()],
                    ],
                ]),
            ]);
        }

        return redirect()->route('tickets.show', $ticket)
            ->with('success', 'Ticket updated successfully.');
    }

    /**
     * Remove the specified ticket.
     */
    public function destroy(Ticket $ticket)
    {
        $ticket->delete();

        return redirect()->route('tickets.index')
            ->with('success', 'Ticket deleted successfully.');
    }

    /**
     * Get ticket timeline.
     */
    public function timeline(Ticket $ticket)
    {
        $logs = $ticket->logs()->orderBy('created_at', 'asc')->get();
        return response()->json($logs);
    }

    /**
     * Preview attachment inline (for image modal).
     */
    public function preview(Ticket $ticket, TicketAttachment $attachment)
    {
        if ($attachment->ticket_id !== $ticket->id) {
            abort(404);
        }

        return Storage::disk('tickets')->response($attachment->path, $attachment->original, [
            'Content-Disposition' => 'inline; filename="' . $attachment->original . '"',
        ]);
    }

    /**
     * Download attachment.
     */
    public function download(Ticket $ticket, TicketAttachment $attachment)
    {
        if ($attachment->ticket_id !== $ticket->id) {
            abort(404);
        }

        return Storage::disk('tickets')->download($attachment->path, $attachment->original);
    }
}
