<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\UserCart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Throwable;

class QuoteRequestController extends Controller
{
    private const VAT_RATE = 0.20;

    public function store(Request $request): RedirectResponse
    {
        $items = collect($request->session()->get('cart', []))
            ->map(function (array $item): array {
                return [
                    'product_id' => $item['product_id'] ?? null,
                    'product_name' => $item['product_name'] ?? '',
                    'pack_size' => $item['pack_size'] ?? null,
                    'qty' => (int) ($item['qty'] ?? 1),
                    'unit_price' => (float) ($item['unit_price'] ?? 0),
                ];
            })
            ->values()
            ->all();

        if (! is_array($items) || count($items) === 0) {
            return back()->withErrors([
                'quote' => 'No items found to submit the request.',
            ]);
        }

        $order = DB::transaction(function () use ($items, $request) {
            $user = $request->user();

            $order = Order::create([
                'order_number' => 'WHQ-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
                'user_id' => $user->id,
                'customer_name' => $user->name,
                'customer_email' => $user->email,
                'customer_phone' => $user->phone,
                'status' => 'pending',
                'total_amount' => 0,
            ]);

            $subTotal = 0;

            foreach ($items as $item) {
                $name = isset($item['product_name']) ? trim((string) $item['product_name']) : '';
                $pack = isset($item['pack_size']) ? trim((string) $item['pack_size']) : null;
                $qty = max(1, (int) ($item['qty'] ?? 1));
                $unitPrice = (float) ($item['unit_price'] ?? 0);

                if ($name === '' || $unitPrice <= 0) {
                    continue;
                }

                $lineTotal = $unitPrice * $qty;
                $subTotal += $lineTotal;

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'] ?? null,
                    'product_name' => $name,
                    'pack_size' => $pack,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                    'line_total' => $lineTotal,
                ]);
            }

            if ($subTotal <= 0) {
                return null;
            }

            $vatAmount = $subTotal * self::VAT_RATE;
            $grandTotal = $subTotal + $vatAmount;

            $order->update(['total_amount' => $grandTotal]);

            return $order;
        });

        if (! $order) {
            return back()->withErrors([
                'quote' => 'Unable to submit request. Please check cart items and try again.',
            ]);
        }

        $request->session()->forget('cart');
        if ($request->user()) {
            try {
                if (Schema::hasTable('user_carts')) {
                    UserCart::query()->where('user_id', $request->user()->id)->update(['items' => []]);
                }
            } catch (Throwable $e) {
                report($e);
            }
        }

        return redirect('/add-to-cart')->with('status', 'Quote request submitted successfully. Order No: '.$order->order_number);
    }
}
