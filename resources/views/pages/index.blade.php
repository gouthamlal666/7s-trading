<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>7's Trading Ltd</title>


<link rel="icon" type="image/jpeg" href="assets/images/Fav-icon.jpg">
<link rel="icon" type="image/png" sizes="32x32" href="assets/images/Fav-icon.png">
<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">

<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

<!-- Custom CSS -->
 <link rel="stylesheet" href="assets/css/style.css">

 <!-- Owl Carousel CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css"/>


<style>
body:not(.admin-page) .hero.homepage-hero{
    padding: 0;
    margin: var(--site-header-offset) 0 0;
    height: auto !important;
    min-height: 0 !important;
    display: block !important;
    background: #05351E !important;
    line-height: 0;
    overflow: visible;
}

.hero.homepage-hero .homepage-banner-carousel{
    width: 100vw;
    margin-left: calc(50% - 50vw);
    margin-right: calc(50% - 50vw);
}

.hero.homepage-hero .homepage-banner-carousel .carousel-item{
    height: auto;
    min-height: 0;
    max-height: none;
    background: transparent;
}

.hero.homepage-hero .homepage-banner-carousel .carousel-item a{
    display: block;
    width: 100%;
    height: auto;
}

.hero.homepage-hero .homepage-banner-carousel .carousel-item img{
    width: 100%;
    height: auto;
    object-fit: contain;
    object-position: center center;
    display: block;
}

.hero.homepage-hero .homepage-banner-carousel .carousel-control-prev,
.hero.homepage-hero .homepage-banner-carousel .carousel-control-next{
    width: 8%;
}

.hero.homepage-hero .homepage-banner-carousel .carousel-indicators{
    margin-bottom: 1rem;
}

@media (max-width: 991px){
    .hero.homepage-hero .homepage-banner-carousel .carousel-item{
        min-height: 0;
    }
}

@media (max-width: 767px){
    body:not(.admin-page) .hero.homepage-hero{
        height: auto !important;
        min-height: 0 !important;
        padding: 0 !important;
        margin: var(--site-header-offset) 0 0 !important;
        overflow: visible !important;
    }

    .hero.homepage-hero .homepage-banner-carousel{
        width: 100vw;
        margin-left: calc(50% - 50vw);
        margin-right: calc(50% - 50vw);
    }

    .hero.homepage-hero .homepage-banner-carousel .carousel-item{
        height: auto;
        min-height: 0;
        max-height: none;
        background: transparent;
    }

    .hero.homepage-hero .homepage-banner-carousel .carousel-item a{
        height: auto;
    }

    .hero.homepage-hero .homepage-banner-carousel .carousel-item img{
        width: 100%;
        height: 250px;
        object-fit: contain;
    }

    .hero.homepage-hero .homepage-banner-carousel .carousel-control-prev,
    .hero.homepage-hero .homepage-banner-carousel .carousel-control-next{
        width: 12%;
    }

    .hero.homepage-hero .homepage-banner-carousel .carousel-indicators{
        margin-bottom: 0.4rem;
    }
}

</style>

</head>

<body>

@php
    if (!isset($homeProductGroups) || !($homeProductGroups instanceof \Illuminate\Support\Collection) || $homeProductGroups->isEmpty()) {
        $homeProductGroups = collect();

        try {
            $brandSpecs = [
                ['slug' => 'thekkans', 'needles' => ['thekkans'], 'label' => 'Thekkans', 'badge' => 'red', 'url' => '/thekkans'],
                ['slug' => 'brahmins', 'needles' => ['brahmins'], 'label' => 'Brahmins', 'badge' => 'green', 'url' => '/brahmins'],
                ['slug' => 'marias', 'needles' => ['marias', "maria's", 'maria'], 'label' => 'Maria’s', 'badge' => 'yellow', 'url' => '/marias'],
                ['slug' => 'vishnubhavan', 'needles' => ['vishnu bhavan', 'vishnubhavan', 'vishnu-bhavan'], 'label' => 'Vishnu Bhavan', 'badge' => 'light-green', 'url' => '/vishnubhavan'],
            ];

            $brandIdBySlug = [];
            if (\Illuminate\Support\Facades\Schema::hasTable('brands')) {
                $brandIdBySlug = \App\Models\Brand::query()
                    ->whereIn('slug', collect($brandSpecs)->pluck('slug')->all())
                    ->pluck('id', 'slug')
                    ->all();
            }

            foreach ($brandSpecs as $spec) {
                $products = \App\Models\Product::query()
                    ->with(['category', 'brandRelation'])
                    ->where('is_active', true)
                    ->where(function ($q) use ($spec, $brandIdBySlug): void {
                        $brandId = $brandIdBySlug[$spec['slug']] ?? null;
                        if ($brandId) {
                            $q->where('brand_id', $brandId);
                        }

                        foreach ($spec['needles'] as $needle) {
                            $q->orWhereRaw('LOWER(COALESCE(brand, "")) LIKE ?', ['%'.\Illuminate\Support\Str::lower($needle).'%']);
                        }
                    })
                    ->oldest('id')
                    ->limit(4)
                    ->get()
                    ->map(function ($product) use ($spec) {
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
        } catch (\Throwable $e) {
            report($e);
        }
    }
@endphp

<!-- ================= NAVBAR ================= -->
@include('partials.header')

<!-- ================= HERO SLIDER ================= -->

<section class="hero homepage-hero">
    <div id="homepageBannerCarousel" class="carousel slide homepage-banner-carousel" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#homepageBannerCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#homepageBannerCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#homepageBannerCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            <button type="button" data-bs-target="#homepageBannerCarousel" data-bs-slide-to="3" aria-label="Slide 4"></button>
        </div>

        <div class="carousel-inner">
            <div class="carousel-item active">
                <a href="/our-products" aria-label="Browse products banner 1">
                    <img src="{{ asset('assets/images/banners/main-banner-1.png') }}" alt="7's Trading banner 1">
                </a>
            </div>
            <div class="carousel-item">
                <a href="/our-products" aria-label="Browse products banner 2">
                    <img src="{{ asset('assets/images/banners/main-banner-2.png') }}" alt="7's Trading banner 2">
                </a>
            </div>
            <div class="carousel-item">
                <a href="/our-products" aria-label="Browse products banner 3">
                    <img src="{{ asset('assets/images/banners/main-banner-3.png') }}" alt="7's Trading banner 3">
                </a>
            </div>
            <div class="carousel-item">
                <a href="/our-products" aria-label="Browse products banner 4">
                    <img src="{{ asset('assets/images/banners/main-banner-4.png') }}" alt="7's Trading banner 4">
                </a>
            </div>
        </div>

        <button class="carousel-control-prev" type="button" data-bs-target="#homepageBannerCarousel" data-bs-slide="prev" aria-label="Previous">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#homepageBannerCarousel" data-bs-slide="next" aria-label="Next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
        </button>
    </div>

</section>


<!-- HERO STATS -->
<section class="hero-stats">
    <div class="container">
        <div class="row text-center g-4">

            <div class="col-12 col-md-4">
                <div class="stat-box">
                    <div class="stat-number counter" data-target="4500">0</div>
                    <div class="stat-text">Orders Delivered</div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="stat-box">
                    <div class="stat-number counter" data-target="13000">0</div>
                    <div class="stat-text">Happy Customers</div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="stat-box">
                    <div class="stat-number counter" data-target="10">0</div>
                    <div class="stat-text">Years of Trusted Service</div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================= OUR EXCLUSIVE BRANDS ================= -->

<section class="brands-section py-5">
    <div class="container">

        <!-- Section Heading -->
        <div class="text-center mb-5">
            <h2 class="section-title">Our Exclusive Brands</h2>
            <p class="section-subtitle">
                We are the official wholesale distributors for these premium heritage brands,
                bringing authentic Indian flavours to your shelves.
            </p>
        </div>

        <div class="row g-4">

            <!-- Brand 1 -->
            <div class="col-12 col-md-6">
                <div class="brand-card">
                    <div class="brand-logo">
                        <img src="assets/images/brands/brand1.png" alt="">
                    </div>

                    <div class="brand-content">
                        <div class="brand-header">
                            <h4>Thekkans</h4>
                            <i class="bi bi-arrow-up-right"></i>
                        </div>
                        <span class="brand-tag">AUTHENTIC FROZEN DELIGHTS</span>
                        <p>Specializing in premium frozen authentic Kerala cuisine.</p>
                        <a href="/thekkans" class="catalog-link">View Catalog</a>
                    </div>
                </div>
            </div>

            <!-- Brand 2 -->
            <div class="col-12 col-md-6">
                <div class="brand-card">
                    <div class="brand-logo">
                        <img src="assets/images/brands/brand2.png" alt="">
                    </div>

                    <div class="brand-content">
                        <div class="brand-header">
                            <h4>Brahmins</h4>
                            <i class="bi bi-arrow-up-right"></i>
                        </div>
                        <span class="brand-tag">PURE VEGETARIAN TRADITION</span>
                        <p>A legacy of pure vegetarian products crafted with care.</p>
                        <a href="/brahmins" class="catalog-link">View Catalog</a>
                    </div>
                </div>
            </div>

            <!-- Brand 3 -->
            <div class="col-12 col-md-6">
                <div class="brand-card">
                    <div class="brand-logo">
                        <img src="assets/images/brands/brand3.png" alt="">
                    </div>

                    <div class="brand-content">
                        <div class="brand-header">
                            <h4>Marias</h4>
                            <i class="bi bi-arrow-up-right"></i>
                        </div>
                        <span class="brand-tag">PREMIUM GRAINS & PULSES</span>
                        <p>Sourcing the finest quality rice, pulses and grains.</p>
                        <a href="/marias" class="catalog-link">View Catalog</a>
                    </div>
                </div>
            </div>

            <!-- Brand 4 -->
            <div class="col-12 col-md-6">
                <div class="brand-card">
                    <div class="brand-logo">
                        <img src="assets/images/brands/brand4.jpg" alt="">
                    </div>

                    <div class="brand-content">
                        <div class="brand-header">
                            <h4>Vishnu Bhavan</h4>
                            <i class="bi bi-arrow-up-right"></i>
                        </div>
                        <span class="brand-tag">TASTE OF TRADITION</span>
                        <p>Offering a wide range of frozen traditional specialties.</p>
                        <a href="/vishnubhavan" class="catalog-link">View Catalog</a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================= PREMIUM DISTRIBUTORS ================= -->

<section class="premium-section py-5">
    <div class="container text-center">

        <h2 class="premium-title">
            Premier Wholesale Distributors <br>
            of Authentic Indian Foods
        </h2>

        <p class="premium-text mx-auto">
            Founded with a vision to streamline the distribution of premium ethnic food products,
            7’s Trading has grown into a trusted partner for retailers across the UK and Europe.
            We work directly with renowned brands like Thekkans, Brahmins, Marias and Vishnu Bhavan
            to ensure that every product on your shelf is 100% authentic and of the highest quality.
        </p>

        <div class="premium-image mt-4">
            <img src="assets/images/whychoose/premium-wholsale.jpg" class="img-fluid rounded" alt="">
        </div>

    </div>
</section>


<!-- ================= WHY PARTNER ================= -->

<section class="why-section py-5">
    <div class="container">
        <div class="row align-items-center g-5">

            <!-- LEFT CONTENT -->
            <div class="col-lg-6">

                <h2 class="why-title">
                    Why Partner With <br> 7’s Trading?
                </h2>

                <p class="why-text">
                    We understand the unique needs of ethnic food retailers and catering businesses.
                    Our commitment goes beyond supply: we aim to be a strategic partner in your growth.
                </p>

                <div class="row g-4 mt-3">

                    <div class="col-6">
                        <div class="feature-box">
                            <div class="icon-box">
                                <i class="bi bi-truck"></i>
                            </div>
                            <h6>Nationwide Distribution</h6>
                            <p>Reliable logistics network ensuring timely delivery across the UK.</p>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="feature-box">
                            <div class="icon-box">
                                <i class="bi bi-shield-check"></i>
                            </div>
                            <h6>Authentic Guarantee</h6>
                            <p>Direct partnerships with manufacturers ensuring premium quality.</p>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="feature-box">
                            <div class="icon-box">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <h6>Fast Inquiries</h6>
                            <p>Dedicated account managers with quick response times.</p>
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="feature-box">
                            <div class="icon-box">
                                <i class="bi bi-people"></i>
                            </div>
                            <h6>B2B Partnership</h6>
                            <p>Strategic business collaboration for long-term growth.</p>
                        </div>
                    </div>

                </div>

            </div>

            <!-- RIGHT IMAGE -->
            <div class="col-lg-6 text-center">
                <img src="assets/images/whychoose/why-partner.png" class="img-fluid rounded shadow-lg" alt="">
            </div>

        </div>
    </div>
</section>

<section class="products-section home-products py-5">
    <div class="container">

        <div class="products-header justify-content-center text-center mb-4">
            <h2 class="products-title">Our Products</h2>
        </div>

        @forelse($homeProductGroups as $group)
            <div class="products-subheader text-end mb-3">
                <a href="{{ $group['url'] }}" class="explore-btn">
                    Explore all Categories <i class="bi bi-arrow-up-right"></i>
                </a>
            </div>

            <div class="row g-3 {{ $loop->last ? '' : 'mb-5' }}">
                @foreach($group['products'] as $homeProduct)
                    @php
                        $viewDetailsParams = [
                            'product_id' => $homeProduct['id'],
                            'brand' => $homeProduct['brand_name_for_view'],
                            'title' => $homeProduct['name'],
                            'img' => $homeProduct['image'],
                            'type' => strtoupper($homeProduct['category']),
                            'description' => $homeProduct['description'],
                            'packSize' => $homeProduct['pack_size'] ?: '500g',
                        ];

                        if ($canViewTradePrice) {
                            $viewDetailsParams['basePrice'] = (string) $homeProduct['price'];
                        }
                    @endphp
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="product-card">
                            <span class="brand-badge {{ $group['badge'] }}">{{ $group['label'] }}</span>

                            <div class="product-img">
                                <img src="{{ $homeProduct['image'] }}" alt="{{ $homeProduct['name'] }}">
                            </div>

                            <div class="product-body">
                                <div class="product-title-rating">
                                    <h6>{{ $homeProduct['name'] }}</h6>
                                </div>

                                <p class="shipping-note">{{ $homeProduct['pack_size'] !== '' ? $homeProduct['pack_size'] : 'Available now' }}</p>

                                @if($canViewTradePrice)
                                    <span class="mini-price">£{{ number_format($homeProduct['price'], 2) }}</span>
                                @else
                                    <span class="mini-price text-muted">Trade Login to view price</span>
                                @endif

                                <div class="product-footer">
                                    <a href="{{ route('view-details', $viewDetailsParams) }}" class="mini-view-btn">View Details</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @empty
            <div class="alert alert-warning mb-0">No featured products available right now.</div>
        @endforelse

    </div>
</section>

<!-- ================= TESTIMONIAL SECTION ================= -->
<section class="testimonial-section py-5">
    <div class="container">

        <!-- HEADING -->
        <div class="text-center mb-5">
            <h2 class="testimonial-main-title">
                Reviews from <span>Real Peoples</span>
            </h2>
        </div>

        <div class="row align-items-center">

            <!-- LEFT SIDE -->
            <div class="col-lg-3 col-md-12 mb-4 mb-lg-0">
                <div class="testimonial-left">
                    <div class="big-quote">&#8220;&#8220;</div>
                    <h4>What Our<br>Customers are<br>Saying</h4>
                    <div class="testimonial-nav mt-4">
                        <button class="prev-btn"><i class="bi bi-arrow-left"></i></button>
                        <div class="nav-line"></div>
                        <button class="next-btn"><i class="bi bi-arrow-right"></i></button>
                    </div>
                </div>
            </div>

            <!-- RIGHT SIDE - SLIDER -->
            <div class="col-lg-9 col-md-12">
                <div class="owl-carousel testimonial-slider">

                    <!-- CARD 1 -->
                    <div class="testimonial-item">
                        <div class="testimonial-card">
                            <p>We've been sourcing from them for over a year now, and the consistency in quality and delivery is outstanding. Highly reliable and professional team.</p>
                            <div class="stars">★★★★★</div>
                        </div>
                        <div class="testimonial-user">
                            <div class="testimonial-user">
    
                            <div class="testimonial-avatar">
                                <!-- SVG START -->
                                <svg width="57" height="57" viewBox="0 0 57 57" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="28.2339" cy="29.0344" r="26.4338" fill="#FEC47F" stroke="white" stroke-width="2"/>
                                <mask id="mask0_1_368" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="57" height="57">
                                <path d="M28.0869 56.1738C43.5989 56.1738 56.1738 43.5989 56.1738 28.0869C56.1738 12.5749 43.5989 0 28.0869 0C12.5749 0 0 12.5749 0 28.0869C0 43.5989 12.5749 56.1738 28.0869 56.1738Z" fill="white"/>
                                </mask>
                                <g mask="url(#mask0_1_368)">
                                <path d="M37.9237 41.8173C37.9237 41.8173 32.2728 35.12 17.7898 40.3523C17.7898 40.3523 14.9435 26.7483 17.2038 21.223C19.3804 15.6978 33.0681 14.1909 36.5005 17.1628C39.9329 20.1347 37.9237 41.8173 37.9237 41.8173Z" fill="#202810"/>
                                <path opacity="0.5" d="M37.9237 41.8173C37.9237 41.8173 32.2728 35.12 17.7898 40.3523C17.7898 40.3523 14.9435 26.7483 17.2038 21.223C19.3804 15.6978 33.0681 14.1909 36.5005 17.1628C39.9329 20.1347 37.9237 41.8173 37.9237 41.8173Z" fill="#0D1104"/>
                                <path d="M32.3146 38.2172C32.2727 43.7425 32.2727 46.547 32.9425 47.8028C34.9517 51.6956 43.3652 51.1096 44.9977 50.984C44.8721 51.7375 42.9466 61.5323 34.2401 65.0065C28.9241 67.1413 24.1522 65.7181 22.6872 65.2577C13.3947 62.2439 10.046 52.7002 9.62741 51.4026C11.1762 51.6119 19.4641 52.5328 21.85 48.5562C22.7291 47.0912 22.8128 44.1193 22.8965 38.1754C22.8965 37.1708 22.8965 36.2918 22.8965 35.7057C23.1058 35.4127 24.7801 33.3198 27.5428 33.3198C30.4728 33.3198 32.1472 35.7057 32.3565 35.9569C32.3565 36.5429 32.3565 37.2964 32.3146 38.2172Z" fill="url(#paint0_linear_1_368)"/>
                                <path opacity="0.3" d="M22.8964 38.2169C22.8964 37.2123 22.8964 36.3333 22.8964 35.7473C23.1057 35.4542 24.7801 33.3613 27.5427 33.3613C30.4728 33.3613 32.1471 35.7473 32.3564 35.9984C32.3564 36.5426 32.3146 37.296 32.3146 38.2169C32.2727 40.9795 32.2727 43.0724 32.3564 44.6212C30.5984 46.463 27.0404 49.4349 23.608 47.342C23.2313 47.0908 22.8546 46.8397 22.5197 46.5467C22.7709 44.7886 22.8546 42.1516 22.8964 38.2169Z" fill="#281605"/>
                                <path opacity="0.3" d="M16.4922 58.0158C17.0363 57.6391 17.5805 57.2624 18.1246 56.8438C17.9572 54.9602 17.7898 53.0347 17.6223 51.1511C19.2967 50.7743 20.3013 50.1465 20.971 49.5605C21.0547 49.7279 23.3569 53.3696 27.7102 53.2858C30.4728 53.244 33.0262 51.6952 34.3238 49.2256C35.0772 49.7279 36.2074 50.2302 37.8399 50.4395C37.9236 52.658 37.9655 54.8765 38.0492 57.1368C38.5515 57.388 39.0119 57.6391 39.5142 57.8903C38.5515 60.8622 36.7097 63.4155 34.2401 65.0062C28.8822 68.3967 23.2732 65.5503 22.6872 65.2573C19.9245 63.7504 17.7479 61.1552 16.4922 58.0158Z" fill="#281605"/>
                                <path d="M38.4259 30.2222C38.1747 32.1895 38.5933 33.8639 39.3467 33.9476C40.1002 34.0313 40.9374 32.5663 41.2304 30.5989C41.4815 28.6316 41.0629 26.9572 40.3095 26.8735C39.5142 26.7479 38.677 28.2548 38.4259 30.2222Z" fill="url(#paint1_linear_1_368)"/>
                                <path d="M18.0828 30.222C18.3339 32.1894 17.8316 33.8637 16.9107 33.9893C15.9898 34.1148 15.0271 32.6079 14.7759 30.6825C14.5248 28.7151 15.0271 27.0408 15.948 26.9152C16.8689 26.7896 17.8316 28.2547 18.0828 30.222Z" fill="url(#paint2_linear_1_368)"/>
                                <path d="M16.9526 29.4687C16.9945 30.1384 17.5386 36.5009 20.2594 39.431C20.3431 39.5565 21.6826 40.8123 22.9383 41.7332C23.9429 42.4448 24.4034 42.7796 25.0731 43.0726C25.7847 43.4075 26.4126 43.7005 27.2497 43.7424C28.3799 43.8261 29.2171 43.4912 30.0543 43.1564C30.5566 42.9471 31.1844 42.654 32.189 41.9843C33.7378 40.9379 34.9517 39.8077 35.5795 39.0124C38.9701 34.994 39.2631 30.1384 39.3468 28.5478C39.3886 28.0455 39.3886 27.6269 39.3886 27.3758C39.3886 25.7852 39.1794 24.4876 38.9701 23.6085C38.5515 21.7249 37.9655 19.0041 35.6214 16.7438C35.4121 16.5763 34.6168 15.8229 33.4029 15.1532C32.8169 14.8602 30.6403 13.73 27.5428 13.73C26.3707 13.73 24.0267 13.8137 21.7245 15.2787C20.6361 15.9903 19.9664 16.7856 19.6734 17.1205C16.3666 21.1808 16.7852 27.3339 16.9526 29.4687Z" fill="url(#paint3_linear_1_368)"/>
                                <path opacity="0.3" d="M21.7244 15.3209C24.0266 13.814 26.3707 13.7721 27.5427 13.7721C30.6402 13.7303 32.8169 14.8604 33.4029 15.1953C34.6586 15.865 35.4121 16.6185 35.6214 16.7859C37.9654 19.0044 38.5933 21.7671 38.97 23.6507C39.1793 24.5716 39.3886 25.8273 39.3886 27.4179C39.3886 27.7109 39.3886 28.0877 39.3468 28.59C39.3049 29.2178 39.263 30.348 38.97 31.7293C38.8863 31.6038 38.8026 31.4782 38.7189 31.3526C38.7189 31.3526 33.9889 24.9064 33.5285 22.3531C32.482 22.9391 31.2681 23.567 29.9286 24.153C27.5846 25.1157 25.4498 25.6599 23.6499 25.9529C23.9429 25.032 24.2359 24.1111 24.5708 23.2321C23.6499 24.0274 22.729 24.8227 21.7244 25.618C20.0919 26.9156 18.4595 28.0877 16.9107 29.176C16.7433 26.7482 16.4921 21.0555 19.6315 17.2882C19.9664 16.8278 20.6361 16.0743 21.7244 15.3209Z" fill="#281605"/>
                                <path opacity="0.59" d="M36.2911 30.0541C36.2911 29.803 36.2911 29.1751 35.8307 28.5891C35.7888 28.5472 35.3284 27.9612 34.5749 27.7938C33.1099 27.4589 31.31 28.9239 30.9751 30.5146C30.8914 30.8076 30.8077 31.3517 31.0589 31.854C31.6867 32.9423 33.6541 32.6493 33.9052 32.6075C34.3657 32.5238 34.9517 32.44 35.4958 31.9377C36.2493 31.2262 36.2911 30.2634 36.2911 30.0541Z" fill="url(#paint4_radial_1_368)"/>
                                <path d="M31.6866 29.887C31.6866 30.8497 32.3564 31.645 33.1935 31.645C34.0307 31.645 34.7004 30.8497 34.7004 29.887C34.7004 28.9242 34.0307 28.1289 33.1935 28.1289C32.3564 28.1289 31.6866 28.9242 31.6866 29.887Z" fill="#603F0A"/>
                                <path d="M30.8914 31.1013C30.8914 30.892 30.8914 30.599 30.9751 30.2223C31.2681 28.9247 32.3565 27.8782 33.5703 27.6271C33.8634 27.5433 34.6587 27.3759 35.4958 27.8364C36.2493 28.2549 36.5841 28.9247 36.6679 29.2177C37.0864 29.1758 37.3795 29.4688 37.3795 29.72C37.3795 29.9293 37.1283 30.1386 36.7934 30.1804C36.9609 30.2223 37.1702 30.306 37.3795 30.4316C37.6306 30.599 37.9236 30.7664 37.9236 30.9339C37.8817 31.2269 37.0864 31.3525 37.0446 31.3525C36.7934 31.3943 36.626 31.3943 36.5004 31.3525C36.7097 31.5617 36.7934 31.8129 36.7097 32.0222C36.626 32.2733 36.1656 32.4408 35.7888 32.1896C35.6214 32.3152 35.3703 32.4408 35.1191 32.5663C34.1982 32.9849 33.3611 32.8593 32.9006 32.7338C34.2819 32.7756 35.454 32.0222 35.7051 31.0176C35.7051 30.9757 35.9563 30.0967 35.454 29.3433C34.7842 28.3387 33.3611 28.5898 33.1936 28.6317C32.9425 28.6735 32.4402 28.7991 31.9797 29.2177C31.5612 29.5944 31.3519 29.9711 31.2263 30.2641C31.0588 30.5571 30.9333 30.8502 30.8914 31.1013Z" fill="#0D1104"/>
                                <path d="M37.0027 26.7477C37.1283 26.2873 35.4121 24.9897 33.4866 24.7804C33.1936 24.7385 31.2681 24.5292 30.8496 25.5338C30.724 25.8687 30.724 26.2873 30.9333 26.5803C31.3519 27.2082 32.2309 26.9152 34.1982 26.7896C36.2911 26.7477 36.919 26.9989 37.0027 26.7477Z" fill="#202810"/>
                                <path opacity="0.59" d="M19.9246 29.8881C19.9246 29.637 19.9246 29.0091 20.385 28.4231C20.4269 28.3812 20.8873 27.7952 21.6826 27.6278C23.1895 27.2929 25.0313 28.7579 25.408 30.3485C25.4917 30.6416 25.6173 31.1857 25.2824 31.688C24.6127 32.7763 22.6035 32.4833 22.3523 32.4415C21.8919 32.3577 21.264 32.274 20.7199 31.7717C19.9664 31.0601 19.9246 30.0974 19.9246 29.8881Z" fill="url(#paint5_radial_1_368)"/>
                                <path d="M22.7291 31.646C23.5614 31.646 24.236 30.8589 24.236 29.8879C24.236 28.917 23.5614 28.1299 22.7291 28.1299C21.8969 28.1299 21.2222 28.917 21.2222 29.8879C21.2222 30.8589 21.8969 31.646 22.7291 31.646Z" fill="#603F0A"/>
                                <path d="M25.4499 30.8928C25.4499 30.6835 25.4499 30.3905 25.3662 30.0138C25.0732 28.7162 23.943 27.6697 22.6873 27.4186C22.3524 27.3349 21.5571 27.1674 20.7199 27.6279C19.9665 28.0464 19.6316 28.7162 19.506 29.0092C19.0456 28.9673 18.7526 29.2603 18.7526 29.5115C18.7526 29.7208 19.0037 29.9301 19.3804 29.9719C19.213 30.0138 19.0037 30.0975 18.7944 30.2231C18.5433 30.3905 18.2084 30.5579 18.2503 30.7254C18.2921 31.0184 19.0874 31.144 19.1712 31.144C19.4223 31.1858 19.5897 31.1858 19.7572 31.144C19.5479 31.3532 19.4642 31.6044 19.5479 31.8137C19.6316 32.0648 20.092 32.2323 20.5106 31.9811C20.6781 32.1067 20.9292 32.2323 21.1804 32.3578C22.1431 32.7764 23.0221 32.6509 23.4826 32.5253C22.0594 32.5671 20.8873 31.8137 20.5943 30.8091C20.5943 30.7672 20.3432 29.8882 20.8455 29.1348C21.5571 28.1302 22.9803 28.3813 23.1896 28.4232C23.4826 28.465 23.943 28.5906 24.4453 29.0092C24.8639 29.3859 25.115 29.7626 25.2406 30.0556C25.3243 30.3486 25.408 30.6835 25.4499 30.8928Z" fill="#0D1104"/>
                                <path d="M19.4223 26.7069C19.2967 26.2464 20.8874 24.9907 22.6873 24.7814C22.9803 24.7395 24.7802 24.5721 25.1569 25.5348C25.2825 25.8278 25.2825 26.2883 25.0732 26.5813C24.6965 27.1673 23.8593 26.8743 22.0175 26.7906C20.092 26.7069 19.506 26.9999 19.4223 26.7069Z" fill="#202810"/>
                                <path d="M31.4356 38.3435C30.9333 38.6365 29.7194 39.2225 28.0869 39.1806C26.5382 39.1388 25.408 38.5528 24.9057 38.2598" stroke="#281605" stroke-miterlimit="10" stroke-linecap="round"/>
                                <path d="M26.7474 36.5852C26.7893 36.9619 27.6265 37.213 28.2962 37.213C28.9659 37.213 29.8449 36.92 29.8868 36.5433C29.8868 36.4177 29.6357 36.1666 29.0496 35.6643C28.5055 35.2038 28.3799 35.1201 28.2125 35.1201C28.045 35.1201 27.9613 35.2457 27.4172 35.748C26.7893 36.4177 26.7474 36.4596 26.7474 36.5852Z" fill="url(#paint6_radial_1_368)"/>
                                <path d="M38.6771 25.4924C38.384 31.5619 38.091 37.6313 37.798 43.6589C39.0538 40.8544 39.8491 38.4266 40.3514 36.6686C40.8537 34.9943 41.063 33.8222 41.1467 33.5711C41.2304 33.1106 41.649 30.9759 41.8164 28.0039C41.9001 26.2877 41.9001 24.1111 41.649 21.5996C41.0211 22.6042 40.3095 23.6088 39.3886 24.6553C39.1375 24.9901 38.9282 25.2413 38.6771 25.4924Z" fill="#202810"/>
                                <path d="M17.12 25.4507C17.413 31.5201 17.706 37.5896 17.999 43.6172C16.4922 41.1057 15.7387 39.0965 15.3201 37.7152C14.9015 36.3757 14.5667 34.9944 14.4411 34.5758C14.1062 33.1945 13.8969 32.0643 13.8132 31.6039C13.2691 28.3808 13.5621 24.781 13.6876 23.3159C14.3155 23.4415 15.4038 23.7764 16.3666 24.6554C16.7014 24.9065 16.9526 25.1995 17.12 25.4507Z" fill="#202810"/>
                                <path d="M34.0727 19.8412C33.2774 20.6784 32.0216 21.8085 30.138 22.7294C27.8776 23.8596 25.7847 24.1526 24.5708 24.2363C25.3661 22.8131 26.1196 21.3899 26.9149 19.9668C26.4545 20.3853 25.5754 21.1388 24.4453 22.0597C19.1711 26.2036 13.311 29.1337 13.1854 28.9663C13.1435 28.757 13.1017 28.6314 13.1435 28.3803C13.2272 27.6687 12.6831 23.5247 14.483 18.2924C15.3202 15.8228 15.7806 14.567 16.9526 13.1439C21.85 7.24184 31.2682 8.83246 32.189 8.99989C35.1191 9.54405 36.333 10.7579 36.5842 11.0928C36.8353 11.3858 37.505 12.0974 37.7981 13.1857C38.0911 14.1903 38.1329 15.6135 38.1329 15.6135C38.6771 15.8228 39.4305 16.2414 40.1421 17.0367C41.2304 18.2087 41.4397 19.5482 41.5653 20.4272C42.1513 24.32 40.0165 28.7989 39.5561 29.7197C39.598 29.636 34.6168 23.0643 34.0727 19.8412Z" fill="#202810"/>
                                <path opacity="0.5" d="M13.1854 29.0081C13.1435 28.7988 13.1017 28.6733 13.1435 28.4221C13.2272 27.9198 12.9761 25.8687 13.3947 22.8968C14.0644 22.7712 15.069 22.5201 16.2829 22.2271C21.0966 20.9713 24.4034 19.3389 25.115 18.9621C26.3289 18.3761 27.9195 17.4971 29.7194 16.2832C29.3427 17.5808 29.0078 18.9203 28.6311 20.2179C29.1753 20.2179 29.845 20.2179 30.5566 20.0504C33.0262 19.5481 34.6168 18.0831 35.3284 17.3297C36.2493 20.6365 38.3422 22.4364 39.8491 22.1852C40.1003 22.1434 40.8956 21.9341 41.6072 20.6365C42.0257 24.4456 40.0165 28.757 39.598 29.636C39.598 29.636 34.6587 23.0642 34.0727 19.8412C33.2774 20.6783 32.0216 21.8085 30.138 22.7294C27.8776 23.8596 25.7847 24.1526 24.5708 24.2363C25.3661 22.8131 26.1196 21.3899 26.9149 19.9667C26.4545 20.3853 25.5754 21.1388 24.4453 22.0596C19.1293 26.2455 13.2691 29.1337 13.1854 29.0081Z" fill="#0D1104"/>
                                <path d="M34.9516 49.4355C34.7842 49.8541 33.4866 53.0354 29.9287 54.1237C27.752 54.7934 25.0312 54.5423 23.2732 53.1191C23.2732 53.1191 22.8546 52.7842 20.5105 49.4355C20.092 49.6867 19.5897 49.9797 19.0455 50.2309C18.6688 50.3983 18.3339 50.5239 18.0409 50.6076C18.2921 52.8679 18.5013 55.0864 18.7525 57.3468L16.241 59.3978C16.241 59.3978 20.0082 68.3136 28.1706 67.7276C36.333 67.1416 40.2676 59.2304 40.2676 59.2304C40.2676 59.2304 38.384 57.7653 37.5887 57.5142L37.505 49.7704C36.626 49.6867 35.7888 49.5611 34.9516 49.4355Z" fill="#352828"/>
                                </g>
                                <defs>
                                <linearGradient id="paint0_linear_1_368" x1="27.3278" y1="84.6607" x2="27.3278" y2="-5.66736" gradientUnits="userSpaceOnUse">
                                <stop offset="0.00911536" stop-color="white"/>
                                <stop offset="0.4131" stop-color="#C49658"/>
                                <stop offset="1" stop-color="#C49658"/>
                                </linearGradient>
                                <linearGradient id="paint1_linear_1_368" x1="37.1023" y1="50.8387" x2="45.7014" y2="-13.9258" gradientUnits="userSpaceOnUse">
                                <stop offset="0.00911536" stop-color="white"/>
                                <stop offset="0.4131" stop-color="#C49658"/>
                                <stop offset="1" stop-color="#C49658"/>
                                </linearGradient>
                                <linearGradient id="paint2_linear_1_368" x1="19.1539" y1="50.873" x2="10.5583" y2="-13.8919" gradientUnits="userSpaceOnUse">
                                <stop offset="0.00911536" stop-color="white"/>
                                <stop offset="0.4131" stop-color="#C49658"/>
                                <stop offset="1" stop-color="#C49658"/>
                                </linearGradient>
                                <linearGradient id="paint3_linear_1_368" x1="28.1245" y1="81.5424" x2="28.1245" y2="-51.2612" gradientUnits="userSpaceOnUse">
                                <stop offset="0.00911536" stop-color="white"/>
                                <stop offset="0.4131" stop-color="#C49658"/>
                                <stop offset="1" stop-color="#C49658"/>
                                </linearGradient>
                                <radialGradient id="paint4_radial_1_368" cx="0" cy="0" r="1" gradientTransform="matrix(4.97933 0.0247654 -0.0221399 3.75103 33.5621 32.0098)" gradientUnits="userSpaceOnUse">
                                <stop stop-color="white"/>
                                <stop offset="1" stop-color="#88A6B2"/>
                                </radialGradient>
                                <radialGradient id="paint5_radial_1_368" cx="0" cy="0" r="1" gradientTransform="matrix(-5.11804 0.0247652 0.0227331 3.751 22.7166 31.8151)" gradientUnits="userSpaceOnUse">
                                <stop stop-color="white"/>
                                <stop offset="1" stop-color="#88A6B2"/>
                                </radialGradient>
                                <radialGradient id="paint6_radial_1_368" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(27.9921 40.3495) rotate(180) scale(4.93428 6.33981)">
                                <stop stop-color="#701C19"/>
                                <stop offset="1" stop-color="#701C19" stop-opacity="0"/>
                                </radialGradient>
                                </defs>
                                </svg>

                                <!-- SVG END -->
                            </div>

                            <div class="user-info">
                                <strong>Ryan Almeida</strong>
                                <small>1 day ago</small>
                            </div>

                        </div>

                        </div>
                    </div>

                    <!-- CARD 2 -->
                    <div class="testimonial-item">
                        <div class="testimonial-card">
                            <p>We've been sourcing from them for over a year now, and the consistency in quality and delivery is outstanding. Highly reliable and professional team.</p>
                            <div class="stars">★★★★★</div>
                        </div>
                        <div class="testimonial-user">
                           <div class="testimonial-avatar">
                                <!-- SVG START -->
                            <svg width="62" height="62" viewBox="0 0 62 62" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <circle cx="30.3938" cy="29.1084" r="25.7183" fill="#B9EDFF" stroke="white" stroke-width="2"/>
                            <mask id="mask0_1_412" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="5" y="5" width="52" height="52">
                            <path d="M55.6676 36.4156C58.8273 22.6233 50.208 8.88098 36.4157 5.72122C22.6234 2.56146 8.88102 11.1808 5.72125 24.9731C2.56149 38.7654 11.1809 52.5078 24.9732 55.6675C38.7655 58.8273 52.5078 50.2079 55.6676 36.4156Z" fill="white"/>
                            </mask>
                            <g mask="url(#mask0_1_412)">
                            <path d="M18.5947 22.0373C17.7547 22.1519 15.6927 22.5719 14.089 24.252C13.5926 24.7866 11.7216 26.8103 12.4089 28.7195C12.7526 29.6741 13.5545 30.1705 14.0508 30.4378C13.7836 30.5523 12.9435 31.0487 12.5617 32.0415C12.1798 33.0343 12.4089 33.9125 12.5617 34.3325C13.6308 37.5018 16.6855 37.12 16.6855 37.12C16.4946 37.2345 15.0054 38.2273 14.8527 40.0601C14.7 42.0457 16.2655 43.3057 16.6092 43.5348C18.0601 44.604 20.1603 44.6804 21.9167 43.7258C21.7258 44.1076 21.4585 44.8331 21.5731 45.635C21.9167 47.7351 24.6278 48.5369 25.1623 48.6897C25.7351 48.8424 27.797 49.377 29.1335 48.1551C29.5917 47.7351 29.8208 47.2005 29.9353 46.8568C30.1263 47.2005 30.8899 48.6133 32.6082 49.1861C34.1737 49.6824 35.472 49.1479 36.2357 48.8424C41.0087 46.7423 39.4049 43.3057 39.4049 43.3057C39.4049 43.3057 42.2687 45.1386 44.2925 41.3965C46.3162 37.6545 43.7961 36.1272 43.7961 36.1272C44.5598 35.3253 46.3544 33.1488 46.6599 29.9032C47.2326 23.9465 42.1542 20.0899 41.8487 19.8608C34.0974 20.5863 26.3461 21.3118 18.5947 22.0373Z" fill="#9B450A"/>
                            </g>
                            <mask id="mask1_1_412" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="5" y="5" width="52" height="52">
                            <path d="M55.6676 36.4156C58.8273 22.6233 50.208 8.88098 36.4157 5.72122C22.6234 2.56146 8.88102 11.1808 5.72125 24.9731C2.56149 38.7654 11.1809 52.5078 24.9732 55.6675C38.7655 58.8273 52.5078 50.2079 55.6676 36.4156Z" fill="white"/>
                            </mask>
                            <g mask="url(#mask1_1_412)">
                            <path opacity="0.3" d="M18.5947 22.0373C17.7547 22.1519 15.6927 22.5719 14.089 24.252C13.5926 24.7866 11.7216 26.8103 12.4089 28.7195C12.7526 29.6741 13.5545 30.1705 14.0508 30.4378C13.7836 30.5523 12.9435 31.0487 12.5617 32.0415C12.1798 33.0343 12.4089 33.9125 12.5617 34.3325C13.6308 37.5018 16.6855 37.12 16.6855 37.12C16.4946 37.2345 15.0054 38.2273 14.8527 40.0601C14.7 42.0457 16.2655 43.3057 16.6092 43.5348C18.0601 44.604 20.1603 44.6804 21.9167 43.7258C21.7258 44.1076 21.4585 44.8331 21.5731 45.635C21.9167 47.7351 24.6278 48.5369 25.1623 48.6897C25.7351 48.8424 27.797 49.377 29.1335 48.1551C29.5917 47.7351 29.8208 47.2005 29.9353 46.8568C30.1263 47.2005 30.8899 48.6133 32.6082 49.1861C34.1737 49.6824 35.472 49.1479 36.2357 48.8424C41.0087 46.7423 39.4049 43.3057 39.4049 43.3057C39.4049 43.3057 42.2687 45.1386 44.2925 41.3965C46.3162 37.6545 43.7961 36.1272 43.7961 36.1272C44.5598 35.3253 46.3544 33.1488 46.6599 29.9032C47.2326 23.9465 42.1542 20.0899 41.8487 19.8608C34.0974 20.5863 26.3461 21.3118 18.5947 22.0373Z" fill="#261002"/>
                            </g>
                            <mask id="mask2_1_412" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="5" y="5" width="52" height="52">
                            <path d="M55.6676 36.4156C58.8273 22.6233 50.208 8.88098 36.4157 5.72122C22.6234 2.56146 8.88102 11.1808 5.72125 24.9731C2.56149 38.7654 11.1809 52.5078 24.9732 55.6675C38.7655 58.8273 52.5078 50.2079 55.6676 36.4156Z" fill="white"/>
                            </mask>
                            <g mask="url(#mask2_1_412)">
                            <path d="M24.3224 39.1055C24.3988 44.3749 24.3988 47.0096 23.5205 48.1551C23.1005 48.6897 21.1913 50.828 14.3182 50.7898C13.2109 56.3646 16.2274 61.7485 21.8404 64.345C28.7135 67.5143 35.9303 64.8414 36.6558 64.5741C42.5743 62.2831 46.2781 57.2047 46.1636 51.5916C40.2833 51.4007 38.3359 49.5679 37.7631 48.8806C36.6176 47.5441 36.5412 44.7185 36.4267 39.1055C36.3885 38.1509 36.3885 37.349 36.3885 36.7763C36.1212 36.509 33.9829 34.5234 30.4318 34.5234C26.6516 34.5234 24.4751 36.7763 24.246 37.0054C24.3224 37.54 24.3224 38.2655 24.3224 39.1055Z" fill="url(#paint0_linear_1_412)"/>
                            <path opacity="0.3" d="M36.4648 39.1055C36.4267 38.1509 36.4267 37.349 36.4267 36.7763C36.1594 36.509 34.0211 34.5234 30.47 34.5234C26.6898 34.5234 24.5133 36.7763 24.2842 37.0054C24.2842 37.5018 24.3224 38.2273 24.3224 39.1055C24.3605 41.7402 24.3605 43.6876 24.2842 45.1386C26.537 46.895 31.0809 49.6443 35.5484 47.6969C36.0448 47.4678 36.503 47.2005 36.9612 46.9332C36.5794 45.3295 36.5412 42.8475 36.4648 39.1055Z" fill="#230000"/>
                            <path opacity="0.3" d="M46.2017 51.5913C43.1089 51.515 41.1233 50.9422 39.825 50.3313C39.6723 51.2095 39.0232 54.0351 36.4649 56.0206C32.1883 59.3426 26.8043 57.0134 26.5752 56.9371C22.1459 54.9515 21.0004 50.484 20.8477 49.873C19.4349 50.3694 17.3729 50.7895 14.3182 50.7895C13.2109 56.3643 16.2274 61.7482 21.8404 64.3447C28.7135 67.514 35.9303 64.8411 36.6558 64.5738C42.5743 62.2828 46.3163 57.2044 46.2017 51.5913Z" fill="#230000"/>
                            <path d="M20.3514 32.6146C20.6186 34.3328 20.0841 35.7838 19.1677 35.8984C18.2512 36.0129 17.2966 34.7147 17.0294 32.9964C16.7621 31.2781 17.2966 29.8272 18.2131 29.7126C19.1295 29.598 20.0841 30.8963 20.3514 32.6146Z" fill="url(#paint1_linear_1_412)"/>
                            <path d="M40.627 32.3084C40.3597 34.0267 40.8943 35.4777 41.8107 35.5922C42.7271 35.7068 43.6817 34.4085 43.949 32.6903C44.2163 30.972 43.6817 29.521 42.7653 29.4064C41.8489 29.2919 40.8943 30.5901 40.627 32.3084Z" fill="url(#paint2_linear_1_412)"/>
                            <path d="M41.7725 32.3088C41.7343 32.8815 41.1997 38.4564 38.4505 41.0147C38.3359 41.0911 37.0377 42.2366 35.7776 43.0003C34.7848 43.6112 34.2884 43.9167 33.6393 44.184C32.9138 44.4894 32.3029 44.7185 31.4628 44.7949C30.3555 44.8713 29.5154 44.5658 28.6754 44.2603C28.179 44.1076 27.5299 43.8021 26.5753 43.2294C25.0479 42.313 23.826 41.3202 23.1769 40.6329C19.7785 37.12 19.4731 32.9197 19.3967 31.5069C19.3585 31.0869 19.3585 30.7051 19.3585 30.476C19.3585 29.1013 19.5876 27.9558 19.7785 27.154C20.1986 25.5121 20.7713 23.1065 23.1387 21.1591C23.3296 21.0064 24.1315 20.3572 25.3534 19.7845C25.9261 19.5172 28.1026 18.5244 31.1955 18.5626C32.3792 18.5626 34.7084 18.639 36.9995 19.9372C38.1068 20.5863 38.7559 21.2355 39.0614 21.5409C42.3834 25.0157 41.9252 30.4378 41.7725 32.3088Z" fill="url(#paint3_linear_1_412)"/>
                            <path opacity="0.3" d="M39.0614 21.5414C38.7559 21.236 38.1068 20.5486 36.9995 19.9377C34.7084 18.6395 32.3792 18.5631 31.1955 18.5631C28.1026 18.5249 25.9261 19.5177 25.3534 19.785C24.1315 20.3577 23.3296 21.0069 23.1387 21.1596C20.7713 23.107 20.1986 25.5125 19.7785 27.1545C19.5876 27.9563 19.3585 29.0636 19.3585 30.4765C19.3585 30.7056 19.3585 31.0874 19.3967 31.5074C19.3967 31.5838 19.3967 31.622 19.3967 31.6983C19.8167 31.4311 20.8095 30.7056 21.3059 29.3691C21.535 28.7582 21.5732 28.2236 21.5732 27.8418C21.955 27.8418 22.9478 27.7654 23.9406 27.0017C25.0861 26.1617 25.3916 24.978 25.4679 24.6343C26.2316 25.4744 28.2935 27.3836 31.501 28.0709C33.5629 28.5291 35.2812 28.3 36.3122 28.0709C37.534 28.5291 38.4123 28.9873 39.0232 29.3691C39.7487 29.7891 40.5888 30.3619 41.6961 30.2092C41.7343 30.2092 41.7725 30.2092 41.8106 30.2092C41.887 27.7654 41.5052 24.1379 39.0614 21.5414Z" fill="#230000"/>
                            <path opacity="0.67" d="M22.8333 32.462C22.8333 32.1947 22.8333 31.5837 23.2533 31.011C23.2915 30.9728 23.7497 30.4 24.4752 30.2091C25.888 29.8654 27.6062 31.3164 27.9499 32.9202C28.0263 33.2256 28.1408 33.7602 27.8353 34.2566C27.2244 35.3257 25.3152 35.0203 25.0861 34.9821C24.6661 34.9057 24.0551 34.8294 23.5587 34.2948C22.8333 33.6075 22.8333 32.6529 22.8333 32.462Z" fill="url(#paint4_radial_1_412)"/>
                            <path d="M27.2626 32.271C27.2626 33.2256 26.6134 33.9893 25.8116 33.9893C25.0097 33.9893 24.3606 33.2256 24.3606 32.271C24.3606 31.3164 25.0097 30.5527 25.8116 30.5527C26.6134 30.5527 27.2626 31.3164 27.2626 32.271Z" fill="#47350C"/>
                            <path d="M28.0263 33.4548C28.0263 33.2257 28.0263 32.9202 27.9499 32.5765C27.6826 31.2783 26.6135 30.2473 25.4298 29.98C25.1243 29.9037 24.3606 29.7509 23.5588 30.2091C22.8333 30.6292 22.5278 31.3165 22.4133 31.5838C22.1841 31.5456 21.955 31.7747 21.955 32.042C21.955 32.2711 22.0696 32.5002 22.2987 32.5384C22.2605 32.5384 22.0314 32.462 21.8023 32.6147C21.6114 32.7675 21.5732 33.0729 21.6114 33.302C21.6878 33.6457 22.0314 33.7602 22.0696 33.7602C22.3369 33.8366 22.5278 33.7221 22.6042 33.6839C22.4514 33.8748 22.4514 34.1421 22.566 34.333C22.6805 34.6003 23.0242 34.6767 23.2915 34.5239C23.4824 34.6767 23.6733 34.7912 23.9406 34.9058C24.8188 35.2876 25.6589 35.173 26.0789 35.0967C24.7425 35.1349 23.6351 34.4094 23.3678 33.3784C23.3678 33.3402 23.1387 32.462 23.597 31.7365C24.2461 30.7437 25.5825 31.011 25.7734 31.011C26.0407 31.0492 26.4989 31.2019 26.9571 31.5838C27.3772 31.9274 27.5681 32.3474 27.7208 32.6147C27.8735 32.9584 27.9499 33.2638 28.0263 33.4548Z" fill="#261002"/>
                            <path d="M21.9551 29.4079C21.8405 28.9497 23.6352 27.5369 25.6207 27.2696C25.9262 27.2314 27.95 26.9641 28.3318 27.9951C28.4464 28.3387 28.4082 28.7969 28.2172 29.1024C27.7972 29.7515 26.8426 29.4842 24.8571 29.4079C22.7188 29.4079 22.0315 29.6751 21.9551 29.4079Z" fill="#753200"/>
                            <path opacity="0.67" d="M38.5649 32.2705C38.5649 32.0033 38.5649 31.3923 38.1067 30.8196C38.0686 30.7814 37.6103 30.2086 36.8849 30.0177C35.4339 29.674 33.6392 31.125 33.2956 32.7288C33.2192 33.0342 33.1046 33.5688 33.4101 34.0652C34.0211 35.1343 36.0066 34.8289 36.2357 34.7907C36.6939 34.7143 37.2667 34.6379 37.8013 34.1034C38.5649 33.4161 38.5649 32.4615 38.5649 32.2705Z" fill="url(#paint5_radial_1_412)"/>
                            <path d="M37.3049 32.2705C37.3049 33.2251 36.6558 33.9888 35.8539 33.9888C35.0521 33.9888 34.403 33.2251 34.403 32.2705C34.403 31.3159 35.0521 30.5522 35.8539 30.5522C36.6558 30.5522 37.3049 31.3159 37.3049 32.2705Z" fill="#47350C"/>
                            <path d="M33.2579 33.2639C33.2579 33.0347 33.2579 32.7293 33.3343 32.3856C33.6398 31.0874 34.7089 30.0564 35.9308 29.7891C36.2363 29.7128 37.0381 29.56 37.84 30.0182C38.5655 30.4382 38.9091 31.1256 39.0237 31.3928C39.3292 31.3165 39.5583 31.5456 39.5965 31.8129C39.5965 32.042 39.4437 32.2711 39.1764 32.3093C39.4055 32.2329 39.5965 32.3093 39.7492 32.462C39.9019 32.6529 39.8637 32.882 39.8637 32.9202C39.8256 33.2639 39.5583 33.4166 39.4819 33.4548C39.4437 33.493 39.291 33.5693 39.1001 33.5311C39.0237 33.493 38.9473 33.493 38.9091 33.4548C38.9473 33.493 39.0619 33.6457 39.0237 33.8748C39.0237 34.1039 38.9091 34.333 38.7182 34.4094C38.5273 34.4857 38.3364 34.4475 38.1837 34.2948C37.9927 34.4475 37.8018 34.5621 37.5345 34.6767C36.6181 35.0585 35.7781 34.9439 35.3199 34.8676C36.6945 34.9058 37.84 34.1803 38.1073 33.1493C38.1073 33.1111 38.3364 32.2329 37.8782 31.5074C37.2291 30.5146 35.8163 30.7819 35.6253 30.7819C35.358 30.8201 34.8998 30.9728 34.4416 31.3547C34.0216 31.6983 33.7925 32.1183 33.678 32.3856C33.4107 32.7293 33.2961 33.0729 33.2579 33.2639Z" fill="#261002"/>
                            <path d="M39.4432 29.4073C39.5578 28.9491 37.8395 27.5363 35.9303 27.3072C35.6248 27.269 33.7156 27.0017 33.3338 28.0327C33.2192 28.3763 33.2574 28.8345 33.4483 29.14C33.8684 29.7891 34.7466 29.4836 36.6558 29.4455C38.7559 29.4073 39.405 29.7127 39.4432 29.4073Z" fill="#753200"/>
                            <path d="M34.5175 39.6782C34.212 40.0982 33.5247 40.8237 32.4556 41.2438C31.9592 41.4347 30.4318 41.9693 28.7899 41.2438C27.7971 40.7856 27.2244 40.0982 26.9571 39.7164C28.179 39.7546 29.439 39.7928 30.7755 39.7928C32.0355 39.7928 33.2956 39.7546 34.5175 39.6782Z" fill="url(#paint6_radial_1_412)"/>
                            <path d="M32.4938 38.0749C32.4556 38.4567 31.3865 38.6858 30.5846 38.6858C29.8591 38.6858 28.7518 38.4949 28.7136 38.0367C28.6754 37.8076 28.9427 37.5403 29.1336 37.3494C29.4009 37.0821 29.63 37.0057 29.8591 36.9294C29.9355 36.8912 30.2409 36.7766 30.661 36.8148C30.8519 36.8148 31.081 36.8148 31.3483 36.9294C31.5774 37.0439 31.7301 37.1585 31.921 37.3494C32.3029 37.693 32.4938 37.884 32.4938 38.0749Z" fill="url(#paint7_radial_1_412)"/>
                            <path opacity="0.35" d="M25.7353 37.0818C25.7353 37.2728 25.5062 37.3873 25.2007 37.3873C24.8952 37.3873 24.6661 37.2346 24.6661 37.0818C24.6661 36.8909 24.8952 36.7764 25.2007 36.7764C25.468 36.7764 25.7353 36.9291 25.7353 37.0818Z" fill="#FF6666"/>
                            <path opacity="0.35" d="M23.6733 36.471C23.6733 36.6619 23.4442 36.7765 23.1388 36.7765C22.8333 36.7765 22.6042 36.6238 22.6042 36.471C22.6042 36.2801 22.8333 36.1656 23.1388 36.1656C23.4442 36.1274 23.6733 36.2801 23.6733 36.471Z" fill="#FF6666"/>
                            <path opacity="0.35" d="M28.2935 36.3565C28.2935 36.5093 28.1026 36.5856 27.8735 36.5856C27.6444 36.5856 27.4535 36.4711 27.4535 36.3565C27.4535 36.2038 27.6444 36.1274 27.8735 36.1274C28.1026 36.1274 28.2935 36.2038 28.2935 36.3565Z" fill="#FF6666"/>
                            <path opacity="0.35" d="M35.5104 38.3801C35.7423 38.3801 35.9304 38.2775 35.9304 38.151C35.9304 38.0244 35.7423 37.9219 35.5104 37.9219C35.2784 37.9219 35.0903 38.0244 35.0903 38.151C35.0903 38.2775 35.2784 38.3801 35.5104 38.3801Z" fill="#FF6666"/>
                            <path opacity="0.35" d="M30.5083 35.1344C30.5083 35.2871 30.3173 35.3635 30.0882 35.3635C29.8591 35.3635 29.6682 35.2489 29.6682 35.1344C29.6682 34.9816 29.8591 34.9053 30.0882 34.9053C30.3173 34.9053 30.5083 35.0198 30.5083 35.1344Z" fill="#FF6666"/>
                            <path opacity="0.35" d="M23.7879 38.3801C24.0199 38.3801 24.208 38.2775 24.208 38.151C24.208 38.0244 24.0199 37.9219 23.7879 37.9219C23.556 37.9219 23.3679 38.0244 23.3679 38.151C23.3679 38.2775 23.556 38.3801 23.7879 38.3801Z" fill="#FF6666"/>
                            <path opacity="0.35" d="M31.8829 36.1657C32.0938 36.1657 32.2647 36.0632 32.2647 35.9366C32.2647 35.8101 32.0938 35.7075 31.8829 35.7075C31.672 35.7075 31.501 35.8101 31.501 35.9366C31.501 36.0632 31.672 36.1657 31.8829 36.1657Z" fill="#FF6666"/>
                            <path opacity="0.35" d="M39.0232 36.5855C39.0232 36.7001 38.8705 36.8147 38.6414 36.8147C38.4504 36.8147 38.2595 36.7001 38.2595 36.5855C38.2595 36.471 38.4123 36.3564 38.6414 36.3564C38.8323 36.3946 39.0232 36.471 39.0232 36.5855Z" fill="#FF6666"/>
                            <path opacity="0.35" d="M34.6321 36.7386C34.6321 36.9295 34.403 37.044 34.0976 37.044C33.7921 37.044 33.563 36.8913 33.563 36.7386C33.563 36.5477 33.7921 36.4331 34.0976 36.4331C34.403 36.4331 34.6321 36.5858 34.6321 36.7386Z" fill="#FF6666"/>
                            <path opacity="0.35" d="M37.1523 36.7C37.1523 36.891 36.9232 37.0055 36.6177 37.0055C36.3122 37.0055 36.0831 36.8528 36.0831 36.7C36.0831 36.5091 36.3122 36.3946 36.6177 36.3946C36.885 36.3564 37.1523 36.5091 37.1523 36.7Z" fill="#FF6666"/>
                            <path d="M20.0076 49.5308C20.084 50.0272 20.9622 55.7547 26.1552 58.3131C27.0335 58.7331 30.7755 60.4132 34.823 58.6185C39.9778 56.3275 40.7415 50.5235 40.7797 50.2181C42.918 50.5617 45.0181 50.9054 47.1564 51.249C47.08 52.28 46.3545 60.7568 39.0614 65.5298C33.4102 69.2336 24.9715 69.9591 18.9767 65.0334C12.4854 59.7259 13.0963 51.1727 13.1727 50.3326C15.4256 50.0653 17.7166 49.798 20.0076 49.5308Z" fill="#511406"/>
                            </g>
                            <mask id="mask3_1_412" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="5" y="5" width="52" height="52">
                            <path d="M55.6676 36.4156C58.8273 22.6233 50.208 8.88098 36.4157 5.72122C22.6234 2.56146 8.88102 11.1808 5.72125 24.9731C2.56149 38.7654 11.1809 52.5078 24.9732 55.6675C38.7655 58.8273 52.5078 50.2079 55.6676 36.4156Z" fill="white"/>
                            </mask>
                            <g mask="url(#mask3_1_412)">
                            <path d="M25.3533 22.6102C27.1098 25.0158 28.9808 26.1613 30.1263 26.7341C31.3482 27.345 32.8756 28.1087 33.792 27.3832C34.7848 26.6195 34.4029 24.634 34.3266 24.4049C34.7084 25.2449 35.4339 26.5432 36.7321 27.7651C37.4195 28.4142 40.436 31.2398 42.6125 30.247C44.2926 29.4833 44.5598 26.8868 44.598 26.3522C44.9035 22.8393 42.2688 20.281 41.8106 19.861C41.8488 19.7464 42.8416 17.2263 41.4288 15.4698C39.9778 13.6752 37.2667 14.1334 36.5794 14.248C35.663 14.4007 34.9757 14.7062 34.5557 14.9735C34.5557 14.4771 34.4411 13.3315 33.6774 12.3388C32.0737 10.2387 29.2099 10.6587 28.9426 10.6969C28.4844 10.7732 26.728 11.0787 25.5825 12.6824C24.666 13.9807 24.666 15.3935 24.7042 15.8135C24.3988 15.5462 23.6351 15.0498 22.5659 14.9735C21.1531 14.8971 20.1985 15.7371 19.7021 16.119C19.3967 16.3481 17.7548 17.7609 17.8311 19.8992C17.8693 20.892 18.2511 21.6556 18.4802 22.0375C18.2511 22.1138 17.0293 22.4575 16.5711 23.5648C15.9219 25.0158 17.0674 26.5814 17.1056 26.6577C17.3729 27.0396 18.0984 27.7651 18.0984 27.7651C18.0984 27.7651 17.5638 30.667 19.3203 30.4761C21.0386 30.2852 20.8095 27.2687 20.8095 27.2687C21.344 27.1541 22.1459 26.925 22.9478 26.3904C24.8188 25.1304 25.277 23.1066 25.3533 22.6102Z" fill="#9B450A"/>
                            <path opacity="0.3" d="M42.6507 30.2468C44.3308 29.4831 44.598 26.8866 44.6362 26.352C44.9417 22.8391 42.307 20.2808 41.8488 19.8608C41.9634 25.2829 33.2956 19.2498 33.2956 19.2498C33.2956 19.2498 33.9447 20.0517 31.3101 21.8463C28.7136 23.641 24.4751 19.8608 24.4751 19.8608C21.115 22.1136 19.3203 19.6698 18.4803 17.6079C18.1366 18.2189 17.8693 18.9825 17.8693 19.8989C17.9075 20.8917 18.2894 21.6554 18.5185 22.0372C18.2894 22.1136 17.0675 22.4573 16.6093 23.5646C15.9601 25.0156 17.1057 26.5811 17.1438 26.6575C17.4111 27.0393 18.1366 27.7648 18.1366 27.7648C18.1366 27.7648 17.602 30.6668 19.3585 30.4759C21.0768 30.285 20.8477 27.2684 20.8477 27.2684C21.3822 27.1539 22.1841 26.9248 22.986 26.3902C24.8188 25.1301 25.2388 23.1064 25.3534 22.61C27.1098 25.0156 28.9808 26.1611 30.1264 26.7339C31.3482 27.3448 32.8756 28.1085 33.792 27.383C34.7848 26.6193 34.403 24.6337 34.3266 24.4046C34.7084 25.2447 35.4339 26.5429 36.7322 27.7648C37.4958 28.4139 40.4742 31.2396 42.6507 30.2468Z" fill="#261002"/>
                            </g>
                            <defs>
                            <linearGradient id="paint0_linear_1_412" x1="30.1614" y1="83.6059" x2="30.1614" y2="-2.7719" gradientUnits="userSpaceOnUse">
                            <stop offset="0.00911536" stop-color="white"/>
                            <stop offset="0.4131" stop-color="#D4AD8C"/>
                            <stop offset="1" stop-color="#D4AD8C"/>
                            </linearGradient>
                            <linearGradient id="paint1_linear_1_412" x1="21.0572" y1="50.7303" x2="13.5234" y2="-6.03465" gradientUnits="userSpaceOnUse">
                            <stop offset="0.00911536" stop-color="white"/>
                            <stop offset="0.4131" stop-color="#D4AD8C"/>
                            <stop offset="1" stop-color="#D4AD8C"/>
                            </linearGradient>
                            <linearGradient id="paint2_linear_1_412" x1="39.9061" y1="50.4063" x2="47.44" y2="-6.35873" gradientUnits="userSpaceOnUse">
                            <stop offset="0.00911536" stop-color="white"/>
                            <stop offset="0.4131" stop-color="#D4AD8C"/>
                            <stop offset="1" stop-color="#D4AD8C"/>
                            </linearGradient>
                            <linearGradient id="paint3_linear_1_412" x1="30.6152" y1="77.8224" x2="30.6152" y2="-38.2862" gradientUnits="userSpaceOnUse">
                            <stop offset="0.00911536" stop-color="white"/>
                            <stop offset="0.4131" stop-color="#D4AD8C"/>
                            <stop offset="1" stop-color="#D4AD8C"/>
                            </linearGradient>
                            <radialGradient id="paint4_radial_1_412" cx="0" cy="0" r="1" gradientTransform="matrix(-4.79759 0.0248142 0.0212497 3.73694 25.4442 34.3893)" gradientUnits="userSpaceOnUse">
                            <stop stop-color="white"/>
                            <stop offset="1" stop-color="#88A6B2"/>
                            </radialGradient>
                            <radialGradient id="paint5_radial_1_412" cx="0" cy="0" r="1" gradientTransform="matrix(4.93125 0.0248138 -0.0218212 3.73688 35.8901 34.1933)" gradientUnits="userSpaceOnUse">
                            <stop stop-color="white"/>
                            <stop offset="1" stop-color="#88A6B2"/>
                            </radialGradient>
                            <radialGradient id="paint6_radial_1_412" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(30.0907 39.7379) scale(8.00219 8.0022)">
                            <stop stop-color="white"/>
                            <stop offset="1" stop-color="#AED6E6"/>
                            </radialGradient>
                            <radialGradient id="paint7_radial_1_412" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(30.9809 41.491) scale(5.19138 5.98988)">
                            <stop stop-color="#701C19"/>
                            <stop offset="1" stop-color="#701C19" stop-opacity="0"/>
                            </radialGradient>
                            </defs>
                            </svg>

                                <!-- SVG END -->
                            </div>

                            <div class="user-info">
                                <strong>Blossom Menezes</strong>
                                <small>3 days ago</small>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 3 -->
                    <div class="testimonial-item">
                        <div class="testimonial-card">
                            <p>We've been sourcing from them for over a year now, and the consistency in quality and delivery is outstanding. Highly reliable and professional team.</p>
                            <div class="stars">★★★★★</div>
                        </div>
                        <div class="testimonial-user">
                           <div class="testimonial-avatar">
                                <!-- SVG START -->
                                <svg width="57" height="57" viewBox="0 0 57 57" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="28.2339" cy="29.0344" r="26.4338" fill="#FEC47F" stroke="white" stroke-width="2"/>
                                <mask id="mask0_1_368" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="0" y="0" width="57" height="57">
                                <path d="M28.0869 56.1738C43.5989 56.1738 56.1738 43.5989 56.1738 28.0869C56.1738 12.5749 43.5989 0 28.0869 0C12.5749 0 0 12.5749 0 28.0869C0 43.5989 12.5749 56.1738 28.0869 56.1738Z" fill="white"/>
                                </mask>
                                <g mask="url(#mask0_1_368)">
                                <path d="M37.9237 41.8173C37.9237 41.8173 32.2728 35.12 17.7898 40.3523C17.7898 40.3523 14.9435 26.7483 17.2038 21.223C19.3804 15.6978 33.0681 14.1909 36.5005 17.1628C39.9329 20.1347 37.9237 41.8173 37.9237 41.8173Z" fill="#202810"/>
                                <path opacity="0.5" d="M37.9237 41.8173C37.9237 41.8173 32.2728 35.12 17.7898 40.3523C17.7898 40.3523 14.9435 26.7483 17.2038 21.223C19.3804 15.6978 33.0681 14.1909 36.5005 17.1628C39.9329 20.1347 37.9237 41.8173 37.9237 41.8173Z" fill="#0D1104"/>
                                <path d="M32.3146 38.2172C32.2727 43.7425 32.2727 46.547 32.9425 47.8028C34.9517 51.6956 43.3652 51.1096 44.9977 50.984C44.8721 51.7375 42.9466 61.5323 34.2401 65.0065C28.9241 67.1413 24.1522 65.7181 22.6872 65.2577C13.3947 62.2439 10.046 52.7002 9.62741 51.4026C11.1762 51.6119 19.4641 52.5328 21.85 48.5562C22.7291 47.0912 22.8128 44.1193 22.8965 38.1754C22.8965 37.1708 22.8965 36.2918 22.8965 35.7057C23.1058 35.4127 24.7801 33.3198 27.5428 33.3198C30.4728 33.3198 32.1472 35.7057 32.3565 35.9569C32.3565 36.5429 32.3565 37.2964 32.3146 38.2172Z" fill="url(#paint0_linear_1_368)"/>
                                <path opacity="0.3" d="M22.8964 38.2169C22.8964 37.2123 22.8964 36.3333 22.8964 35.7473C23.1057 35.4542 24.7801 33.3613 27.5427 33.3613C30.4728 33.3613 32.1471 35.7473 32.3564 35.9984C32.3564 36.5426 32.3146 37.296 32.3146 38.2169C32.2727 40.9795 32.2727 43.0724 32.3564 44.6212C30.5984 46.463 27.0404 49.4349 23.608 47.342C23.2313 47.0908 22.8546 46.8397 22.5197 46.5467C22.7709 44.7886 22.8546 42.1516 22.8964 38.2169Z" fill="#281605"/>
                                <path opacity="0.3" d="M16.4922 58.0158C17.0363 57.6391 17.5805 57.2624 18.1246 56.8438C17.9572 54.9602 17.7898 53.0347 17.6223 51.1511C19.2967 50.7743 20.3013 50.1465 20.971 49.5605C21.0547 49.7279 23.3569 53.3696 27.7102 53.2858C30.4728 53.244 33.0262 51.6952 34.3238 49.2256C35.0772 49.7279 36.2074 50.2302 37.8399 50.4395C37.9236 52.658 37.9655 54.8765 38.0492 57.1368C38.5515 57.388 39.0119 57.6391 39.5142 57.8903C38.5515 60.8622 36.7097 63.4155 34.2401 65.0062C28.8822 68.3967 23.2732 65.5503 22.6872 65.2573C19.9245 63.7504 17.7479 61.1552 16.4922 58.0158Z" fill="#281605"/>
                                <path d="M38.4259 30.2222C38.1747 32.1895 38.5933 33.8639 39.3467 33.9476C40.1002 34.0313 40.9374 32.5663 41.2304 30.5989C41.4815 28.6316 41.0629 26.9572 40.3095 26.8735C39.5142 26.7479 38.677 28.2548 38.4259 30.2222Z" fill="url(#paint1_linear_1_368)"/>
                                <path d="M18.0828 30.222C18.3339 32.1894 17.8316 33.8637 16.9107 33.9893C15.9898 34.1148 15.0271 32.6079 14.7759 30.6825C14.5248 28.7151 15.0271 27.0408 15.948 26.9152C16.8689 26.7896 17.8316 28.2547 18.0828 30.222Z" fill="url(#paint2_linear_1_368)"/>
                                <path d="M16.9526 29.4687C16.9945 30.1384 17.5386 36.5009 20.2594 39.431C20.3431 39.5565 21.6826 40.8123 22.9383 41.7332C23.9429 42.4448 24.4034 42.7796 25.0731 43.0726C25.7847 43.4075 26.4126 43.7005 27.2497 43.7424C28.3799 43.8261 29.2171 43.4912 30.0543 43.1564C30.5566 42.9471 31.1844 42.654 32.189 41.9843C33.7378 40.9379 34.9517 39.8077 35.5795 39.0124C38.9701 34.994 39.2631 30.1384 39.3468 28.5478C39.3886 28.0455 39.3886 27.6269 39.3886 27.3758C39.3886 25.7852 39.1794 24.4876 38.9701 23.6085C38.5515 21.7249 37.9655 19.0041 35.6214 16.7438C35.4121 16.5763 34.6168 15.8229 33.4029 15.1532C32.8169 14.8602 30.6403 13.73 27.5428 13.73C26.3707 13.73 24.0267 13.8137 21.7245 15.2787C20.6361 15.9903 19.9664 16.7856 19.6734 17.1205C16.3666 21.1808 16.7852 27.3339 16.9526 29.4687Z" fill="url(#paint3_linear_1_368)"/>
                                <path opacity="0.3" d="M21.7244 15.3209C24.0266 13.814 26.3707 13.7721 27.5427 13.7721C30.6402 13.7303 32.8169 14.8604 33.4029 15.1953C34.6586 15.865 35.4121 16.6185 35.6214 16.7859C37.9654 19.0044 38.5933 21.7671 38.97 23.6507C39.1793 24.5716 39.3886 25.8273 39.3886 27.4179C39.3886 27.7109 39.3886 28.0877 39.3468 28.59C39.3049 29.2178 39.263 30.348 38.97 31.7293C38.8863 31.6038 38.8026 31.4782 38.7189 31.3526C38.7189 31.3526 33.9889 24.9064 33.5285 22.3531C32.482 22.9391 31.2681 23.567 29.9286 24.153C27.5846 25.1157 25.4498 25.6599 23.6499 25.9529C23.9429 25.032 24.2359 24.1111 24.5708 23.2321C23.6499 24.0274 22.729 24.8227 21.7244 25.618C20.0919 26.9156 18.4595 28.0877 16.9107 29.176C16.7433 26.7482 16.4921 21.0555 19.6315 17.2882C19.9664 16.8278 20.6361 16.0743 21.7244 15.3209Z" fill="#281605"/>
                                <path opacity="0.59" d="M36.2911 30.0541C36.2911 29.803 36.2911 29.1751 35.8307 28.5891C35.7888 28.5472 35.3284 27.9612 34.5749 27.7938C33.1099 27.4589 31.31 28.9239 30.9751 30.5146C30.8914 30.8076 30.8077 31.3517 31.0589 31.854C31.6867 32.9423 33.6541 32.6493 33.9052 32.6075C34.3657 32.5238 34.9517 32.44 35.4958 31.9377C36.2493 31.2262 36.2911 30.2634 36.2911 30.0541Z" fill="url(#paint4_radial_1_368)"/>
                                <path d="M31.6866 29.887C31.6866 30.8497 32.3564 31.645 33.1935 31.645C34.0307 31.645 34.7004 30.8497 34.7004 29.887C34.7004 28.9242 34.0307 28.1289 33.1935 28.1289C32.3564 28.1289 31.6866 28.9242 31.6866 29.887Z" fill="#603F0A"/>
                                <path d="M30.8914 31.1013C30.8914 30.892 30.8914 30.599 30.9751 30.2223C31.2681 28.9247 32.3565 27.8782 33.5703 27.6271C33.8634 27.5433 34.6587 27.3759 35.4958 27.8364C36.2493 28.2549 36.5841 28.9247 36.6679 29.2177C37.0864 29.1758 37.3795 29.4688 37.3795 29.72C37.3795 29.9293 37.1283 30.1386 36.7934 30.1804C36.9609 30.2223 37.1702 30.306 37.3795 30.4316C37.6306 30.599 37.9236 30.7664 37.9236 30.9339C37.8817 31.2269 37.0864 31.3525 37.0446 31.3525C36.7934 31.3943 36.626 31.3943 36.5004 31.3525C36.7097 31.5617 36.7934 31.8129 36.7097 32.0222C36.626 32.2733 36.1656 32.4408 35.7888 32.1896C35.6214 32.3152 35.3703 32.4408 35.1191 32.5663C34.1982 32.9849 33.3611 32.8593 32.9006 32.7338C34.2819 32.7756 35.454 32.0222 35.7051 31.0176C35.7051 30.9757 35.9563 30.0967 35.454 29.3433C34.7842 28.3387 33.3611 28.5898 33.1936 28.6317C32.9425 28.6735 32.4402 28.7991 31.9797 29.2177C31.5612 29.5944 31.3519 29.9711 31.2263 30.2641C31.0588 30.5571 30.9333 30.8502 30.8914 31.1013Z" fill="#0D1104"/>
                                <path d="M37.0027 26.7477C37.1283 26.2873 35.4121 24.9897 33.4866 24.7804C33.1936 24.7385 31.2681 24.5292 30.8496 25.5338C30.724 25.8687 30.724 26.2873 30.9333 26.5803C31.3519 27.2082 32.2309 26.9152 34.1982 26.7896C36.2911 26.7477 36.919 26.9989 37.0027 26.7477Z" fill="#202810"/>
                                <path opacity="0.59" d="M19.9246 29.8881C19.9246 29.637 19.9246 29.0091 20.385 28.4231C20.4269 28.3812 20.8873 27.7952 21.6826 27.6278C23.1895 27.2929 25.0313 28.7579 25.408 30.3485C25.4917 30.6416 25.6173 31.1857 25.2824 31.688C24.6127 32.7763 22.6035 32.4833 22.3523 32.4415C21.8919 32.3577 21.264 32.274 20.7199 31.7717C19.9664 31.0601 19.9246 30.0974 19.9246 29.8881Z" fill="url(#paint5_radial_1_368)"/>
                                <path d="M22.7291 31.646C23.5614 31.646 24.236 30.8589 24.236 29.8879C24.236 28.917 23.5614 28.1299 22.7291 28.1299C21.8969 28.1299 21.2222 28.917 21.2222 29.8879C21.2222 30.8589 21.8969 31.646 22.7291 31.646Z" fill="#603F0A"/>
                                <path d="M25.4499 30.8928C25.4499 30.6835 25.4499 30.3905 25.3662 30.0138C25.0732 28.7162 23.943 27.6697 22.6873 27.4186C22.3524 27.3349 21.5571 27.1674 20.7199 27.6279C19.9665 28.0464 19.6316 28.7162 19.506 29.0092C19.0456 28.9673 18.7526 29.2603 18.7526 29.5115C18.7526 29.7208 19.0037 29.9301 19.3804 29.9719C19.213 30.0138 19.0037 30.0975 18.7944 30.2231C18.5433 30.3905 18.2084 30.5579 18.2503 30.7254C18.2921 31.0184 19.0874 31.144 19.1712 31.144C19.4223 31.1858 19.5897 31.1858 19.7572 31.144C19.5479 31.3532 19.4642 31.6044 19.5479 31.8137C19.6316 32.0648 20.092 32.2323 20.5106 31.9811C20.6781 32.1067 20.9292 32.2323 21.1804 32.3578C22.1431 32.7764 23.0221 32.6509 23.4826 32.5253C22.0594 32.5671 20.8873 31.8137 20.5943 30.8091C20.5943 30.7672 20.3432 29.8882 20.8455 29.1348C21.5571 28.1302 22.9803 28.3813 23.1896 28.4232C23.4826 28.465 23.943 28.5906 24.4453 29.0092C24.8639 29.3859 25.115 29.7626 25.2406 30.0556C25.3243 30.3486 25.408 30.6835 25.4499 30.8928Z" fill="#0D1104"/>
                                <path d="M19.4223 26.7069C19.2967 26.2464 20.8874 24.9907 22.6873 24.7814C22.9803 24.7395 24.7802 24.5721 25.1569 25.5348C25.2825 25.8278 25.2825 26.2883 25.0732 26.5813C24.6965 27.1673 23.8593 26.8743 22.0175 26.7906C20.092 26.7069 19.506 26.9999 19.4223 26.7069Z" fill="#202810"/>
                                <path d="M31.4356 38.3435C30.9333 38.6365 29.7194 39.2225 28.0869 39.1806C26.5382 39.1388 25.408 38.5528 24.9057 38.2598" stroke="#281605" stroke-miterlimit="10" stroke-linecap="round"/>
                                <path d="M26.7474 36.5852C26.7893 36.9619 27.6265 37.213 28.2962 37.213C28.9659 37.213 29.8449 36.92 29.8868 36.5433C29.8868 36.4177 29.6357 36.1666 29.0496 35.6643C28.5055 35.2038 28.3799 35.1201 28.2125 35.1201C28.045 35.1201 27.9613 35.2457 27.4172 35.748C26.7893 36.4177 26.7474 36.4596 26.7474 36.5852Z" fill="url(#paint6_radial_1_368)"/>
                                <path d="M38.6771 25.4924C38.384 31.5619 38.091 37.6313 37.798 43.6589C39.0538 40.8544 39.8491 38.4266 40.3514 36.6686C40.8537 34.9943 41.063 33.8222 41.1467 33.5711C41.2304 33.1106 41.649 30.9759 41.8164 28.0039C41.9001 26.2877 41.9001 24.1111 41.649 21.5996C41.0211 22.6042 40.3095 23.6088 39.3886 24.6553C39.1375 24.9901 38.9282 25.2413 38.6771 25.4924Z" fill="#202810"/>
                                <path d="M17.12 25.4507C17.413 31.5201 17.706 37.5896 17.999 43.6172C16.4922 41.1057 15.7387 39.0965 15.3201 37.7152C14.9015 36.3757 14.5667 34.9944 14.4411 34.5758C14.1062 33.1945 13.8969 32.0643 13.8132 31.6039C13.2691 28.3808 13.5621 24.781 13.6876 23.3159C14.3155 23.4415 15.4038 23.7764 16.3666 24.6554C16.7014 24.9065 16.9526 25.1995 17.12 25.4507Z" fill="#202810"/>
                                <path d="M34.0727 19.8412C33.2774 20.6784 32.0216 21.8085 30.138 22.7294C27.8776 23.8596 25.7847 24.1526 24.5708 24.2363C25.3661 22.8131 26.1196 21.3899 26.9149 19.9668C26.4545 20.3853 25.5754 21.1388 24.4453 22.0597C19.1711 26.2036 13.311 29.1337 13.1854 28.9663C13.1435 28.757 13.1017 28.6314 13.1435 28.3803C13.2272 27.6687 12.6831 23.5247 14.483 18.2924C15.3202 15.8228 15.7806 14.567 16.9526 13.1439C21.85 7.24184 31.2682 8.83246 32.189 8.99989C35.1191 9.54405 36.333 10.7579 36.5842 11.0928C36.8353 11.3858 37.505 12.0974 37.7981 13.1857C38.0911 14.1903 38.1329 15.6135 38.1329 15.6135C38.6771 15.8228 39.4305 16.2414 40.1421 17.0367C41.2304 18.2087 41.4397 19.5482 41.5653 20.4272C42.1513 24.32 40.0165 28.7989 39.5561 29.7197C39.598 29.636 34.6168 23.0643 34.0727 19.8412Z" fill="#202810"/>
                                <path opacity="0.5" d="M13.1854 29.0081C13.1435 28.7988 13.1017 28.6733 13.1435 28.4221C13.2272 27.9198 12.9761 25.8687 13.3947 22.8968C14.0644 22.7712 15.069 22.5201 16.2829 22.2271C21.0966 20.9713 24.4034 19.3389 25.115 18.9621C26.3289 18.3761 27.9195 17.4971 29.7194 16.2832C29.3427 17.5808 29.0078 18.9203 28.6311 20.2179C29.1753 20.2179 29.845 20.2179 30.5566 20.0504C33.0262 19.5481 34.6168 18.0831 35.3284 17.3297C36.2493 20.6365 38.3422 22.4364 39.8491 22.1852C40.1003 22.1434 40.8956 21.9341 41.6072 20.6365C42.0257 24.4456 40.0165 28.757 39.598 29.636C39.598 29.636 34.6587 23.0642 34.0727 19.8412C33.2774 20.6783 32.0216 21.8085 30.138 22.7294C27.8776 23.8596 25.7847 24.1526 24.5708 24.2363C25.3661 22.8131 26.1196 21.3899 26.9149 19.9667C26.4545 20.3853 25.5754 21.1388 24.4453 22.0596C19.1293 26.2455 13.2691 29.1337 13.1854 29.0081Z" fill="#0D1104"/>
                                <path d="M34.9516 49.4355C34.7842 49.8541 33.4866 53.0354 29.9287 54.1237C27.752 54.7934 25.0312 54.5423 23.2732 53.1191C23.2732 53.1191 22.8546 52.7842 20.5105 49.4355C20.092 49.6867 19.5897 49.9797 19.0455 50.2309C18.6688 50.3983 18.3339 50.5239 18.0409 50.6076C18.2921 52.8679 18.5013 55.0864 18.7525 57.3468L16.241 59.3978C16.241 59.3978 20.0082 68.3136 28.1706 67.7276C36.333 67.1416 40.2676 59.2304 40.2676 59.2304C40.2676 59.2304 38.384 57.7653 37.5887 57.5142L37.505 49.7704C36.626 49.6867 35.7888 49.5611 34.9516 49.4355Z" fill="#352828"/>
                                </g>
                                <defs>
                                <linearGradient id="paint0_linear_1_368" x1="27.3278" y1="84.6607" x2="27.3278" y2="-5.66736" gradientUnits="userSpaceOnUse">
                                <stop offset="0.00911536" stop-color="white"/>
                                <stop offset="0.4131" stop-color="#C49658"/>
                                <stop offset="1" stop-color="#C49658"/>
                                </linearGradient>
                                <linearGradient id="paint1_linear_1_368" x1="37.1023" y1="50.8387" x2="45.7014" y2="-13.9258" gradientUnits="userSpaceOnUse">
                                <stop offset="0.00911536" stop-color="white"/>
                                <stop offset="0.4131" stop-color="#C49658"/>
                                <stop offset="1" stop-color="#C49658"/>
                                </linearGradient>
                                <linearGradient id="paint2_linear_1_368" x1="19.1539" y1="50.873" x2="10.5583" y2="-13.8919" gradientUnits="userSpaceOnUse">
                                <stop offset="0.00911536" stop-color="white"/>
                                <stop offset="0.4131" stop-color="#C49658"/>
                                <stop offset="1" stop-color="#C49658"/>
                                </linearGradient>
                                <linearGradient id="paint3_linear_1_368" x1="28.1245" y1="81.5424" x2="28.1245" y2="-51.2612" gradientUnits="userSpaceOnUse">
                                <stop offset="0.00911536" stop-color="white"/>
                                <stop offset="0.4131" stop-color="#C49658"/>
                                <stop offset="1" stop-color="#C49658"/>
                                </linearGradient>
                                <radialGradient id="paint4_radial_1_368" cx="0" cy="0" r="1" gradientTransform="matrix(4.97933 0.0247654 -0.0221399 3.75103 33.5621 32.0098)" gradientUnits="userSpaceOnUse">
                                <stop stop-color="white"/>
                                <stop offset="1" stop-color="#88A6B2"/>
                                </radialGradient>
                                <radialGradient id="paint5_radial_1_368" cx="0" cy="0" r="1" gradientTransform="matrix(-5.11804 0.0247652 0.0227331 3.751 22.7166 31.8151)" gradientUnits="userSpaceOnUse">
                                <stop stop-color="white"/>
                                <stop offset="1" stop-color="#88A6B2"/>
                                </radialGradient>
                                <radialGradient id="paint6_radial_1_368" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(27.9921 40.3495) rotate(180) scale(4.93428 6.33981)">
                                <stop stop-color="#701C19"/>
                                <stop offset="1" stop-color="#701C19" stop-opacity="0"/>
                                </radialGradient>
                                </defs>
                                </svg>

                                <!-- SVG END -->
                            </div>

                            <div class="user-info">
                                <strong>Jason Menezes</strong>
                                <small>1 day ago</small>
                            </div>
                        </div>
                    </div>

                    <!-- CARD 4 -->
                    <div class="testimonial-item">
                        <div class="testimonial-card">
                            <p>Excellent service and authentic products. Our customers love the quality and freshness. Will continue ordering from them for all our wholesale needs.</p>
                            <div class="stars">★★★★★</div>
                        </div>
                        <div class="testimonial-user">
                           <div class="testimonial-avatar">
                                <!-- SVG START -->
                                <svg width="60" height="61" viewBox="0 0 60 61" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="29.4143" cy="27.0473" r="26.0473" fill="#FEBABC" stroke="white" stroke-width="2"/>
                                <mask id="mask0_1_474" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="5" y="5" width="50" height="50">
                                <path d="M53.4682 36.2249C56.6722 23.062 48.599 9.79408 35.4362 6.59008C22.2733 3.38607 9.00537 11.4593 5.80136 24.6221C2.59736 37.785 10.6706 51.0529 23.8334 54.2569C36.9963 57.4609 50.2642 49.3877 53.4682 36.2249Z" fill="white"/>
                                </mask>
                                <g mask="url(#mask0_1_474)">
                                <path d="M23.1319 39.1003C23.2415 42.683 23.2781 44.4743 22.7663 45.7538C21.5599 48.6418 17.5386 49.5923 15.8569 49.9214C16.0397 50.8719 16.3687 52.2245 17.0633 53.7233C17.6117 54.8932 19.403 58.7317 23.6802 60.7424C28.323 62.9358 32.7831 61.5101 34.0626 61.0714C41.2644 58.4393 43.2751 50.8353 43.4213 50.1407C42.4708 50.031 41.0085 49.702 39.4731 48.8246C38.4495 48.2397 37.3527 47.6182 36.585 46.4484C35.7077 45.0958 35.7442 43.2313 35.8904 39.5756C35.927 38.2961 36.0001 37.2725 36.0732 36.5413C34.3185 36.1392 32.0153 35.8102 29.3101 35.8833C26.8242 35.9198 24.7038 36.2854 23.0588 36.6875C23.0222 37.2359 23.0953 38.0767 23.1319 39.1003Z" fill="url(#paint0_linear_1_474)"/>
                                <path opacity="0.3" d="M35.8173 39.5385C35.8538 38.259 35.927 37.2354 36.0001 36.5042C34.2453 36.1021 31.9422 35.7731 29.2369 35.8462C26.751 35.8827 24.6307 36.2483 22.9856 36.6504C23.0222 37.2354 23.0953 38.0762 23.0953 39.0998C23.1684 41.476 23.2049 43.048 23.0953 44.2178C23.6802 44.62 24.2286 44.9855 24.8135 45.3877C24.8135 45.5339 24.7404 45.8995 24.9963 46.2285C25.3253 46.6672 26.0199 46.8134 26.6413 46.521C26.6413 46.5941 26.6048 47.837 27.4822 48.4585C28.3595 49.0434 29.7487 48.8606 30.5896 47.8005C30.7723 48.166 30.9551 48.3123 31.1014 48.3488C31.796 48.6413 32.9658 47.9467 33.9163 46.521C34.6109 46.0823 35.2689 45.607 35.9635 45.1683C35.8173 42.6093 35.7807 40.5986 35.8173 39.5385Z" fill="#07031E"/>
                                <path opacity="0.3" d="M39.4001 48.7872C38.8517 48.4582 38.2668 48.1292 37.7184 47.7271C37.097 48.4216 36.2927 49.1528 35.3422 49.8474C33.3315 51.3097 31.394 52.1139 29.9317 52.5526C29.0543 52.3333 28.1038 52.0774 27.0802 51.6387C24.3749 50.542 22.4008 49.0066 21.1213 47.7636C20.4267 48.2389 19.4762 48.8238 18.2698 49.2625C17.3194 49.5915 16.4054 49.7743 15.7839 49.8839C15.9667 50.8344 16.2957 52.1871 16.9903 53.6859C17.5387 54.8558 19.33 58.6943 23.6072 60.705C28.25 62.8984 32.7101 61.4727 33.9896 61.034C41.1914 58.4018 43.2021 50.7979 43.3483 50.1033C42.4344 49.9936 40.9721 49.6646 39.4001 48.7872Z" fill="#07031E"/>
                                <path d="M20.7923 32.4828C21.0116 34.3837 20.5729 35.9923 19.7687 36.1385C18.9644 36.2482 18.1601 34.8224 17.9408 32.9214C17.7214 31.0205 18.1601 29.4119 18.9644 29.2657C19.7321 29.156 20.5729 30.5818 20.7923 32.4828Z" fill="url(#paint1_linear_1_474)"/>
                                <path d="M38.413 32.1175C38.1936 34.0185 38.6323 35.627 39.4366 35.7733C40.2408 35.8829 41.0451 34.4572 41.2644 32.5562C41.4838 30.6552 41.0451 29.0467 40.2408 28.9005C39.4366 28.7908 38.6323 30.2165 38.413 32.1175Z" fill="url(#paint2_linear_1_474)"/>
                                <path d="M39.4001 32.1176C39.0346 37.5281 37.4626 40.6355 36.5486 41.7688C35.8541 42.6462 34.9401 43.4505 34.9401 43.4505C34.0993 44.1816 33.6606 44.5837 32.9295 44.9128C31.8693 45.3514 30.9553 45.3514 30.1511 45.3149C29.4565 45.3149 28.5791 45.2783 27.5189 44.8396C26.7512 44.5106 26.276 44.1085 25.3255 43.3408C25.033 43.0849 24.046 42.2806 23.2783 41.4032C20.3171 38.0034 20.0978 33.0681 19.9881 31.2768C19.9515 30.8016 19.9515 30.3994 19.9515 30.1435C19.9515 28.6081 20.1343 27.3652 20.3171 26.4878C20.6827 24.6599 21.1945 22.0278 23.2417 19.8709C23.4245 19.6881 24.0825 18.9935 25.1793 18.3355C25.6545 18.043 27.5921 16.9463 30.2608 16.9828C31.2844 16.9828 33.3316 17.0559 35.3057 18.4817C36.2562 19.1763 36.8411 19.944 37.097 20.273C39.9119 24.075 39.5098 30.0704 39.4001 32.1176Z" fill="url(#paint3_linear_1_474)"/>
                                <path opacity="0.3" d="M35.2326 18.4446C33.2585 16.9823 31.2113 16.9457 30.1877 16.9457C27.519 16.9092 25.618 18.0059 25.1062 18.2983C24.046 18.9564 23.3514 19.651 23.1687 19.8338C21.1214 21.9907 20.6096 24.6593 20.2441 26.4507C20.0978 27.1818 19.9516 28.1689 19.915 29.3387C20.5 28.9366 21.487 28.1323 22.2547 26.8162C22.7665 25.9023 23.0224 25.0249 23.0955 24.4034C23.6805 24.4034 24.8503 24.2938 26.0933 23.5626C27.2265 22.9046 27.8846 22.0638 28.177 21.5885C28.9813 22.1369 30.078 22.7218 31.4672 23.2336C33.1123 23.8185 34.6112 24.0013 35.7079 24.0379C35.6713 24.3303 35.6713 25.0615 36.1466 25.8292C36.6584 26.67 37.3895 27.0356 37.6454 27.1453C37.7551 27.4012 37.9013 27.6936 38.0476 27.9861C38.4862 28.7903 38.9615 29.4849 39.4002 30.0333C39.4367 27.2915 39.1443 23.1605 36.9508 20.2359C36.768 19.8703 36.2197 19.1392 35.2326 18.4446Z" fill="#07031E"/>
                                <path opacity="0.67" d="M36.1099 29.8503C36.1099 29.7772 36.1098 29.5944 36.0002 29.4116C35.9636 29.3385 35.8905 29.2653 35.7443 29.1191C35.3787 28.7901 34.94 28.717 34.9035 28.6804C34.0992 28.4976 33.1121 28.8267 32.6734 29.4847C32.5638 29.6309 32.4541 29.8137 32.4541 30.0331C32.4541 30.6545 33.2584 31.1298 33.8798 31.276C34.611 31.4222 35.2325 31.1298 35.5249 30.9104C35.7077 30.7642 35.8174 30.6545 35.8539 30.5814C35.9271 30.5449 36.1464 30.2524 36.1099 29.8503Z" fill="url(#paint4_radial_1_474)"/>
                                <path d="M35.3403 29.8496C35.3403 30.3975 34.8655 30.7993 34.2811 30.7993C33.6966 30.7993 33.2218 30.3609 33.2218 29.8496C33.2218 29.3017 33.6966 28.8999 34.2811 28.8999C34.8655 28.8999 35.3403 29.3382 35.3403 29.8496Z" fill="#2C2960"/>
                                <path d="M31.9058 30.2521C31.7961 30.179 32.0154 29.7403 32.2348 29.4479C32.5638 28.9726 33.0025 28.7898 33.1853 28.7167C33.8433 28.4243 34.4282 28.4974 34.6476 28.4974C34.94 28.5339 35.525 28.6071 36.0002 29.0092C36.4754 29.4479 36.6948 30.1059 36.5851 30.179C36.512 30.2521 36.2561 29.8866 35.7443 29.5941C34.9766 29.1554 33.8799 29.0823 33.0025 29.4844C32.3444 29.7769 32.0154 30.3253 31.9058 30.2521Z" fill="#150D26"/>
                                <path d="M37.2065 27.803C37.4259 27.474 36.6216 26.3773 35.598 25.8289C34.7206 25.3537 33.8798 25.3902 33.5873 25.4268C33.0755 25.4633 32.0519 25.5364 31.7595 26.1945C31.6498 26.4504 31.6132 26.8525 31.8326 27.1084C32.1981 27.6202 33.039 27.2181 34.5013 27.3278C36.2195 27.4374 37.0237 28.0955 37.2065 27.803Z" fill="#23233F"/>
                                <path opacity="0.67" d="M23.4244 30.2165C23.4244 30.1434 23.4244 29.9606 23.5341 29.7778C23.5707 29.7047 23.6438 29.6316 23.79 29.4853C24.1556 29.1563 24.5943 29.0832 24.6308 29.0466C25.4351 28.8638 26.4222 29.1929 26.8608 29.8509C26.9705 29.9971 27.0802 30.1799 27.0802 30.3993C27.0802 31.0207 26.2759 31.1304 25.6544 31.2766C24.9233 31.4229 24.3018 31.496 24.0094 31.2766C23.8266 31.1304 23.7169 31.0207 23.6803 30.9476C23.6072 30.9111 23.4244 30.6186 23.4244 30.2165Z" fill="url(#paint5_radial_1_474)"/>
                                <path d="M24.2288 29.8506C24.2288 30.3985 24.7036 30.8002 25.288 30.8002C25.8724 30.8002 26.3473 30.3619 26.3473 29.8506C26.3473 29.3027 25.8724 28.9009 25.288 28.9009C24.7036 28.9009 24.2288 29.3392 24.2288 29.8506Z" fill="#2C2960"/>
                                <path d="M27.6285 30.2531C27.7382 30.18 27.5188 29.7413 27.2995 29.4489C26.9705 28.9736 26.5318 28.7908 26.349 28.7177C25.691 28.4252 25.106 28.4984 24.8867 28.4984C24.5942 28.5349 24.0093 28.608 23.5341 29.0102C23.0588 29.4489 22.8395 30.1069 22.9492 30.18C23.0223 30.2531 23.2782 29.8875 23.79 29.5951C24.5577 29.1564 25.6544 29.0833 26.5318 29.4854C27.1898 29.7779 27.5188 30.3262 27.6285 30.2531Z" fill="#150D26"/>
                                <path d="M22.2911 27.6576C22.1083 27.3286 22.9491 26.2684 24.0093 25.7932C24.9232 25.3545 25.7275 25.4641 26.0199 25.5007C26.5317 25.5738 27.5188 25.6835 27.7747 26.3781C27.8844 26.634 27.8844 27.0361 27.665 27.292C27.2629 27.7673 26.4221 27.3651 24.9963 27.3651C23.2781 27.3651 22.4739 27.9501 22.2911 27.6576Z" fill="#23233F"/>
                                <path d="M33.4047 38.8809C33.1123 39.2464 32.5639 39.9045 31.6134 40.3066C31.3575 40.4163 29.8221 41.0378 28.177 40.3066C27.2996 39.9045 26.7513 39.283 26.4954 38.954L33.4047 38.8809Z" fill="url(#paint6_radial_1_474)"/>
                                <path d="M31.2479 35.5906C31.2113 37.126 30.5167 37.9669 30.0049 37.9669C29.5297 37.9303 28.7985 37.2357 28.762 35.4444C28.7254 34.4939 28.9082 33.5068 29.0179 32.7391C29.2006 31.7521 29.3469 31.3865 29.4931 31.094C29.5297 30.9844 29.749 30.5457 30.0415 30.5822C30.1877 30.6188 30.2974 30.6188 30.4802 31.094C30.6264 31.4962 30.7361 32.008 30.8457 32.7026C31.1382 34.1649 31.2479 34.896 31.2479 35.5906Z" fill="url(#paint7_radial_1_474)"/>
                                <path d="M17.2097 14.3865C16.5517 15.2274 18.1967 17.4939 18.4161 17.7864C17.9774 17.8961 17.3194 18.152 16.6248 18.6638C16.1495 19.0659 15.3818 19.6508 15.4184 20.2723C15.4549 21.04 16.6613 21.8443 18.4161 22.0636C16.6613 24.4399 16.0033 25.9022 16.442 26.3774C16.6979 26.6699 17.3559 26.6333 18.4161 26.2677C18.4892 27.2548 18.6354 28.315 18.8182 29.4482C18.9645 30.2159 19.1107 30.9471 19.2935 31.6417C19.2935 31.6417 19.33 31.9707 19.6225 32.1169C19.8053 32.19 20.0246 32.19 20.1708 32.1169C20.4633 32.0073 20.5364 31.6417 20.573 31.3858C20.7558 30.2891 20.573 27.9859 20.5364 27.6204C20.902 27.4376 21.4504 27.1086 21.8891 26.4871C22.7664 25.2441 22.3277 23.8915 22.2181 23.6356C22.8761 23.5625 23.9363 23.3797 25.0696 22.8313C26.8609 21.9539 27.7383 20.6379 28.0307 20.0895C29.0543 20.7841 30.6629 21.6615 32.8197 22.283C34.4648 22.7582 35.9637 22.9044 37.0604 22.941C36.9873 23.0507 36.1465 24.4399 36.9507 25.7559C37.3894 26.4505 38.0475 26.7795 38.3765 26.8892C38.5227 30.9471 38.8517 31.861 39.1442 31.8976C39.5829 31.9341 40.1678 30.0332 40.3871 28.6805C40.5334 27.8397 40.5334 27.1086 40.5334 26.5968C40.7162 26.743 41.0817 27.072 41.6301 27.1817C42.0322 27.2548 42.9827 27.3645 43.2752 26.8892C43.5311 26.4871 43.1655 25.9022 42.0322 23.6356C41.7398 23.0141 41.4839 22.5023 41.3011 22.1367C42.1053 18.7369 42.2516 16.8725 41.6301 16.6166C41.3376 16.4703 40.8624 16.7628 40.2044 17.4208C37.8647 12.1931 36.183 9.67063 35.3057 9.92653C34.9035 10.0362 34.6476 10.7674 34.5745 12.0834C33.953 11.6813 33.1122 11.0964 32.1983 10.3287C30.1145 8.61046 29.5296 7.55029 28.9446 7.69652C28.4328 7.84275 28.0307 8.90292 28.2135 12.5587C27.4092 12.3759 26.276 12.0103 25.033 11.2792C23.9728 10.6577 23.5341 10.1459 23.2051 10.3287C22.8761 10.5115 22.7664 11.3888 23.7169 14.5693C22.803 14.4597 21.6331 14.35 20.244 14.2403C18.014 14.0575 17.4656 14.0575 17.2097 14.3865Z" fill="#333359"/>
                                <path d="M19.988 47.9831C21.4503 49.4454 23.4975 51.1636 26.2028 52.6625C27.5554 53.4302 28.8715 54.0151 30.0779 54.4538C31.0649 53.942 32.0886 53.3205 33.1853 52.5894C35.4884 51.0174 37.3163 49.3358 38.6689 47.8369C39.5463 48.2025 40.4602 48.5681 41.4838 48.9336C42.9461 49.482 44.5912 50.0304 45.2493 50.0304C45.2493 50.0304 40.972 63.8491 30.5166 63.118C25.5448 62.7889 21.9987 60.5589 20.2439 59.2063C16.0764 55.9892 14.3216 51.9314 13.6636 50.1035C15.7474 49.4454 17.8677 48.7143 19.988 47.9831Z" fill="#511406"/>
                                </g>
                                <mask id="mask1_1_474" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="5" y="5" width="50" height="50">
                                <path d="M53.4682 36.2249C56.6722 23.062 48.599 9.79408 35.4362 6.59008C22.2733 3.38607 9.00537 11.4593 5.80136 24.6221C2.59736 37.785 10.6706 51.0529 23.8334 54.2569C36.9963 57.4609 50.2642 49.3877 53.4682 36.2249Z" fill="white"/>
                                </mask>
                                <g mask="url(#mask1_1_474)">
                                <path d="M33.5143 44.9487C33.6239 45.9723 32.2348 47.2518 31.6498 47.0325C31.3574 46.9228 31.2477 46.4475 31.1746 45.9723C30.1875 47.5443 28.7618 48.0561 28.1769 47.6539C27.7016 47.3615 27.6285 46.4475 27.8113 45.5702C27.2264 45.9357 26.6415 45.9723 26.2759 45.6798C26.02 45.4605 25.9103 45.0584 25.9834 44.7659C26.1662 43.7423 28.1038 43.0111 29.7123 43.0477C31.2477 43.0111 33.4046 43.7423 33.5143 44.9487Z" fill="#333359"/>
                                </g>
                                <mask id="mask2_1_474" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="5" y="5" width="50" height="50">
                                <path d="M53.4682 36.2249C56.6722 23.062 48.599 9.79408 35.4362 6.59008C22.2733 3.38607 9.00537 11.4593 5.80136 24.6221C2.59736 37.785 10.6706 51.0529 23.8334 54.2569C36.9963 57.4609 50.2642 49.3877 53.4682 36.2249Z" fill="white"/>
                                </mask>
                                <g mask="url(#mask2_1_474)">
                                <path opacity="0.4" d="M43.4214 26.9619C43.6773 26.5597 43.3117 25.9748 42.1785 23.7082C41.886 23.0868 41.6301 22.575 41.4473 22.2094C42.2516 18.8095 42.3978 16.9451 41.7763 16.6892C41.4839 16.543 41.0086 16.8354 40.3506 17.4935C40.0947 16.9451 39.8388 16.4699 39.6194 15.9946C39.1807 15.8849 38.7055 15.7022 38.1937 15.5194C37.6819 15.3 37.2432 15.0807 36.8411 14.8613C36.9873 15.0441 38.084 16.4699 37.5722 17.8956C37.4991 18.1515 37.3163 18.6268 36.9142 18.8095C36.183 19.1751 34.9401 18.5171 33.9165 17.0913C33.7337 18.3343 33.1853 18.773 32.966 18.9192C31.7596 19.76 29.3102 19.102 27.3361 16.8354C27.1899 17.201 26.9705 17.7128 26.5684 18.2612C26.3491 18.6268 25.8373 19.3579 24.9599 19.9794C24.4115 20.3815 22.9127 21.4417 22.0353 20.8933C21.5235 20.5643 21.4138 19.8331 21.3772 19.6138C21.2676 18.8461 21.56 18.2612 21.6697 18.0784C20.6827 19.3579 19.2204 19.9428 18.0505 19.5407C17.4656 19.3213 17.0635 18.9192 16.8441 18.5902C16.771 18.6267 16.6979 18.6999 16.6248 18.7364C16.1495 19.1386 15.3818 19.7235 15.4184 20.345C15.4549 21.1127 16.6613 21.9169 18.4161 22.1363C16.6613 24.5125 16.0033 25.9748 16.442 26.4501C16.6979 26.7425 17.3559 26.706 18.4161 26.3404C18.4892 27.3274 18.6354 28.3876 18.8182 29.5209C18.9645 30.2886 19.1107 31.0197 19.2935 31.7143C19.2935 31.7143 19.33 32.0434 19.6225 32.1896C19.8053 32.2627 20.0246 32.2627 20.1708 32.1896C20.4633 32.0799 20.5364 31.7143 20.573 31.4584C20.7558 30.3617 20.573 28.0586 20.5364 27.693C20.902 27.5102 21.4504 27.1812 21.8891 26.5597C22.7664 25.3168 22.3277 23.9641 22.2181 23.7082C22.8761 23.6351 23.9363 23.4523 25.0696 22.904C26.8609 22.0266 27.7383 20.7105 28.0307 20.1622C29.0543 20.8568 30.6629 21.7341 32.8197 22.3556C34.4648 22.8309 35.9637 22.9771 37.0604 23.0136C36.9873 23.1233 36.1465 24.5125 36.9507 25.8286C37.3894 26.5232 38.0475 26.8522 38.3765 26.9619C38.5227 31.0197 38.8517 31.9337 39.1442 31.9702C39.5829 32.0068 40.1678 30.1058 40.3871 28.7532C40.5334 27.9124 40.5334 27.1812 40.5334 26.6694C40.7162 26.8156 41.0817 27.1446 41.6301 27.2543C42.1785 27.3274 43.129 27.4371 43.4214 26.9619Z" fill="#150D26"/>
                                </g>
                                <mask id="mask3_1_474" style="mask-type:luminance" maskUnits="userSpaceOnUse" x="5" y="5" width="50" height="50">
                                <path d="M53.4682 36.2249C56.6722 23.062 48.599 9.79408 35.4362 6.59008C22.2733 3.38607 9.00537 11.4593 5.80136 24.6221C2.59736 37.785 10.6706 51.0529 23.8334 54.2569C36.9963 57.4609 50.2642 49.3877 53.4682 36.2249Z" fill="white"/>
                                </mask>
                                <g mask="url(#mask3_1_474)">
                                <path opacity="0.4" d="M27.8479 45.5335C27.6651 46.4109 27.7382 47.3249 28.2134 47.6173C28.8349 48.0195 30.2241 47.5077 31.2112 45.9357C31.2477 46.4109 31.3574 46.8862 31.6864 46.9958C32.1982 47.1786 33.2949 46.2647 33.5143 45.3508C32.8928 45.6798 32.4907 45.6798 32.2348 45.5701C31.7961 45.3873 31.3574 44.839 31.3574 44.839C30.9187 45.5701 30.0413 45.826 29.493 45.497C29.0908 45.2776 28.8715 44.8024 28.908 44.2906C28.2866 44.7293 27.592 44.6196 27.3726 44.254C27.1898 43.9616 27.3726 43.5594 27.3726 43.4863C26.678 43.7788 26.1297 44.2175 26.0566 44.7658C26.02 45.0583 26.0931 45.4604 26.349 45.6798C26.678 45.9357 27.263 45.8991 27.8479 45.5335Z" fill="#150D26"/>
                                </g>
                                <defs>
                                <linearGradient id="paint0_linear_1_474" x1="29.5987" y1="76.6825" x2="29.5987" y2="4.79331" gradientUnits="userSpaceOnUse">
                                <stop offset="0.00911536" stop-color="white"/>
                                <stop offset="0.4131" stop-color="#C49658"/>
                                <stop offset="1" stop-color="#C49658"/>
                                </linearGradient>
                                <linearGradient id="paint1_linear_1_474" x1="21.9813" y1="52.4473" x2="13.6731" y2="-10.1517" gradientUnits="userSpaceOnUse">
                                <stop offset="0.00911536" stop-color="white"/>
                                <stop offset="0.4131" stop-color="#C49658"/>
                                <stop offset="1" stop-color="#C49658"/>
                                </linearGradient>
                                <linearGradient id="paint2_linear_1_474" x1="37.2161" y1="52.0896" x2="45.5243" y2="-10.5097" gradientUnits="userSpaceOnUse">
                                <stop offset="0.00911536" stop-color="white"/>
                                <stop offset="0.4131" stop-color="#C49658"/>
                                <stop offset="1" stop-color="#C49658"/>
                                </linearGradient>
                                <linearGradient id="paint3_linear_1_474" x1="29.7147" y1="81.0523" x2="29.7147" y2="-44.6291" gradientUnits="userSpaceOnUse">
                                <stop offset="0.00911536" stop-color="white"/>
                                <stop offset="0.4131" stop-color="#C49658"/>
                                <stop offset="1" stop-color="#C49658"/>
                                </linearGradient>
                                <radialGradient id="paint4_radial_1_474" cx="0" cy="0" r="1" gradientTransform="matrix(3.40601 0.0142973 -0.0142641 2.01972 34.2629 30.9723)" gradientUnits="userSpaceOnUse">
                                <stop stop-color="white"/>
                                <stop offset="1" stop-color="#88A6B2"/>
                                </radialGradient>
                                <radialGradient id="paint5_radial_1_474" cx="0" cy="0" r="1" gradientTransform="matrix(-3.38431 0.0142062 0.0141732 2.00685 25.2825 31.1117)" gradientUnits="userSpaceOnUse">
                                <stop stop-color="white"/>
                                <stop offset="1" stop-color="#88A6B2"/>
                                </radialGradient>
                                <radialGradient id="paint6_radial_1_474" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(29.1456 38.9376) scale(7.79684 7.79683)">
                                <stop stop-color="white"/>
                                <stop offset="1" stop-color="#88A6B2"/>
                                </radialGradient>
                                <radialGradient id="paint7_radial_1_474" cx="0" cy="0" r="1" gradientUnits="userSpaceOnUse" gradientTransform="translate(30.2583 49.1053) scale(3.38995 23.5853)">
                                <stop stop-color="#701C19"/>
                                <stop offset="1" stop-color="#701C19" stop-opacity="0"/>
                                </radialGradient>
                                </defs>
                                </svg>
                                <!-- SVG END -->
                            </div>

                            <div class="user-info">
                                <strong>Maria Santos</strong>
                                <small>2 days ago</small>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </div>
</section>

<!-- ================= FAQ SECTION ================= -->

<section class="faq-section">
    <div class="container">

        <h2 class="section-title text-center mb-5">
            Frequently Asked Questions
        </h2>

        <div class="faq-wrapper">

            <!-- FAQ ITEM -->
            <div class="faq-item active">
                <div class="faq-question">
                    <span> What is 7’s Trading Limited?</span>
                    <i class="bi bi-dash faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>
7’s Trading Limited is a UKbased supplier specializing in authentic Kerala and Indian grocery products, including rice, flour, spices, snacks, frozen foods, and beverages. We serve retailers, wholesalers, and ethnic food businesses across the UK and Ireland
                    </p>
                </div>
            </div>

            <!-- FAQ ITEM -->
            <div class="faq-item">
                <div class="faq-question">
                    <span>Where are you located?</span>
                    <i class="bi bi-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>
We are based in Stevenage, UK, and distribute products nationwide with reliable delivery networks.
                    </p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Do you supply to both retail and wholesale customers?</span>
                    <i class="bi bi-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>
Yes, we supply bulk orders for wholesalers, restaurants, and ethnic food distributors, as well as smaller quantities for local grocers.
                    </p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>What types of products do you offer?</span>
                    <i class="bi bi-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>
Our product range includes groceries, frozen foods, beverages, snacks, household items, and specialty Kerala products such as puttu powder, grated coconut, banana chips, and jackfruit
                    </p>
                </div>
            </div>

             <div class="faq-item">
                <div class="faq-question">
                    <span>Do you offer organic or healthfocused products?</span>
                    <i class="bi bi-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>
Yes, we provide fresh and organic items, including grains, honey, and healthoriented snacks.
                    </p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>How can I place an order?</span>
                    <i class="bi bi-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>
Orders can be placed via our website or by contacting us directly at sales@7strading.co.uk or 07923 449 586 or visit our website http://www.7strading.co.uk.
                    </p>
                </div>
            </div>

             <div class="faq-item">
                <div class="faq-question">
                    <span>Do you deliver across the UK and Ireland?</span>
                    <i class="bi bi-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>
Yes, we have a strong distribution network covering the UK and Ireland, ensuring timely and reliable deliveries.
                    </p>
                </div>
            </div>

             <div class="faq-item">
                <div class="faq-question">
                    <span>What is your delivery timeline?</span>
                    <i class="bi bi-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>
Most orders are delivered within 2–5 business days depending on location and order size.
                    </p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Can I become a distributor or partner with 7’s Trading?</span>
                    <i class="bi bi-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>
es, we welcome partnerships with ethnic food wholesalers, supermarkets, and specialty grocers. Contact us to discuss collaboration opportunities.
                    </p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <span>Do you provide bulk discounts for wholesale orders?</span>
                    <i class="bi bi-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>
Yes, we offer competitive pricing and discounts for bulk purchases. Please reach out for a customized quote.
                    </p>
                </div>
            </div>

             <div class="faq-item">
                <div class="faq-question">
                    <span>How can I contact customer service?</span>
                    <i class="bi bi-plus faq-icon"></i>
                </div>
                <div class="faq-answer">
                    <p>
You can reach us via email at sales@7strading.co.uk or call us at 07923 449 586 / 07886 196 422. We are happy to assist with product inquiries, orders, and delivery updates.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>


<!-- ================= HOW TO ORDER ================= -->

<section class="how-section py-5">
    <div class="container text-center">

        <h2 class="section-title mb-5">How to Order</h2>

        <div class="row g-5">

            <!-- STEP 1 -->
            <div class="col-md-4">
                <div class="step-box">
                    <div class="step-icon">
                        <i class="bi bi-search"></i>
                    </div>
                    <h6>1. Browse Catalog</h6>
                    <p>
                        Explore our extensive range of products across
                        Thekkans, Brahmins, Marias and Vishnu Bhavan.
                    </p>
                </div>
            </div>

            <!-- STEP 2 -->
            <div class="col-md-4">
                <div class="step-box">
                    <div class="step-icon">
                        <i class="bi bi-file-earmark-plus"></i>
                    </div>
                    <h6>2. Build Your Quote</h6>
                    <p>
                        Add products to your quote cart. No payment required
                        upfront — simply build your interest list.
                    </p>
                </div>
            </div>

            <!-- STEP 3 -->
            <div class="col-md-4">
                <div class="step-box">
                    <div class="step-icon">
                        <i class="bi bi-send"></i>
                    </div>
                    <h6>3. Request Pricing</h6>
                    <p>
                        Submit your quote request. Our team will contact you
                        with wholesale pricing and shipping details.
                    </p>
                </div>
            </div>

        </div>

        <div class="mt-5">
            <a href="#" class="order-btn">Start Your Order</a>
        </div>

    </div>
</section>

<!-- ================= FOOTER ================= -->
@include('partials.footer')


<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Owl Carousel JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>

<!-- Custom JS -->
<script src="assets/js/script.js"></script>

</body>
</html>
