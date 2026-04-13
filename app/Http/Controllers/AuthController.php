<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\View\View;
use Throwable;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        try {
            if (Auth::guard('admin')->check() && Auth::guard('admin')->user()?->is_admin) {
                return redirect()->route('admin.dashboard');
            }
        } catch (Throwable $e) {
            report($e);
        }

        return view('admin.auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        try {
            $credentials = $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required', 'string'],
            ]);

            $admin = User::query()
                ->whereRaw('LOWER(email) = ?', [mb_strtolower(trim($credentials['email']))])
                ->where('is_admin', true)
                ->first();

            if (! $admin || ! $this->isValidPassword($admin, $credentials['password'])) {
                return back()->withErrors([
                    'email' => 'Invalid credentials.',
                ])->onlyInput('email');
            }

            Auth::guard('admin')->login($admin, $request->boolean('remember'));
            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors([
                'email' => 'Admin login is temporarily unavailable. Please try again shortly.',
            ])->onlyInput('email');
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }

    private function isValidPassword(User $admin, string $password): bool
    {
        $stored = (string) $admin->password;
        if (Hash::check($password, $stored)) {
            return true;
        }

        // One-time compatibility: if legacy plain text password exists, upgrade it to hash.
        if (hash_equals($stored, $password)) {
            $admin->forceFill(['password' => Hash::make($password)])->save();

            return true;
        }

        return false;
    }
}
