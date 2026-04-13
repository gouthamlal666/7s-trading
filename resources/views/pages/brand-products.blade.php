<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $brand->name }} Products | 7's Trading Ltd</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/Fav-icon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <style>
        .thekkans-page .tk-products-section .product-action-row {
            align-items: stretch;
        }

        .thekkans-page .tk-products-section .product-action-btn {
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: 600;
            line-height: 1;
            white-space: nowrap;
            padding: 0 12px;
        }

        .thekkans-page .tk-products-section .product-view-btn {
            border-color: #2b2d35;
            color: #1f2129;
            background: #fff;
        }

        .thekkans-page .tk-products-section .product-view-btn:hover {
            background: #f3f4f6;
            color: #1f2129;
        }

        .thekkans-page .tk-products-section .product-add-btn {
            color: #fff;
        }

        @media (max-width: 991px) {
            .thekkans-page .tk-products-section .product-action-btn {
                height: 48px;
                font-size: 18px;
                border-radius: 10px;
            }
        }

        @media (max-width: 767px) {
            .thekkans-page .tk-products-section .product-action-btn {
                height: 42px;
                font-size: 14px;
                border-radius: 8px;
            }
        }
    </style>
</head>
@php
    $brandKey = strtolower(str_replace('-', '', (string) ($brand->slug ?? '')));
    $heroMap = [
        'thekkans' => [
            'pageClass' => 'brand-thekkans',
            'logo' => 'assets/images/brands/brand1.png',
            'title' => 'Our Brand - Thekkans',
            'paragraphs' => [
                "Proudly owned and managed by 7's Trading Limited, Thekkans represents the true taste of South India. From aromatic spice blends and flavour-rich curry powders to frozen delicacies and ready-to-cook items, Thekkans offers a complete range crafted for homes and restaurants.",
                'Our range includes authentic non-vegetarian products and frozen dishes made with time-honoured recipes and carefully selected ingredients, ensuring every bite delivers a memorable taste of Kerala.',
            ],
        ],
        'brahmins' => [
            'pageClass' => 'brand-brahmins',
            'logo' => 'assets/images/brands/brand2.png',
            'title' => 'Our Partner Brands - Brahmins',
            'paragraphs' => [
                'Renowned for its purely vegetarian promise, Brahmins brings a wide range of traditional vegetarian food products, masalas, and essentials that define purity and quality.',
            ],
        ],
        'marias' => [
            'pageClass' => 'brand-marias',
            'logo' => 'assets/images/brands/brand3.png',
            'title' => "Our Partner Brands - Maria's",
            'paragraphs' => [
                "Bringing over 25 years of experience in crafting authentic Kerala flavors, Maria's offers premium-quality handcrafted spices, curry pastes, pickles, jams, sauces, and more, all made using traditional recipes passed down through generations.",
            ],
        ],
        'vishnubhavan' => [
            'pageClass' => 'brand-vishnubhavan',
            'logo' => 'assets/images/brands/brand4.jpg',
            'title' => 'Our Partner Brands - Vishnu Bhavan',
            'paragraphs' => [
                "Serving since 1968, Vishnu Bhavan is an iconic brand offering vegetarian products inspired by Kerala's classic recipes and rich culinary heritage.",
            ],
        ],
    ];
    $hero = $heroMap[$brandKey] ?? [
        'pageClass' => 'brand-thekkans',
        'logo' => 'assets/images/brands/brand1.png',
        'title' => $brand->name,
        'paragraphs' => [$brand->description ?: 'Explore our brand products and place your order online.'],
    ];
@endphp
<body class="thekkans-page {{ $hero['pageClass'] }}">
@include('partials.header')

<main class="tk-main-content">
<section class="tk-brand-hero">
    <div class="container">
        <div class="tk-hero-inner">
            <div class="row align-items-center g-4">
                <div class="col-lg-3 col-md-4 text-center">
                    <div class="tk-brand-logo-wrap">
                        <img src="{{ asset($hero['logo']) }}" alt="{{ $brand->name }} Brand" class="img-fluid">
                    </div>
                </div>
                <div class="col-lg-9 col-md-8">
                    <h1 class="tk-title mb-3">{{ $hero['title'] }}</h1>
                    @foreach($hero['paragraphs'] as $paragraph)
                        <p class="tk-description mb-{{ $loop->last ? '0' : '3' }}">{{ $paragraph }}</p>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

<section class="tk-products-section py-5">
    <div class="container">
        <p class="tk-products-count mb-4">{{ $products->total() }} products available</p>

        <div class="row g-4">
            @forelse($products as $product)
                @php
                    $img = $product->image ? (str_starts_with($product->image, 'http') ? $product->image : asset($product->image)) : asset("assets/images/brands/7-'s-logo.png");
                    $viewDetailsParams = [
                        'product_id' => $product->id,
                        'brand' => $brand->name,
                        'title' => $product->name,
                        'img' => $product->image ?: "assets/images/brands/7-'s-logo.png",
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
                            <h6 class="mb-1">{{ $product->name }}</h6>
                            <div class="small text-muted mb-2">{{ $product->category->name ?? '-' }} | {{ $product->pack_size }}</div>
                            @if($canViewTradePrice)
                                <div class="fw-bold mb-3">£{{ number_format((float) $product->price, 2) }}</div>
                            @else
                                <div class="small text-muted mb-3">Trade Login to view price</div>
                            @endif
                            <div class="mt-auto d-flex gap-2 product-action-row">
                                <a href="{{ route('view-details', $viewDetailsParams) }}" class="btn btn-outline-dark w-100 product-action-btn product-view-btn">
                                    View
                                </a>
                                <form method="POST" action="{{ route('cart.add-safe') }}" class="w-100 m-0">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="product_name" value="{{ $product->name }}">
                                    <input type="hidden" name="brand" value="{{ $brand->name }}">
                                    <input type="hidden" name="pack_size" value="{{ $product->pack_size }}">
                                    <input type="hidden" name="unit_price" value="{{ (float) $product->price }}">
                                    <input type="hidden" name="image" value="{{ $product->image ?? 'assets/images/brands/7-\'s-logo.png' }}">
                                    <button type="submit" class="btn btn-brand w-100 product-action-btn product-add-btn">Add to Cart</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-warning mb-0">No products available for this brand yet.</div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">
            {{ $products->links() }}
        </div>
    </div>
</section>
</main>

<!-- ================= FOOTER ================= -->
@include('partials.footer')

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>
