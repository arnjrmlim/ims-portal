<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'IMS IT Ticketing System')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <div id="app">
        @auth
            @include('layouts.navigation')
        @endauth

        <main class="min-h-screen">
            @yield('content')
        </main>

        @auth
            @include('layouts.footer')
        @endauth
    </div>

    @stack('scripts')

    @auth
    @if(in_array(auth()->user()->role, ['Admin', 'Technician']))
    <script>
    (function () {
        'use strict';

        // ── Config ────────────────────────────────────────────────────────────
        const POLL_INTERVAL_MS  = 10000;   // poll every 10 s
        const CSRF_TOKEN        = document.querySelector('meta[name="csrf-token"]').content;
        const POLL_URL          = '{{ route("notifications.poll") }}';
        const PREF_URL          = '{{ route("notifications.preference.get") }}';
        const PREF_SET_URL      = '{{ route("notifications.preference.set") }}';
        const TEST_URL          = '{{ route("notifications.test") }}';
        const APP_NAME          = '{{ config("app.name") }}';
        const DASHBOARD_URL     = '{{ route("dashboard") }}';

        // ── State ─────────────────────────────────────────────────────────────
        let _enabled    = true;    // user preference
        let _lastSeen   = null;    // ISO string of last polled server_time
        let _pollTimer  = null;
        let _seenIds    = new Set(); // prevent duplicate notifications this session

        // ── Boot ──────────────────────────────────────────────────────────────
        async function boot() {
            // Load saved preference
            try {
                const res  = await fetch(PREF_URL, { credentials: 'same-origin' });
                const data = await res.json();
                _enabled = data.enabled !== false;
            } catch (_) { /* default true */ }

            window._notifEnabled = _enabled;
            updateNotifUI();

            // Start polling if enabled and permission already granted
            if (_enabled && 'Notification' in window && Notification.permission === 'granted') {
                schedulePoll();
            }
        }

        // ── Polling ───────────────────────────────────────────────────────────
        function schedulePoll() {
            clearTimeout(_pollTimer);
            _pollTimer = setTimeout(doPoll, POLL_INTERVAL_MS);
        }

        async function doPoll() {
            if (!_enabled) return;
            if (!('Notification' in window) || Notification.permission !== 'granted') return;

            try {
                const url = _lastSeen ? `${POLL_URL}?since=${encodeURIComponent(_lastSeen)}` : POLL_URL;
                const res  = await fetch(url, { credentials: 'same-origin' });
                if (!res.ok) return;
                const data = await res.json();

                _lastSeen = data.server_time;

                (data.events || []).forEach(evt => {
                    if (_seenIds.has(evt.id)) return;
                    _seenIds.add(evt.id);

                    if (evt.type === 'ticket_submitted') {
                        showDesktopNotification(
                            '🎫 New Ticket Submitted',
                            evt.message,
                            DASHBOARD_URL.replace('/dashboard', '/tickets')
                        );
                    } else if (evt.type === 'admin_login') {
                        showDesktopNotification(
                            '🔐 Admin Login',
                            evt.message,
                            DASHBOARD_URL
                        );
                    } else {
                        showDesktopNotification(APP_NAME, evt.message, DASHBOARD_URL);
                    }

                    flashBell();
                });
            } catch (_) { /* network error — retry next cycle */ }

            schedulePoll();
        }

        // ── Desktop notification ──────────────────────────────────────────────
        function showDesktopNotification(title, body, clickUrl) {
            if (!('Notification' in window) || Notification.permission !== 'granted') return;

            const opts = {
                body:               body || '',
                icon:               '/favicon.ico',
                tag:                'ims-notif-' + Date.now(),
                requireInteraction: false,
            };

            try {
                const notif = new Notification(title, opts);
                notif.onclick = function () {
                    window.focus();
                    window.location.href = clickUrl || DASHBOARD_URL;
                    notif.close();
                };
            } catch (_) { /* Safari/some browsers require user gesture — silently skip */ }
        }

        // ── Bell badge flash ──────────────────────────────────────────────────
        function flashBell() {
            const badge = document.getElementById('notif-badge');
            if (badge) {
                badge.style.display = 'block';
                // Auto-hide badge after 10 s
                setTimeout(() => { if (badge) badge.style.display = 'none'; }, 10000);
            }
        }

        // ── Toggle enable/disable (called by nav button) ──────────────────────
        window.toggleDesktopNotifications = async function () {
            if (!('Notification' in window)) return;

            if (Notification.permission === 'denied') return;  // can't unblock from JS

            if (Notification.permission !== 'granted') {
                // Request permission — MUST be initiated by user gesture
                const perm = await Notification.requestPermission();
                if (perm !== 'granted') {
                    updateNotifUI();
                    return;
                }
                _enabled = true;
            } else {
                // Toggle off if already enabled, back on if disabled
                _enabled = !_enabled;
            }

            window._notifEnabled = _enabled;

            // Persist to session
            try {
                await fetch(PREF_SET_URL, {
                    method:      'POST',
                    credentials: 'same-origin',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    },
                    body: JSON.stringify({ enabled: _enabled }),
                });
            } catch (_) { /* non-fatal */ }

            updateNotifUI();

            if (_enabled) {
                schedulePoll();
            } else {
                clearTimeout(_pollTimer);
            }
        };

        // ── Test notification (called by nav button) ──────────────────────────
        window.sendTestNotification = async function () {
            if (!('Notification' in window)) {
                alert('Your browser does not support desktop notifications.');
                return;
            }

            if (Notification.permission !== 'granted') {
                alert('Please enable notifications first.');
                return;
            }

            try {
                const res  = await fetch(TEST_URL, {
                    method:      'POST',
                    credentials: 'same-origin',
                    headers: { 'X-CSRF-TOKEN': CSRF_TOKEN },
                });
                const data = await res.json();
                showDesktopNotification('🔔 Test Notification', data.message, DASHBOARD_URL);
            } catch (_) {
                showDesktopNotification('🔔 Test Notification', 'IMS IT Ticketing System — Test notification', DASHBOARD_URL);
            }
        };

        // ── Start ─────────────────────────────────────────────────────────────
        boot();
    }());
    </script>
    @endif
    @endauth
</body>
</html>
