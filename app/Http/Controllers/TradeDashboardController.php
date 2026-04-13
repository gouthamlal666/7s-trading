<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class TradeDashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ((bool) $user->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        $orders = collect();
        $recentOrders = collect();
        $statusCounts = collect();
        $notifications = collect();
        $dashboardWarning = null;

        try {
            $orders = Order::query()
                ->where('user_id', $user->id)
                ->withCount('items')
                ->withSum('items as subtotal_amount', 'line_total')
                ->latest()
                ->get();

            $recentOrders = $orders->take(5)->values();
            $statusCounts = collect(['pending', 'approved', 'processing', 'completed', 'cancelled'])
                ->mapWithKeys(fn (string $status): array => [$status => $orders->where('status', $status)->count()]);

            $notifications = $this->buildNotifications($user->name ?? 'there', $orders);
        } catch (Throwable $e) {
            report($e);
            $dashboardWarning = 'Your dashboard data is temporarily unavailable. Please try again shortly.';
        }

        $activeStatuses = ['pending', 'approved', 'processing'];
        $stats = [
            'total_orders' => $orders->count(),
            'active_orders' => $orders->whereIn('status', $activeStatuses)->count(),
            'total_spend' => $orders->sum(fn (Order $order): float => $order->grandTotalAmount()),
            'notifications' => $notifications->count(),
        ];

        return view('pages.trade-dashboard', compact(
            'user',
            'stats',
            'recentOrders',
            'statusCounts',
            'notifications',
            'dashboardWarning'
        ));
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ((bool) $user->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        $data = $request->validateWithBag('profileUpdate', [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'company_name' => ['nullable', 'string', 'max:255'],
            'trading_name' => ['nullable', 'string', 'max:255'],
            'job_title' => ['nullable', 'string', 'max:255'],
            'trading_address' => ['nullable', 'string', 'max:2000'],
            'postcode' => ['nullable', 'string', 'max:30'],
            'country' => ['nullable', 'string', 'max:255'],
            'vat_number' => ['nullable', 'string', 'max:255'],
        ]);

        $user->update($data);

        return redirect()->route('trade.dashboard')->with('status', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if ((bool) $user->is_admin) {
            return redirect()->route('admin.dashboard');
        }

        $data = $request->validateWithBag('passwordUpdate', [
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($data['current_password'], (string) $user->password)) {
            return back()->withErrors([
                'current_password' => 'Your current password is incorrect.',
            ], 'passwordUpdate');
        }

        if (Hash::check($data['password'], (string) $user->password)) {
            return back()->withErrors([
                'password' => 'Please choose a new password different from the current one.',
            ], 'passwordUpdate');
        }

        $user->forceFill([
            'password' => Hash::make($data['password']),
        ])->save();

        return redirect()->route('trade.dashboard')->with('status', 'Password updated successfully.');
    }

    private function buildNotifications(string $userName, Collection $orders): Collection
    {
        $notifications = collect();
        $activeOrders = $orders->whereIn('status', ['pending', 'approved', 'processing'])->count();

        $notifications->push([
            'title' => 'Welcome back, '.$userName,
            'body' => 'Your trade dashboard keeps your wholesale orders, profile details, and support links in one place.',
            'meta' => 'Account overview',
            'tone' => 'primary',
            'icon' => 'bi-stars',
        ]);

        if ($activeOrders > 0) {
            $notifications->push([
                'title' => $activeOrders.' order'.($activeOrders === 1 ? '' : 's').' currently active',
                'body' => 'We are tracking your pending and in-progress requests so you can follow up quickly when needed.',
                'meta' => 'Order activity',
                'tone' => 'warning',
                'icon' => 'bi-hourglass-split',
            ]);
        } else {
            $notifications->push([
                'title' => 'No active orders right now',
                'body' => 'Browse the latest products and send a new quote request whenever you are ready.',
                'meta' => 'Fresh start',
                'tone' => 'success',
                'icon' => 'bi-check-circle',
            ]);
        }

        foreach ($orders->take(3) as $order) {
            $notifications->push([
                'title' => 'Order '.$order->order_number,
                'body' => 'Current status: '.ucfirst((string) $order->status).'. Total: GBP '.number_format($order->grandTotalAmount(), 2).'.',
                'meta' => optional($order->created_at)->format('d M Y'),
                'tone' => $this->notificationTone((string) $order->status),
                'icon' => $this->notificationIcon((string) $order->status),
            ]);
        }

        return $notifications->take(4)->values();
    }

    private function notificationTone(string $status): string
    {
        return match ($status) {
            'completed' => 'success',
            'cancelled' => 'danger',
            'approved', 'processing' => 'primary',
            default => 'warning',
        };
    }

    private function notificationIcon(string $status): string
    {
        return match ($status) {
            'completed' => 'bi-patch-check',
            'cancelled' => 'bi-x-circle',
            'approved' => 'bi-shield-check',
            'processing' => 'bi-truck',
            default => 'bi-clock-history',
        };
    }
}
