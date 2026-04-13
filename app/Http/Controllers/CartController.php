<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\UserCart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Throwable;

class CartController extends Controller
{
    public function add(Request $request, Product $product): RedirectResponse
    {
        $cart = $this->loadCart($request);

        if (! $product->is_active) {
            return back()->withErrors(['cart' => 'This product is not available right now.']);
        }
        $key = (string) $product->id;

        if (isset($cart[$key])) {
            $cart[$key]['qty'] = (int) $cart[$key]['qty'] + 1;
            $cart[$key]['cart_key'] = $key;
        } else {
            $cart[$key] = [
                'cart_key' => $key,
                'product_id' => $product->id,
                'product_name' => $product->name,
                'brand' => $product->brandRelation->name ?? $product->brand,
                'pack_size' => $product->pack_size,
                'unit_price' => (float) $product->price,
                'qty' => 1,
                'image' => $product->image,
            ];
        }

        $this->storeCart($request, $cart);

        return redirect('/add-to-cart')->with('status', "{$product->name} added to cart.");
    }

    public function addSafe(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['nullable', 'integer', 'min:1'],
            'product_name' => ['nullable', 'string', 'max:255'],
            'brand' => ['nullable', 'string', 'max:255'],
            'pack_size' => ['nullable', 'string', 'max:100'],
            'unit_price' => ['nullable', 'numeric', 'min:0'],
            'qty' => ['nullable', 'integer', 'min:1', 'max:999'],
            'image' => ['nullable', 'string', 'max:2048'],
        ]);

        $payload = [
            'product_id' => $validated['product_id'] ?? null,
            'product_name' => (string) ($validated['product_name'] ?? ''),
            'brand' => (string) ($validated['brand'] ?? ''),
            'pack_size' => (string) ($validated['pack_size'] ?? ''),
            'unit_price' => $validated['unit_price'] ?? null,
            'qty' => $validated['qty'] ?? 1,
            'image' => (string) ($validated['image'] ?? ''),
        ];

        $productId = is_numeric($payload['product_id']) ? (int) $payload['product_id'] : null;
        $addQty = min(999, max(1, (int) $payload['qty']));
        $unitPrice = is_numeric($payload['unit_price']) ? (float) $payload['unit_price'] : null;

        $cart = $this->loadCart($request);
        $key = $productId ? (string) $productId : md5($payload['product_name'].'|'.$payload['pack_size'].'|'.(string) ($unitPrice ?? 0));

        // Try filling missing fields from DB when product id is present.
        if ($productId) {
            try {
                $product = Product::query()->with('brandRelation')->find($productId);
                if ($product && $product->is_active) {
                    $payload['product_name'] = $payload['product_name'] !== '' ? $payload['product_name'] : $product->name;
                    $payload['brand'] = $payload['brand'] !== '' ? $payload['brand'] : ($product->brandRelation->name ?? $product->brand ?? '');
                    $payload['pack_size'] = $payload['pack_size'] !== '' ? $payload['pack_size'] : (string) $product->pack_size;
                    $unitPrice = $unitPrice !== null && $unitPrice > 0 ? $unitPrice : (float) $product->price;
                    $payload['image'] = $payload['image'] !== '' ? $payload['image'] : (string) ($product->image ?? '');
                }
            } catch (Throwable $e) {
                report($e);
            }
        }

        if ($payload['product_name'] === '' || $unitPrice === null || $unitPrice <= 0) {
            return back()->withErrors(['cart' => 'Unable to add this product right now. Please try again.']);
        }

        if (isset($cart[$key])) {
            $cart[$key]['qty'] = (int) $cart[$key]['qty'] + $addQty;
            $cart[$key]['cart_key'] = $key;
        } else {
            $cart[$key] = [
                'cart_key' => $key,
                'product_id' => $productId,
                'product_name' => $payload['product_name'],
                'brand' => $payload['brand'] !== '' ? $payload['brand'] : null,
                'pack_size' => $payload['pack_size'] !== '' ? $payload['pack_size'] : null,
                'unit_price' => $unitPrice,
                'qty' => $addQty,
                'image' => $payload['image'] !== '' ? $payload['image'] : null,
            ];
        }

        $this->storeCart($request, $cart);

        return redirect('/add-to-cart')->with('status', ($payload['product_name'] ?? 'Item').' added to cart.');
    }

    public function remove(Request $request, Product $product): RedirectResponse
    {
        $cart = $this->loadCart($request);
        unset($cart[(string) $product->id]);
        $this->storeCart($request, $cart);

        return redirect('/add-to-cart')->with('status', 'Item removed from cart.');
    }

    public function removeSafe(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'cart_key' => ['required', 'string', 'max:255'],
        ]);

        $cart = $this->loadCart($request);
        unset($cart[$data['cart_key']]);
        $this->storeCart($request, $cart);

        return redirect('/add-to-cart')->with('status', 'Item removed from cart.');
    }

    private function loadCart(Request $request): array
    {
        $sessionCart = $request->session()->get('cart', []);
        if (! is_array($sessionCart)) {
            $sessionCart = [];
        }

        if (! $request->user() || ! $this->canPersistCart()) {
            return $this->normalizeCart($sessionCart);
        }

        try {
            $userCart = UserCart::query()->firstOrNew(['user_id' => $request->user()->id]);
            $dbCart = is_array($userCart->items) ? $userCart->items : [];

            if (count($sessionCart) > 0) {
                $merged = $this->mergeCarts($dbCart, $sessionCart);
                $this->storeCartRecord($userCart, $merged);

                return $this->normalizeCart($merged);
            }

            $normalizedDb = $this->normalizeCart($dbCart);
            $request->session()->put('cart', $normalizedDb);

            return $normalizedDb;
        } catch (Throwable $e) {
            report($e);

            return $this->normalizeCart($sessionCart);
        }
    }

    private function storeCart(Request $request, array $cart): void
    {
        $normalized = $this->normalizeCart($cart);
        $request->session()->put('cart', $normalized);

        if ($request->user() && $this->canPersistCart()) {
            try {
                $userCart = UserCart::query()->firstOrNew(['user_id' => $request->user()->id]);
                $this->storeCartRecord($userCart, $normalized);
            } catch (Throwable $e) {
                report($e);
            }
        }
    }

    private function storeCartRecord(UserCart $userCart, array $cart): void
    {
        $userCart->items = $this->normalizeCart($cart);
        $userCart->save();
    }

    private function mergeCarts(array $base, array $incoming): array
    {
        $base = $this->normalizeCart($base);
        $incoming = $this->normalizeCart($incoming);

        foreach ($incoming as $key => $item) {
            if (isset($base[$key])) {
                $base[$key]['qty'] = (int) ($base[$key]['qty'] ?? 1) + (int) ($item['qty'] ?? 1);
                continue;
            }

            $base[$key] = $item;
        }

        return $this->normalizeCart($base);
    }

    private function normalizeCart(array $cart): array
    {
        $normalized = [];

        foreach ($cart as $key => $item) {
            if (! is_array($item)) {
                continue;
            }

            $cartKey = is_string($key) && $key !== '' ? $key : (string) ($item['cart_key'] ?? '');
            if ($cartKey === '') {
                $cartKey = md5((string) ($item['product_name'] ?? '').'|'.(string) ($item['pack_size'] ?? '').'|'.(string) ($item['unit_price'] ?? '0'));
            }

            $item['cart_key'] = $cartKey;
            $item['qty'] = max(1, (int) ($item['qty'] ?? 1));
            $item['unit_price'] = (float) ($item['unit_price'] ?? 0);

            $normalized[$cartKey] = $item;
        }

        return $normalized;
    }

    private function canPersistCart(): bool
    {
        try {
            return Schema::hasTable('user_carts');
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }
}
