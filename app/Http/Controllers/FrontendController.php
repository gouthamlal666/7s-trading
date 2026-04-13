<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use App\Models\UserCart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Throwable;

class FrontendController extends Controller
{
    public function index(): View
    {
        $homeProductGroups = collect();

        try {
            $brandSpecs = [
                ['slug' => 'thekkans', 'needles' => ['thekkans'], 'label' => 'Thekkans', 'badge' => 'red', 'url' => '/thekkans'],
                ['slug' => 'brahmins', 'needles' => ['brahmins'], 'label' => 'Brahmins', 'badge' => 'green', 'url' => '/brahmins'],
                ['slug' => 'marias', 'needles' => ['marias', "maria's", 'maria'], 'label' => 'Maria’s', 'badge' => 'yellow', 'url' => '/marias'],
                ['slug' => 'vishnubhavan', 'needles' => ['vishnu bhavan', 'vishnubhavan', 'vishnu-bhavan'], 'label' => 'Vishnu Bhavan', 'badge' => 'light-green', 'url' => '/vishnubhavan'],
            ];

            $brandIdBySlug = [];
            if (Schema::hasTable('brands')) {
                $brandIdBySlug = Brand::query()
                    ->whereIn('slug', collect($brandSpecs)->pluck('slug')->all())
                    ->pluck('id', 'slug')
                    ->all();
            }

            foreach ($brandSpecs as $spec) {
                $brandId = $brandIdBySlug[$spec['slug']] ?? null;
                $products = Product::query()
                    ->with(['category', 'brandRelation'])
                    ->where('is_active', true)
                    ->where(function ($query) use ($brandId, $spec): void {
                        if ($brandId) {
                            $query->where('brand_id', $brandId);
                        }

                        foreach ($spec['needles'] as $needle) {
                            $query->orWhereRaw('LOWER(COALESCE(brand, "")) LIKE ?', ['%'.Str::lower($needle).'%']);
                        }
                    })
                    ->oldest('id')
                    ->limit(4)
                    ->get()
                    ->map(function (Product $product) use ($spec): array {
                        return [
                            'id' => $product->id,
                            'name' => $product->name,
                            'brand_label' => $spec['label'],
                            'badge_class' => $spec['badge'],
                            'brand_url' => $spec['url'],
                            'price' => (float) $product->price,
                            'pack_size' => $product->pack_size ?? '',
                            'image' => $product->image ? (str_starts_with($product->image, 'http') ? $product->image : asset($product->image)) : asset("assets/images/brands/7-'s-logo.png"),
                            'category' => $product->category?->name ?? 'Product',
                            'description' => (string) ($product->description ?? ''),
                            'brand_name_for_view' => $product->brandRelation?->name ?? $product->brand ?? $spec['label'],
                        ];
                    })
                    ->values();

                if ($products->isEmpty()) {
                    continue;
                }

                $homeProductGroups->push([
                    'label' => $spec['label'],
                    'badge' => $spec['badge'],
                    'url' => $spec['url'],
                    'products' => $products,
                ]);
            }
        } catch (Throwable $e) {
            report($e);
        }

        return view('pages.index', compact('homeProductGroups'));
    }

    public function login(): View
    {
        return view('pages.login');
    }

    public function signup(): View
    {
        return view('pages.sign-up');
    }

    public function addToCart(Request $request): View
    {
        $sessionCart = $request->session()->get('cart', []);
        if (! is_array($sessionCart)) {
            $sessionCart = [];
        }

        if ($request->user()) {
            try {
                if (Schema::hasTable('user_carts')) {
                    $userCart = UserCart::query()->firstOrNew(['user_id' => $request->user()->id]);
                    $dbCart = is_array($userCart->items) ? $userCart->items : [];

                    if (count($sessionCart) > 0) {
                        $merged = $this->mergeCarts($dbCart, $sessionCart);
                        $userCart->items = $merged;
                        $userCart->save();
                        $sessionCart = $merged;
                    } else {
                        $sessionCart = $this->normalizeCart($dbCart);
                        $request->session()->put('cart', $sessionCart);
                    }
                }
            } catch (Throwable $e) {
                report($e);
            }
        }

        $cartItems = collect($sessionCart)
            ->map(function (array $item, string $key): array {
                $item['cart_key'] = $item['cart_key'] ?? $key;
                return $item;
            })
            ->values();
        $subTotal = $cartItems->sum(fn ($item) => ((float) ($item['unit_price'] ?? 0)) * ((int) ($item['qty'] ?? 1)));
        $vatAmount = $subTotal * 0.20;
        $grandTotal = $subTotal + $vatAmount;

        return view('pages.add-to-cart', [
            'cartItems' => $cartItems,
            'subTotal' => $subTotal,
            'vatAmount' => $vatAmount,
            'grandTotal' => $grandTotal,
        ]);
    }

    public function ourProducts(Request $request): View
    {
        try {
            $hasBrandSchema = Schema::hasTable('brands') && Schema::hasColumn('products', 'brand_id');

            $productsQuery = Product::query()
                ->with(['category'])
                ->where('is_active', true);

            if ($hasBrandSchema) {
                $productsQuery->with('brandRelation');
            }

            if ($hasBrandSchema && $request->filled('brand')) {
                $brandSlug = (string) $request->input('brand');
                $productsQuery->whereHas('brandRelation', function ($query) use ($brandSlug): void {
                    $query->where('slug', $brandSlug);
                });
            }

            if ($request->filled('category')) {
                $categorySlug = (string) $request->input('category');
                $productsQuery->whereHas('category', function ($query) use ($categorySlug): void {
                    $query->where('slug', $categorySlug);
                });
            }

            if ($request->filled('q')) {
                $search = trim((string) $request->input('q'));
                $productsQuery->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('pack_size', 'like', "%{$search}%");
                });
            }

            $products = $productsQuery->latest()->paginate(40)->withQueryString();
            $brands = $hasBrandSchema
                ? Brand::query()->where('is_active', true)->orderBy('name')->get()
                : collect();
            $categories = Category::query()->where('is_active', true)->orderBy('name')->get();

            return view('pages.our-products-dynamic', compact('products', 'brands', 'categories', 'hasBrandSchema'));
        } catch (Throwable $e) {
            report($e);

            return view('pages.our-products');
        }
    }

    public function viewDetails(Request $request): View
    {
        $requestedProductId = $request->query('product_id');
        $requestedTitle = trim((string) $request->query('title', 'Catering Poratta'));
        $requestedBrand = trim((string) $request->query('brand', 'Thekkans'));
        $requestedImage = trim((string) $request->query('img', "assets/images/brands/7-'s-logo.png"));
        $requestedType = trim((string) $request->query('type', 'HALF COOKED'));
        $requestedPackSize = trim((string) $request->query('packSize', '500g'));

        $rawBasePrice = preg_replace('/[^0-9.]/', '', (string) $request->query('basePrice', '11.88'));
        $requestedBasePrice = is_numeric($rawBasePrice) ? (float) $rawBasePrice : 11.88;

        $product = null;

        try {
            $query = Product::query()->with(['category', 'brandRelation']);

            if (is_numeric($requestedProductId)) {
                $product = $query->find((int) $requestedProductId);
            }

            if (! $product && $requestedTitle !== '') {
                $fallbackQuery = Product::query()->with(['category', 'brandRelation'])
                    ->whereRaw('LOWER(name) = ?', [Str::lower($requestedTitle)]);

                if ($requestedBrand !== '') {
                    $fallbackQuery->where(function ($builder) use ($requestedBrand): void {
                        $builder->whereRaw('LOWER(brand) = ?', [Str::lower($requestedBrand)])
                            ->orWhereHas('brandRelation', function ($brandQuery) use ($requestedBrand): void {
                                $brandQuery->whereRaw('LOWER(name) = ?', [Str::lower($requestedBrand)]);
                            });
                    });
                }

                $product = $fallbackQuery->first();
            }
        } catch (Throwable $e) {
            report($e);
        }

        $details = [
            'product_id' => $product?->id,
            'title' => $product?->name ?? $requestedTitle,
            'brand' => $product?->brandRelation?->name ?? $product?->brand ?? $requestedBrand,
            'img' => $product?->image ?? $requestedImage,
            'type' => $product?->category?->name ? Str::upper($product->category->name) : $requestedType,
            'pack_size' => $product?->pack_size ?? $requestedPackSize,
            'base_price' => (float) ($product?->price ?? $requestedBasePrice),
            'description' => trim((string) ($product?->description ?? '')) !== ''
                ? (string) $product->description
                : 'Premium quality frozen porottas crafted for consistent taste and texture. Soft, flaky layers with authentic South Indian flavour.',
            'stock_quantity' => (int) ($product?->stock_quantity ?? 0),
        ];

        return view('pages.view-details', compact('details'));
    }

    public function brandProducts(string $brandSlug): View|RedirectResponse
    {
        try {
            $hasBrandSchema = Schema::hasTable('brands') && Schema::hasColumn('products', 'brand_id');
            if (! $hasBrandSchema) {
                return $this->legacyBrandPage($brandSlug);
            }

            $slugAliases = [
                'vishnubhavan' => ['vishnubhavan', 'vishnu-bhavan'],
                'vishnu-bhavan' => ['vishnu-bhavan', 'vishnubhavan'],
                'brahmins' => ['brahmins'],
                'thekkans' => ['thekkans'],
                'marias' => ['marias'],
            ];

            $possibleSlugs = $slugAliases[$brandSlug] ?? [$brandSlug];

            $brand = Brand::query()
                ->whereIn('slug', $possibleSlugs)
                ->where('is_active', true)
                ->first();

            if (! $brand && in_array($brandSlug, ['brahmins', 'vishnubhavan', 'vishnu-bhavan', 'thekkans', 'marias'], true)) {
                $defaultNames = [
                    'brahmins' => 'Brahmins',
                    'vishnubhavan' => 'Vishnu Bhavan',
                    'vishnu-bhavan' => 'Vishnu Bhavan',
                    'thekkans' => 'Thekkans',
                    'marias' => 'Marias',
                ];

                $canonicalSlug = $brandSlug === 'vishnu-bhavan' ? 'vishnubhavan' : $brandSlug;

                $brand = Brand::query()->create([
                    'name' => $defaultNames[$brandSlug] ?? ucfirst(str_replace('-', ' ', $brandSlug)),
                    'slug' => $canonicalSlug,
                    'description' => null,
                    'is_active' => true,
                ]);
            }

            abort_unless($brand, 404);

            $products = Product::query()
                ->with('category')
                ->where('is_active', true)
                ->where('brand_id', $brand->id)
                ->latest()
                ->paginate(40)
                ->withQueryString();

            return view('pages.brand-products', compact('brand', 'products'));
        } catch (Throwable $e) {
            report($e);

            return $this->legacyBrandPage($brandSlug);
        }
    }

    public function otherBrands(): View
    {
        $coreBrandSlugs = ['thekkans', 'brahmins', 'marias', 'vishnubhavan', 'vishnu-bhavan'];

        try {
            if (! Schema::hasTable('brands')) {
                return view('pages.other-brands', ['otherBrands' => collect()]);
            }

            $otherBrands = Brand::query()
                ->where('is_active', true)
                ->whereNotNull('slug')
                ->whereNotIn('slug', $coreBrandSlugs)
                ->withCount([
                    'products as active_products_count' => fn ($query) => $query->where('is_active', true),
                ])
                ->orderBy('name')
                ->get();

            return view('pages.other-brands', compact('otherBrands'));
        } catch (Throwable $e) {
            report($e);

            return view('pages.other-brands', ['otherBrands' => collect()]);
        }
    }

    private function legacyBrandPage(string $brandSlug): View|RedirectResponse
    {
        $map = [
            'thekkans' => 'pages.thekkans',
            'brahmins' => 'pages.brahmins',
            'marias' => 'pages.marias',
            'vishnubhavan' => 'pages.vishnubhavan',
            'vishnu-bhavan' => 'pages.vishnubhavan',
        ];

        if (isset($map[$brandSlug])) {
            return view($map[$brandSlug]);
        }

        return redirect('/our-products');
    }

    public function page(string $page): View
    {
        $allowed = [
            'aboutus',
            'contactus',
            'privacy-policy',
            'terms-and-condition',
        ];

        abort_unless(in_array($page, $allowed, true), 404);

        return view("pages.{$page}");
    }

    public function submitContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['nullable', 'string', 'max:100'],
            'email' => ['required', 'email:rfc,dns', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'message' => ['required', 'string', 'max:3000'],
        ]);

        $fullName = trim(($validated['first_name'] ?? '').' '.($validated['last_name'] ?? ''));
        $subject = "Website Contact: {$fullName}";
        $body = implode("\n", [
            "Name: {$fullName}",
            "Email: {$validated['email']}",
            "Phone: {$validated['phone']}",
            '',
            'Message:',
            (string) $validated['message'],
        ]);

        try {
            Mail::raw($body, function ($message) use ($subject, $validated, $fullName): void {
                $message->to('sales@7strading.co.uk')
                    ->replyTo($validated['email'], $fullName)
                    ->subject($subject);
            });

            return redirect('/contactus')->with('contact_success', 'Your message has been sent successfully. Our team will contact you soon.');
        } catch (Throwable $e) {
            report($e);

            return redirect('/contactus')
                ->withInput()
                ->with('contact_error', 'Unable to send your message right now. Please try again in a few minutes.');
        }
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
}
