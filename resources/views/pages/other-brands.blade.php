<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Other Brands | 7's Trading Ltd</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/Fav-icon.png') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="other-brands-page">
@include('partials.header')

<main class="other-brands-main">
    <section class="other-brands-banner">
        <div class="other-brands-banner-media">
            <img src="{{ asset('assets/images/banners/main-banner-4.png') }}" alt="Other Brands Banner" class="img-fluid">
        </div>
        <div class="other-brands-banner-overlay">
            <div class="container">
                <div class="other-brands-banner-content">
                    <span class="other-brands-eyebrow">7's Trading Partner Network</span>
                    <h1 class="other-brands-title">Other Brands</h1>
                    <p class="other-brands-subtitle mb-0">
                        Explore additional partner brands available at 7's Trading and discover more trusted products for your shelves.
                    </p>
                    <div class="other-brands-banner-meta">
                        <span class="other-brands-count">{{ $otherBrands->count() }} brands available</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="other-brands-content py-5">
        <div class="container">
            <p class="text-muted other-brands-intro mb-4">
                Browse our extended collection of partner brands and jump straight into each catalog.
            </p>

            <div class="row g-4">
                @forelse($otherBrands as $brand)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="card h-100 border-0 shadow-sm">
                            <div class="card-body d-flex flex-column">
                                <h5 class="mb-2">{{ $brand->name }}</h5>
                                <p class="text-muted small mb-3">
                                    {{ \Illuminate\Support\Str::limit((string) ($brand->description ?? 'Discover products from this brand in our catalog.'), 130) }}
                                </p>
                                <div class="small text-muted mb-3">{{ (int) ($brand->active_products_count ?? 0) }} active products</div>
                                <a href="{{ route('brands.show', ['brandSlug' => $brand->slug]) }}" class="btn btn-brand mt-auto">
                                    View Products
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-warning mb-0">
                            No additional brands available right now.
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
</main>

@include('partials.footer')

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>
