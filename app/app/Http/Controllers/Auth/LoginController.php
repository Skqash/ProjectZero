<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $credentials = $request->only('username', 'password');

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()->withErrors([
                'username' => 'Invalid username or password.',
            ])->withInput($request->only('username'));
        }

        $user = Auth::user();

        if (!$user->is_active) {
            Auth::logout();
            return back()->withErrors([
                'username' => 'Your account has been deactivated.',
            ]);
        }

        // Update last login
        $user->update(['last_login_at' => now()]);

        // Log the activity
        \DB::table('activity_logs')->insert([
            'user_id'     => $user->id,
            'action'      => 'auth.login',
            'description' => "User {$user->username} logged in",
            'ip_address'  => $request->ip(),
            'user_agent'  => $request->userAgent(),
            'station_id'  => $user->station_id,
            'created_at'  => now(),
        ]);

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'));
    }

    public function logout(Request $request)
    {
        $user = Auth::user();

        if ($user) {
            \DB::table('activity_logs')->insert([
                'user_id'     => $user->id,
                'action'      => 'auth.logout',
                'description' => "User {$user->username} logged out",
                'ip_address'  => $request->ip(),
                'user_agent'  => $request->userAgent(),
                'station_id'  => $user->station_id,
                'created_at'  => now(),
            ]);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
