<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class CustomerAuthController extends Controller
{
    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'max:255'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $remember = $request->boolean('remember');

        if (! Auth::attempt([
            'email' => $data['email'],
            'password' => $data['password'],
        ], $remember)) {
            return back()->withErrors([
                'email' => 'User name or password is incorrect.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        if ($request->user()?->is_admin) {
            return redirect()->intended(route('admin.dashboard'))->with('status', 'Admin login successful.');
        }

        return redirect()->intended(route('trade.dashboard'))->with('status', 'User login successful.');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'trading_name' => ['nullable', 'string', 'max:255'],
            'company_registration_number' => ['nullable', 'string', 'max:255'],
            'vat_number' => ['nullable', 'string', 'max:255'],
            'company_type' => ['nullable', 'string', 'max:255'],
            'industry_type' => ['nullable', 'string', 'max:255'],
            'registered_office_address' => ['nullable', 'string', 'max:2000'],
            'trading_address' => ['nullable', 'string', 'max:2000'],
            'delivery_address' => ['nullable', 'string', 'max:2000'],
            'postcode' => ['nullable', 'string', 'max:30'],
            'country' => ['nullable', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'job_title' => ['nullable', 'string', 'max:255'],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'company_name' => $data['company_name'] ?? null,
            'trading_name' => $data['trading_name'] ?? null,
            'company_registration_number' => $data['company_registration_number'] ?? null,
            'vat_number' => $data['vat_number'] ?? null,
            'company_type' => $data['company_type'] ?? null,
            'industry_type' => $data['industry_type'] ?? null,
            'registered_office_address' => $data['registered_office_address'] ?? null,
            'trading_address' => $data['trading_address'] ?? null,
            'delivery_address' => $data['delivery_address'] ?? null,
            'postcode' => $data['postcode'] ?? null,
            'country' => $data['country'] ?? null,
            'phone' => $data['phone'] ?? null,
            'job_title' => $data['job_title'] ?? null,
            'is_admin' => false,
        ]);

        return redirect('/login')->with('status', 'Sign up successfully. Please login.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'Logged out successfully.');
    }
}
