<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our Products | 7's Trading Ltd</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/Fav-icon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="our-products-page">
@include('partials.header')

<section class="py-5" style="margin-top: 100px;">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <h1 class="mb-0">Our Products</h1>
            <span class="text-muted">{{ $products->total() }} items</span>
        </div>

        <form method="GET" action="{{ route('our-products') }}" class="row g-2 mb-4">
            <div class="col-md-4">
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search product">
            </div>
            <div class="col-md-3">
                <select name="brand" class="form-select">
                    <option value="">All Brands</option>
                    @foreach($brands as $brand)
                        <option value="{{ $brand->slug }}" @selected(request('brand') === $brand->slug)>{{ $brand->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">All Categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button class="btn btn-brand" type="submit">Filter</button>
            </div>
        </form>

        <div class="row g-4">
            @forelse($products as $product)
                @php
                    $img = $product->image ? (str_starts_with($product->image, 'http') ? $product->image : asset($product->image)) : asset("assets/images/brands/7-'s-logo.png");
                    $viewDetailsParams = [
                        'product_id' => $product->id,
                        'brand' => $hasBrandSchema ? ($product->brandRelation->name ?? $product->brand ?? '') : ($product->brand ?? ''),
                        'title' => $product->name,
                        'img' => $product->image ?? '',
                        'type' => $product->category->name ?? 'HALF COOKED',
                        'description' => $product->description ?? '',
                        'packSize' => $product->pack_size ?? '500g',
                    ];

                    if ($canViewTradePrice) {
                        $viewDetailsParams['basePrice'] = (string) $product->price;
                    }
                @endphp
                <div class="col-sm-6 col-lg-3">
                    <div class="card h-100 border-0 shadow-sm">
                        <img src="{{ $img }}" class="card-img-top p-3" alt="{{ $product->name }}" style="height: 200px; object-fit: contain;">
                        <div class="card-body d-flex flex-column">
                            <div class="small text-muted mb-1">
                                {{ $hasBrandSchema ? ($product->brandRelation->name ?? $product->brand) : ($product->brand ?? '-') }}
                            </div>
                            <h6 class="mb-1">{{ $product->name }}</h6>
                            <div class="small text-muted mb-2">{{ $product->pack_size }}</div>
                            @if($canViewTradePrice)
                                <div class="fw-bold mb-3">£{{ number_format((float) $product->price, 2) }}</div>
                            @else
                                <div class="small text-muted mb-3">Trade Login to view price</div>
                            @endif
                            <div class="mt-auto d-flex gap-2 product-action-row">
                                <a href="{{ route('view-details', $viewDetailsParams) }}" class="btn btn-outline-dark w-100 product-action-btn product-view-btn">View</a>
                                <form method="POST" action="{{ route('cart.add-safe') }}" class="w-100 m-0">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="product_name" value="{{ $product->name }}">
                                    <input type="hidden" name="brand" value="{{ $hasBrandSchema ? ($product->brandRelation->name ?? $product->brand) : ($product->brand ?? '') }}">
                                    <input type="hidden" name="pack_size" value="{{ $product->pack_size }}">
                                    <input type="hidden" name="unit_price" value="{{ (float) $product->price }}">
                                    <input type="hidden" name="image" value="{{ $product->image ?? '' }}">
                                    <button type="submit" class="btn btn-brand w-100 product-action-btn product-add-btn">Add to Cart</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-warning mb-0">No products found for this filter.</div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </div>
</section>

<!-- ================= FOOTER ================= -->
@include('partials.footer')

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
