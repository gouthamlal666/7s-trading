<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Throwable;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $pageWarning = null;
        $categories = collect();
        $brands = collect();
        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'category_id' => (string) $request->query('category_id', ''),
            'brand_id' => (string) $request->query('brand_id', ''),
        ];

        try {
            $categories = Category::query()->orderBy('name')->get(['id', 'name']);
            $brands = Brand::query()->orderBy('name')->get(['id', 'name']);

            $products = Product::query()
                ->with(['category', 'brandRelation'])
                ->when($filters['search'] !== '', function ($query) use ($filters): void {
                    $search = $filters['search'];

                    $query->where(function ($subQuery) use ($search): void {
                        $subQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('pack_size', 'like', "%{$search}%")
                            ->orWhere('brand', 'like', "%{$search}%")
                            ->orWhereHas('category', function ($categoryQuery) use ($search): void {
                                $categoryQuery->where('name', 'like', "%{$search}%");
                            })
                            ->orWhereHas('brandRelation', function ($brandQuery) use ($search): void {
                                $brandQuery->where('name', 'like', "%{$search}%");
                            });
                    });
                })
                ->when($filters['category_id'] !== '', function ($query) use ($filters): void {
                    $query->where('category_id', $filters['category_id']);
                })
                ->when($filters['brand_id'] !== '', function ($query) use ($filters): void {
                    $query->where('brand_id', $filters['brand_id']);
                })
                ->latest()
                ->paginate(15)
                ->withQueryString();
        } catch (Throwable $e) {
            report($e);
            $products = new LengthAwarePaginator(collect(), 0, 15);
            $pageWarning = 'Products are temporarily unavailable. Please verify database settings and try again.';
        }

        return view('admin.products.index', compact('products', 'pageWarning', 'categories', 'brands', 'filters'));
    }

    public function create(): View
    {
        $pageWarning = null;

        try {
            $categories = Category::where('is_active', true)->orderBy('name')->get();
            $brands = Brand::where('is_active', true)->orderBy('name')->get();
        } catch (Throwable $e) {
            report($e);
            $categories = collect();
            $brands = collect();
            $pageWarning = 'Category and brand data is temporarily unavailable. Please verify database settings and try again.';
        }

        return view('admin.products.create', compact('categories', 'brands', 'pageWarning'));
    }

    public function store(Request $request): RedirectResponse
    {
        try {
            $hasStockColumn = $this->ensureStockQuantityColumnExists();

            $data = $request->validate([
                'category_id' => ['required', 'exists:categories,id'],
                'brand_id' => ['required', 'exists:brands,id'],
                'name' => ['required', 'string', 'max:255'],
                'pack_size' => ['required', 'string', 'max:100'],
                'price' => ['required', 'numeric', 'min:0'],
                'stock_quantity' => $hasStockColumn ? ['nullable', 'integer', 'min:0'] : ['nullable'],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048'],
                'description' => ['nullable', 'string'],
                'is_active' => ['nullable', 'boolean'],
            ]);

            $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(5));
            $data['is_active'] = (bool) ($data['is_active'] ?? false);
            if ($hasStockColumn) {
                $data['stock_quantity'] = (int) ($data['stock_quantity'] ?? 0);
            } else {
                unset($data['stock_quantity']);
            }
            $data['brand'] = Brand::query()->find($data['brand_id'])?->name;
            $data['image'] = $this->handleImageUpload($request, null);

            Product::create($data);

            return redirect()->route('admin.products.index')->with('status', 'Product created successfully.');
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors([
                'product' => 'Unable to create product right now. Please verify database settings and try again.',
            ])->withInput();
        }
    }

    public function edit(Product $product): View
    {
        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $brands = Brand::where('is_active', true)->orderBy('name')->get();

        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        try {
            $hasStockColumn = $this->ensureStockQuantityColumnExists();

            $data = $request->validate([
                'category_id' => ['required', 'exists:categories,id'],
                'brand_id' => ['required', 'exists:brands,id'],
                'name' => ['required', 'string', 'max:255'],
                'pack_size' => ['required', 'string', 'max:100'],
                'price' => ['required', 'numeric', 'min:0'],
                'stock_quantity' => $hasStockColumn ? ['nullable', 'integer', 'min:0'] : ['nullable'],
                'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp,gif', 'max:2048'],
                'description' => ['nullable', 'string'],
                'is_active' => ['nullable', 'boolean'],
            ]);

            if ($product->name !== $data['name']) {
                $data['slug'] = Str::slug($data['name']).'-'.Str::lower(Str::random(5));
            }

            $data['is_active'] = (bool) ($data['is_active'] ?? false);
            if ($hasStockColumn) {
                $data['stock_quantity'] = (int) ($data['stock_quantity'] ?? 0);
            } else {
                unset($data['stock_quantity']);
            }
            $data['brand'] = Brand::query()->find($data['brand_id'])?->name;
            $data['image'] = $this->handleImageUpload($request, $product->image);

            $product->update($data);

            return redirect()->route('admin.products.index')->with('status', 'Product updated successfully.');
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors([
                'product' => 'Unable to update product right now. Please verify database settings and try again.',
            ])->withInput();
        }
    }

    public function destroy(Product $product): RedirectResponse
    {
        try {
            $product->delete();

            return redirect()->route('admin.products.index')->with('status', 'Product deleted successfully.');
        } catch (Throwable $e) {
            report($e);

            return back()->withErrors([
                'product' => 'Unable to delete product right now. Please verify database settings and try again.',
            ]);
        }
    }

    private function handleImageUpload(Request $request, ?string $currentImage): ?string
    {
        if (! $request->hasFile('image')) {
            return $currentImage;
        }

        $file = $request->file('image');
        $destination = public_path('assets/images/products');
        if (! is_dir($destination)) {
            mkdir($destination, 0755, true);
        }

        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME))
            . '-' . time()
            . '.' . $file->getClientOriginalExtension();
        $file->move($destination, $filename);

        if ($currentImage && str_starts_with($currentImage, 'assets/images/products/')) {
            $oldFile = public_path($currentImage);
            if (file_exists($oldFile)) {
                @unlink($oldFile);
            }
        }

        return 'assets/images/products/' . $filename;
    }

    private function hasStockQuantityColumn(): bool
    {
        try {
            return Schema::hasColumn('products', 'stock_quantity');
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }

    private function ensureStockQuantityColumnExists(): bool
    {
        if ($this->hasStockQuantityColumn()) {
            return true;
        }

        try {
            Schema::table('products', function (Blueprint $table): void {
                if (! Schema::hasColumn('products', 'stock_quantity')) {
                    $table->unsignedInteger('stock_quantity')->default(0)->after('price');
                }
            });
        } catch (Throwable $e) {
            report($e);

            return false;
        }

        return $this->hasStockQuantityColumn();
    }
}
