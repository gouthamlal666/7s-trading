<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Throwable;

class OrderController extends Controller
{
    public function index(): View
    {
        $pageWarning = null;

        try {
            $orders = Order::query()
                ->withCount('items')
                ->withSum('items as subtotal_amount', 'line_total')
                ->latest()
                ->paginate(20);
        } catch (Throwable $e) {
            report($e);
            $orders = new LengthAwarePaginator(collect(), 0, 20);
            $pageWarning = 'Orders are temporarily unavailable. Please verify database settings and try again.';
        }

        return view('admin.orders.index', compact('orders', 'pageWarning'));
    }

    public function show(Order $order): View
    {
        try {
            $order->load('items');

            return view('admin.orders.show', compact('order'));
        } catch (Throwable $e) {
            report($e);

            return redirect()->route('admin.orders.index')->withErrors([
                'order' => 'Unable to load order details right now. Please verify database settings and try again.',
            ]);
        }
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        try {
            $data = $request->validate([
                'status' => ['required', 'in:pending,approved,processing,completed,cancelled'],
            ]);

            $order->update($data);

            return back()->with('status', 'Order status updated.');
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors([
                'order' => 'Unable to update order status right now. Please verify database settings and try again.',
            ]);
        }
    }

    public function destroy(Order $order): RedirectResponse
    {
        try {
            DB::transaction(function () use ($order): void {
                $order->items()->delete();
                $order->delete();
            });

            return redirect()->route('admin.orders.index')->with('status', 'Order deleted successfully.');
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors([
                'order' => 'Unable to delete order right now. Please verify database settings and try again.',
            ]);
        }
    }
}
