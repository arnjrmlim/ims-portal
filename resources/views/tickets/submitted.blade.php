<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ticket Submitted – IMS IT Ticketing</title>
    @vite(['resources/css/app.css'])
    <style>
        body {
            background: linear-gradient(135deg, #f1f5f9 0%, #dbeafe 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            font-family: ui-sans-serif, system-ui, sans-serif;
        }
        .card {
            background: #fff;
            border-radius: 1.5rem;
            box-shadow: 0 20px 60px rgba(0,0,0,0.12);
            overflow: hidden;
            width: 100%;
            max-width: 480px;
        }
        .card-header {
            background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%);
            padding: 2.5rem 2rem 4rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .card-header::before {
            content: '';
            position: absolute;
            width: 180px; height: 180px;
            background: rgba(255,255,255,0.07);
            border-radius: 50%;
            top: -60px; right: -60px;
        }
        .card-header::after {
            content: '';
            position: absolute;
            width: 120px; height: 120px;
            background: rgba(255,255,255,0.07);
            border-radius: 50%;
            bottom: -40px; left: -40px;
        }
        .check-icon {
            width: 64px; height: 64px;
            background: #fff;
            border-radius: 1rem;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 1rem;
            box-shadow: 0 4px 16px rgba(0,0,0,0.15);
            position: relative; z-index: 1;
        }
        .check-icon svg { width: 36px; height: 36px; color: #2563eb; }
        .card-header h1 { color: #fff; font-size: 1.5rem; font-weight: 800; margin: 0; position: relative; z-index: 1; }
        .card-header p  { color: #bfdbfe; font-size: 0.875rem; margin: 0.25rem 0 0; position: relative; z-index: 1; }

        .ticket-chip {
            margin: -1.5rem 2rem 0;
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(0,0,0,0.10);
            padding: 1rem 1.5rem;
            text-align: center;
            position: relative; z-index: 2;
        }
        .ticket-chip .label { font-size: 0.65rem; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.1em; }
        .ticket-chip .number { font-size: 1.6rem; font-weight: 900; color: #1d4ed8; letter-spacing: 0.05em; }

        .details { padding: 1.5rem 2rem 0.5rem; }
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0 2rem; }
        .detail-item { padding: 0.75rem 0; border-bottom: 1px solid #f3f4f6; }
        .detail-item .dl { font-size: 0.65rem; font-weight: 700; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 0.2rem; }
        .detail-item .dv { font-size: 0.875rem; font-weight: 700; color: #1f2937; }

        .status-pill {
            display: inline-flex; align-items: center; gap: 0.375rem;
            padding: 0.2rem 0.75rem; border-radius: 9999px;
            font-size: 0.7rem; font-weight: 700;
            background: #fefce8; color: #ca8a04; border: 1px solid #fde68a;
        }
        .status-pill span { width: 6px; height: 6px; border-radius: 50%; background: #facc15; display: inline-block; }

        .card-footer { padding: 1.5rem 2rem 2rem; display: flex; flex-direction: column; gap: 0.75rem; }
        .reference-note {
            font-size: 0.75rem; color: #9ca3af; text-align: center; margin-bottom: 1rem;
        }
        .reference-note strong { color: #374151; }
        .btn {
            display: block; width: 100%; text-align: center;
            background: #2563eb; color: #fff;
            font-size: 0.9rem; font-weight: 700;
            padding: 0.9rem; border-radius: 0.875rem;
            text-decoration: none;
            transition: background 0.15s, transform 0.1s;
            box-shadow: 0 4px 12px rgba(37,99,235,0.3);
        }
        .btn:hover { background: #1d4ed8; }
        .btn:active { transform: scale(0.98); }

        .branding { font-size: 0.7rem; color: #d1d5db; text-align: center; margin-top: 1.25rem; }
    </style>
</head>
<body>

    <div class="card">

        {{-- Header --}}
        <div class="card-header">
            <div class="check-icon">
                <svg fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h1>Ticket Submitted!</h1>
            <p>Our IT team will get back to you shortly.</p>
        </div>

        {{-- Ticket number chip --}}
        <div class="ticket-chip">
            <div class="label">Ticket Number</div>
            <div class="number">{{ $ticket->ticket_number }}</div>
        </div>

        {{-- Details --}}
        <div class="details">
            <div class="detail-grid">
                <div class="detail-item">
                    <div class="dl">Name</div>
                    <div class="dv">{{ $ticket->employee_name }}</div>
                </div>
                <div class="detail-item">
                    <div class="dl">Department</div>
                    <div class="dv">{{ $ticket->department }}</div>
                </div>
                <div class="detail-item">
                    <div class="dl">Computer</div>
                    <div class="dv">{{ $ticket->computer_name }}</div>
                </div>
                <div class="detail-item">
                    <div class="dl">Category</div>
                    <div class="dv">{{ $ticket->category }}</div>
                </div>
                <div class="detail-item">
                    <div class="dl">Priority</div>
                    <div class="dv">{{ $ticket->priority }}</div>
                </div>
                <div class="detail-item">
                    <div class="dl">Status</div>
                    <div class="dv">
                        <span class="status-pill"><span></span>{{ $ticket->status }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="card-footer">
            <p class="reference-note">📌 Keep <strong>{{ $ticket->ticket_number }}</strong> as your reference number.</p>
            <a href="{{ route('tickets.my') }}?pc={{ urlencode($ticket->computer_name) }}" class="btn" style="background:#0f766e; margin-bottom:0.75rem;">View My Tickets</a>
            <a href="{{ route('tickets.create') }}" class="btn">Submit Another Ticket</a>
        </div>

    </div>

    <p class="branding">IMS IT Ticketing System &copy; {{ date('Y') }}</p>

</body>
</html>
