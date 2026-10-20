<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Tickets – IMS IT Ticketing</title>
    @vite(['resources/css/app.css'])
    <style>
        body {
            background: linear-gradient(135deg, #f1f5f9 0%, #dbeafe 100%);
            min-height: 100vh;
            font-family: ui-sans-serif, system-ui, sans-serif;
            padding: 2rem 1rem;
        }
        .container { max-width: 720px; margin: 0 auto; }

        .header-card {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            border-radius: 1.25rem;
            padding: 2rem;
            color: #fff;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1rem;
        }
        .header-card h1 { font-size: 1.4rem; font-weight: 800; margin: 0; }
        .header-card p  { font-size: 0.85rem; color: #bfdbfe; margin: 0.25rem 0 0; }
        .pc-badge {
            background: rgba(255,255,255,0.15);
            border: 1px solid rgba(255,255,255,0.25);
            border-radius: 0.75rem;
            padding: 0.4rem 1rem;
            font-size: 0.8rem; font-weight: 700; color: #fff; white-space: nowrap;
        }

        .ticket-card {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 2px 12px rgba(0,0,0,0.07);
            padding: 1.25rem 1.5rem;
            margin-bottom: 0.875rem;
            display: grid;
            grid-template-columns: 1fr auto;
            gap: 0.5rem 1rem;
            align-items: start;
            cursor: pointer;
            transition: box-shadow 0.15s, transform 0.1s;
        }
        .ticket-card:hover { box-shadow: 0 6px 24px rgba(0,0,0,0.13); transform: translateY(-1px); }
        .ticket-card:active { transform: translateY(0); }
        .ticket-number { font-size: 1rem; font-weight: 800; color: #1d4ed8; }
        .ticket-meta { font-size: 0.78rem; color: #6b7280; margin-top: 0.2rem; }
        .ticket-meta span { margin-right: 0.75rem; }
        .ticket-desc { font-size: 0.82rem; color: #374151; margin-top: 0.5rem; grid-column: 1 / -1; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .ticket-date { font-size: 0.72rem; color: #9ca3af; text-align: right; white-space: nowrap; }
        .click-hint { font-size: 0.68rem; color: #93c5fd; text-align: right; margin-top: 0.3rem; }

        .badge { display: inline-flex; align-items: center; gap: 0.3rem; padding: 0.2rem 0.65rem; border-radius: 9999px; font-size: 0.7rem; font-weight: 700; }
        .badge-dot { width: 6px; height: 6px; border-radius: 50%; display: inline-block; }
        .badge-pending   { background:#fefce8; color:#ca8a04; border:1px solid #fde68a; }
        .badge-pending   .badge-dot { background:#facc15; }
        .badge-progress  { background:#eff6ff; color:#2563eb; border:1px solid #bfdbfe; }
        .badge-progress  .badge-dot { background:#3b82f6; }
        .badge-waiting   { background:#fff7ed; color:#ea580c; border:1px solid #fed7aa; }
        .badge-waiting   .badge-dot { background:#f97316; }
        .badge-resolved  { background:#f0fdf4; color:#16a34a; border:1px solid #bbf7d0; }
        .badge-resolved  .badge-dot { background:#22c55e; }
        .badge-closed    { background:#f9fafb; color:#6b7280; border:1px solid #e5e7eb; }
        .badge-closed    .badge-dot { background:#9ca3af; }
        .badge-cancelled { background:#fef2f2; color:#dc2626; border:1px solid #fecaca; }
        .badge-cancelled .badge-dot { background:#ef4444; }

        .priority-critical { color:#dc2626; font-weight:700; }
        .priority-high     { color:#ea580c; font-weight:700; }
        .priority-normal   { color:#2563eb; }
        .priority-low      { color:#6b7280; }

        .empty { background:#fff; border-radius:1rem; padding:3rem 2rem; text-align:center; color:#9ca3af; box-shadow:0 2px 12px rgba(0,0,0,0.06); }
        .empty svg { width:48px; height:48px; margin:0 auto 1rem; opacity:0.4; }
        .empty p { margin:0; font-size:0.9rem; }

        .detecting { background:#fff; border-radius:1rem; padding:3rem 2rem; text-align:center; box-shadow:0 2px 12px rgba(0,0,0,0.06); }
        .spinner { width:36px; height:36px; border:3px solid #e5e7eb; border-top-color:#2563eb; border-radius:50%; animation:spin 0.8s linear infinite; margin:0 auto 1rem; }
        @keyframes spin { to { transform: rotate(360deg); } }

        .submit-link { display:inline-block; background:#2563eb; color:#fff; font-size:0.85rem; font-weight:700; padding:0.6rem 1.25rem; border-radius:0.75rem; text-decoration:none; transition:background 0.15s; }
        .submit-link:hover { background:#1d4ed8; }

        .footer { text-align:center; font-size:0.7rem; color:#d1d5db; margin-top:2rem; }

        /* ── Modal ── */
        .modal-overlay {
            display: none;
            position: fixed; inset: 0;
            background: rgba(15,23,42,0.45);
            backdrop-filter: blur(2px);
            z-index: 50;
            align-items: center;
            justify-content: center;
            padding: 1rem;
        }
        .modal-overlay.open { display: flex; }
        .modal {
            background: #fff;
            border-radius: 1.25rem;
            box-shadow: 0 24px 64px rgba(0,0,0,0.18);
            width: 100%;
            max-width: 420px;
            overflow: hidden;
            animation: pop 0.18s ease;
        }
        @keyframes pop { from { transform: scale(0.94); opacity:0; } to { transform: scale(1); opacity:1; } }
        .modal-header {
            background: linear-gradient(135deg, #2563eb, #1e40af);
            padding: 1.25rem 1.5rem;
            display: flex; align-items: center; justify-content: space-between;
        }
        .modal-header .modal-title { color:#fff; font-size:1rem; font-weight:800; }
        .modal-header .modal-sub   { color:#bfdbfe; font-size:0.75rem; margin-top:0.1rem; }
        .modal-close {
            background: rgba(255,255,255,0.15); border: none; border-radius: 0.5rem;
            color: #fff; width: 28px; height: 28px; cursor: pointer;
            font-size: 1rem; display: flex; align-items: center; justify-content: center;
            transition: background 0.15s;
        }
        .modal-close:hover { background: rgba(255,255,255,0.28); }
        .modal-body { padding: 1.5rem; }
        .modal-row { margin-bottom: 1.1rem; }
        .modal-row:last-child { margin-bottom: 0; }
        .modal-label { font-size: 0.65rem; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 0.35rem; }
        .modal-value { font-size: 0.88rem; font-weight: 600; color: #1f2937; }
        .modal-value.muted { color: #9ca3af; font-style: italic; font-weight: 400; }
        .modal-notes {
            background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 0.75rem;
            padding: 0.75rem 1rem; font-size: 0.85rem; color: #374151; line-height: 1.6;
            white-space: pre-wrap;
        }
        .modal-notes.empty-notes { color: #9ca3af; font-style: italic; }
        .modal-footer { padding: 0 1.5rem 1.5rem; }
        .modal-footer-close {
            display: block; width: 100%; text-align: center;
            background: #f1f5f9; color: #374151; font-size: 0.85rem; font-weight: 700;
            padding: 0.75rem; border-radius: 0.75rem; border: none; cursor: pointer;
            transition: background 0.15s;
        }
        .modal-footer-close:hover { background: #e2e8f0; }
    </style>
</head>
<body>
<div class="container">

    {{-- Header --}}
    <div class="header-card">
        <div>
            <h1>My Tickets</h1>
            <p>Track your IT support requests</p>
        </div>
        <div style="display:flex;align-items:center;gap:0.75rem;flex-wrap:wrap;">
            @if($pcName)
                <span class="pc-badge">🖥 {{ $pcName }}</span>
            @endif
            <a href="{{ route('tickets.create') }}" class="submit-link">+ New Ticket</a>
        </div>
    </div>

    {{-- Content --}}
    @if(!$pcName)
        <div class="detecting" id="detecting-state">
            <div class="spinner"></div>
            <p style="color:#6b7280;font-size:0.9rem;">Detecting your computer name...</p>
        </div>
        <div id="error-state" style="display:none;" class="empty">
            <p>Could not detect your computer name automatically.</p>
            <p style="margin-top:0.5rem;font-size:0.78rem;">Please contact IT support or submit a ticket.</p>
        </div>

    @elseif($tickets->isEmpty())
        <div class="empty">
            <svg fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25z"/>
            </svg>
            <p>No tickets found for <strong>{{ $pcName }}</strong>.</p>
            <p style="margin-top:0.5rem;font-size:0.78rem;">Submit a new ticket if you need IT assistance.</p>
        </div>

    @else
        <p style="font-size:0.8rem;color:#6b7280;margin-bottom:1rem;">
            {{ $tickets->count() }} ticket{{ $tickets->count() !== 1 ? 's' : '' }} found &nbsp;·&nbsp; Click a ticket to view details
        </p>

        @foreach($tickets as $ticket)
            @php
                $statusClass = match($ticket->status) {
                    'Pending'          => 'badge-pending',
                    'In Progress'      => 'badge-progress',
                    'Waiting for User' => 'badge-waiting',
                    'Resolved'         => 'badge-resolved',
                    'Closed'           => 'badge-closed',
                    default            => 'badge-cancelled',
                };
                $priorityClass = match($ticket->priority) {
                    'Critical' => 'priority-critical',
                    'High'     => 'priority-high',
                    'Normal'   => 'priority-normal',
                    default    => 'priority-low',
                };
            @endphp
            <div class="ticket-card"
                 onclick="openModal({
                     number: {{ json_encode($ticket->ticket_number) }},
                     category: {{ json_encode($ticket->category) }},
                     date: {{ json_encode($ticket->created_at->format('M d, Y g:i A')) }},
                     status: {{ json_encode($ticket->status) }},
                     statusClass: {{ json_encode($statusClass) }},
                     assignedTo: {{ json_encode($ticket->assigned_technician ?? '') }},
                     notes: {{ json_encode($ticket->admin_notes ?? '') }}
                 })">
                <div>
                    <div class="ticket-number">{{ $ticket->ticket_number }}</div>
                    <div class="ticket-meta">
                        <span>{{ $ticket->category }}</span>
                        <span class="{{ $priorityClass }}">{{ $ticket->priority }}</span>
                    </div>
                    <div class="ticket-desc">{{ $ticket->description }}</div>
                </div>
                <div style="text-align:right;">
                    <span class="badge {{ $statusClass }}">
                        <span class="badge-dot"></span>{{ $ticket->status }}
                    </span>
                    <div class="ticket-date" style="margin-top:0.5rem;">{{ $ticket->created_at->format('M d, Y') }}</div>
                    <div class="click-hint">Tap to view ›</div>
                </div>
            </div>
        @endforeach
    @endif

</div>

<p class="footer">IMS IT Ticketing System &copy; {{ date('Y') }}</p>

{{-- Modal --}}
<div class="modal-overlay" id="ticketModal" onclick="closeOnOverlay(event)">
    <div class="modal">
        <div class="modal-header">
            <div>
                <div class="modal-title" id="modal-number"></div>
                <div class="modal-sub" id="modal-meta"></div>
            </div>
            <button class="modal-close" onclick="closeModal()">✕</button>
        </div>
        <div class="modal-body">
            <div class="modal-row">
                <div class="modal-label">Status</div>
                <div id="modal-status"></div>
            </div>
            <div class="modal-row">
                <div class="modal-label">Assigned To</div>
                <div class="modal-value" id="modal-assigned"></div>
            </div>
            <div class="modal-row">
                <div class="modal-label">Admin Notes</div>
                <div id="modal-notes"></div>
            </div>
        </div>
        <div class="modal-footer">
            <button class="modal-footer-close" onclick="closeModal()">Close</button>
        </div>
    </div>
</div>

<script>
function openModal(data) {
    document.getElementById('modal-number').textContent = data.number;
    document.getElementById('modal-meta').textContent   = data.category + ' · ' + data.date;

    // Status badge
    document.getElementById('modal-status').innerHTML =
        '<span class="badge ' + data.statusClass + '"><span class="badge-dot"></span>' + data.status + '</span>';

    // Assigned to
    const assignedEl = document.getElementById('modal-assigned');
    if (data.assignedTo) {
        assignedEl.textContent = data.assignedTo;
        assignedEl.className = 'modal-value';
    } else {
        assignedEl.textContent = 'Not yet assigned';
        assignedEl.className = 'modal-value muted';
    }

    // Admin notes
    const notesEl = document.getElementById('modal-notes');
    if (data.notes) {
        notesEl.innerHTML = '<div class="modal-notes">' + escapeHtml(data.notes) + '</div>';
    } else {
        notesEl.innerHTML = '<div class="modal-notes empty-notes">No notes from IT yet.</div>';
    }

    document.getElementById('ticketModal').classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeModal() {
    document.getElementById('ticketModal').classList.remove('open');
    document.body.style.overflow = '';
}

function closeOnOverlay(e) {
    if (e.target === document.getElementById('ticketModal')) closeModal();
}

function escapeHtml(str) {
    return str.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>

@if(!$pcName)
<script>
fetch('{{ route("tickets.computer-name") }}')
    .then(r => r.json())
    .then(data => {
        if (data.computer_name) {
            window.location.href = '{{ route("tickets.my") }}?pc=' + encodeURIComponent(data.computer_name);
        } else {
            document.getElementById('detecting-state').style.display = 'none';
            document.getElementById('error-state').style.display = 'block';
        }
    })
    .catch(() => {
        document.getElementById('detecting-state').style.display = 'none';
        document.getElementById('error-state').style.display = 'block';
    });
</script>
@endif

</body>
</html>
