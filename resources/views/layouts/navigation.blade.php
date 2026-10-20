<nav class="bg-blue-900 text-white shadow-lg">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="flex-shrink-0">
                    <h1 class="text-xl font-bold">IMS IT Ticketing</h1>
                </a>
                <div class="hidden md:block">
                    <div class="ml-10 flex items-baseline space-x-4">
                        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard*') ? 'bg-blue-800' : 'hover:bg-blue-800' }} px-3 py-2 rounded-md text-sm font-medium transition-colors">
                            Dashboard
                        </a>
                        <a href="{{ route('tickets.index') }}" class="{{ request()->routeIs('tickets*') ? 'bg-blue-800' : 'hover:bg-blue-800' }} px-3 py-2 rounded-md text-sm font-medium transition-colors">
                            Tickets
                        </a>
                        <a href="{{ route('tickets.create') }}" class="bg-green-600 hover:bg-green-700 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                            + New Ticket
                        </a>
                    </div>
                </div>
            </div>
            <div style="display:flex; align-items:center; gap:0.75rem;">

                {{-- Notification bell (Admin/Technician only) --}}
                @if(in_array(auth()->user()->role, ['Admin', 'Technician']))
                <div class="relative" id="notif-menu-wrap">

                    {{-- Bell button --}}
                    <button id="notif-bell"
                            onclick="toggleNotifMenu()"
                            title="Notification settings"
                            style="position:relative; background:transparent; border:none; cursor:pointer; padding:0.4rem; border-radius:0.5rem; color:white; display:flex; align-items:center;"
                            onmouseover="this.style.background='rgba(255,255,255,0.1)'"
                            onmouseout="this.style.background='transparent'">
                        <svg id="notif-bell-icon" style="width:22px;height:22px;" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0"/>
                        </svg>
                        {{-- Red dot badge (hidden by default, shown when notifications arrive) --}}
                        <span id="notif-badge"
                              style="display:none; position:absolute; top:4px; right:4px; width:8px; height:8px; background:#ef4444; border-radius:50%; border:2px solid #1e3a8a;"></span>
                    </button>

                    {{-- Dropdown panel --}}
                    <div id="notif-menu"
                         style="display:none; position:absolute; right:0; top:calc(100% + 0.5rem); width:280px; background:#fff; border-radius:0.75rem; box-shadow:0 8px 32px rgba(0,0,0,0.18); z-index:100; overflow:hidden;">

                        {{-- Header --}}
                        <div style="background:#1e40af; padding:0.75rem 1rem; display:flex; align-items:center; justify-content:space-between;">
                            <span style="color:#fff; font-size:0.875rem; font-weight:700;">Desktop Notifications</span>
                            <span id="notif-status-dot" style="width:8px;height:8px;border-radius:50%;background:#9ca3af;display:inline-block;" title="Notification status"></span>
                        </div>

                        {{-- Body --}}
                        <div style="padding:0.875rem 1rem; display:flex; flex-direction:column; gap:0.625rem;">

                            {{-- Permission status --}}
                            <div style="display:flex; align-items:center; justify-content:space-between;">
                                <span style="font-size:0.75rem; color:#6b7280;">Browser permission</span>
                                <span id="notif-perm-label" style="font-size:0.75rem; font-weight:600; color:#9ca3af;">Checking…</span>
                            </div>

                            {{-- Enable / Disable button --}}
                            <button id="notif-toggle-btn"
                                    onclick="toggleDesktopNotifications()"
                                    style="width:100%; padding:0.5rem; border-radius:0.5rem; border:none; font-size:0.8rem; font-weight:700; cursor:pointer; background:#2563eb; color:#fff; transition:background 0.15s;">
                                Enable Desktop Notifications
                            </button>

                            {{-- Test button --}}
                            <button id="notif-test-btn"
                                    onclick="sendTestNotification()"
                                    style="width:100%; padding:0.5rem; border-radius:0.5rem; border:1px solid #e5e7eb; font-size:0.8rem; font-weight:600; cursor:pointer; background:#f9fafb; color:#374151; transition:background 0.15s;"
                                    onmouseover="this.style.background='#f3f4f6'" onmouseout="this.style.background='#f9fafb'">
                                Send Test Notification
                            </button>

                            {{-- Info note --}}
                            <p style="font-size:0.7rem; color:#9ca3af; margin:0; line-height:1.4;">
                                Notifications appear while this tab is open. Allow browser permission when prompted.
                            </p>
                        </div>
                    </div>
                </div>
                @endif

                {{-- User info + logout --}}
                <span class="text-sm text-gray-300">{{ auth()->user()->name }}</span>
                <span class="px-2 py-1 text-xs rounded-full bg-blue-700">{{ auth()->user()->role }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="bg-red-600 hover:bg-red-700 px-3 py-2 rounded-md text-sm font-medium transition-colors">
                        Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</nav>

<script>
// Close menu when clicking outside
document.addEventListener('click', function(e) {
    const wrap = document.getElementById('notif-menu-wrap');
    if (wrap && !wrap.contains(e.target)) {
        const menu = document.getElementById('notif-menu');
        if (menu) menu.style.display = 'none';
    }
});

function toggleNotifMenu() {
    const menu = document.getElementById('notif-menu');
    if (!menu) return;
    menu.style.display = menu.style.display === 'none' ? 'block' : 'none';
    if (menu.style.display === 'block') updateNotifUI();
}

function updateNotifUI() {
    const perm = ('Notification' in window) ? Notification.permission : 'unsupported';
    const enabled = window._notifEnabled !== false;
    const label  = document.getElementById('notif-perm-label');
    const btn    = document.getElementById('notif-toggle-btn');
    const dot    = document.getElementById('notif-status-dot');

    if (!('Notification' in window)) {
        if (label) { label.textContent = 'Not supported'; label.style.color = '#ef4444'; }
        if (btn)   { btn.textContent = 'Not supported'; btn.style.background = '#9ca3af'; btn.disabled = true; }
        if (dot)   dot.style.background = '#9ca3af';
        return;
    }

    if (perm === 'granted' && enabled) {
        if (label) { label.textContent = 'Allowed ✓'; label.style.color = '#16a34a'; }
        if (btn)   { btn.textContent = 'Disable Notifications'; btn.style.background = '#dc2626'; }
        if (dot)   dot.style.background = '#22c55e';
    } else if (perm === 'denied') {
        if (label) { label.textContent = 'Blocked'; label.style.color = '#ef4444'; }
        if (btn)   { btn.textContent = 'Blocked by browser'; btn.style.background = '#9ca3af'; btn.disabled = true; }
        if (dot)   dot.style.background = '#ef4444';
    } else {
        if (label) { label.textContent = perm === 'default' ? 'Not set' : 'Disabled'; label.style.color = '#f59e0b'; }
        if (btn)   { btn.textContent = 'Enable Desktop Notifications'; btn.style.background = '#2563eb'; btn.disabled = false; }
        if (dot)   dot.style.background = '#9ca3af';
    }
}
</script>
