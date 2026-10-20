<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\AdminLoginEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        return view('auth.login');
    }

    /**
     * Handle a login request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = \App\Models\User::where('username', $credentials['username'])->first();

        if (!$user) {
            return back()->withErrors([
                'username' => 'The provided credentials do not match our records.',
            ])->onlyInput('username');
        }

        if (!$user->is_active) {
            return back()->withErrors([
                'username' => 'This account has been deactivated.',
            ])->onlyInput('username');
        }

        // Check password (supports both bcrypt and legacy salted passwords)
        if (Hash::check($credentials['password'], $user->password_hash)) {
            Auth::login($user);
            $request->session()->regenerate();
            $this->recordLoginEvent($user, $request);
            return redirect()->intended(route('dashboard'));
        }

        // Legacy SHA-256 salt check (if password_salt is not empty)
        if (!empty($user->password_salt)) {
            $legacyHash = hash('sha256', $credentials['password'] . $user->password_salt);
            if ($legacyHash === $user->password_hash) {
                // Migrate to bcrypt
                $user->password_hash = Hash::make($credentials['password']);
                $user->password_salt = '';
                $user->save();

                Auth::login($user);
                $request->session()->regenerate();
                $this->recordLoginEvent($user, $request);
                return redirect()->intended(route('dashboard'));
            }
        }

        return back()->withErrors([
            'username' => 'The provided credentials do not match our records.',
        ])->onlyInput('username');
    }

    /**
     * Handle a logout request.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /**
     * Record a successful admin login event for desktop notification polling.
     * Only records users with Admin or Technician roles (not Viewer).
     */
    private function recordLoginEvent(\App\Models\User $user, Request $request): void
    {
        // Only notify for Admin and Technician logins — not Viewers
        if (!in_array($user->role, ['Admin', 'Technician'])) {
            return;
        }

        AdminLoginEvent::create([
            'user_id'    => $user->id,
            'admin_name' => $user->name,
            'role'       => $user->role,
            'ip_address' => $request->ip(),
        ]);

        // Keep the table lean — prune records older than 24 hours
        AdminLoginEvent::where('occurred_at', '<', now()->subHours(24))->delete();
    }
}
