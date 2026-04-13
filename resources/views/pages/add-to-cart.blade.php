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

 <!-- Swiper CSS -->

 <!-- Owl Carousel CSS -->


</head>

<body class="add-cart-page">

<!-- ================= NAVBAR ================= -->
@include('partials.header')

<!-- ================= WHOLESALE CART SECTION ================= -->
<section class="quote-section">
    <div class="container">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <h2 class="quote-title pb-5">Wholesale Quote Request</h2>
        <h5 class="mb-4">Items (<span id="itemCount">{{ $cartItems->count() }}</span>)</h5>

        <!-- PRODUCT LIST -->
            <div id="cartItems">
                @forelse($cartItems as $item)
                    @php
                        $imagePath = !empty($item['image']) ? $item['image'] : "assets/images/brands/7-'s-logo.png";
                        $itemTotal = ((float) ($item['unit_price'] ?? 0)) * ((int) ($item['qty'] ?? 1));
                    @endphp
                    <div class="quote-card mb-4" data-price="{{ $canViewTradePrice ? (float) ($item['unit_price'] ?? 0) : 0 }}" data-qty="{{ (int) ($item['qty'] ?? 1) }}">
                        <div class="row align-items-center">
                            <div class="col-md-2 col-4 text-center">
                                <img src="{{ str_starts_with($imagePath, 'http') ? $imagePath : asset($imagePath) }}" class="img-fluid product-img" alt="{{ $item['product_name'] ?? 'Product' }}">
                            </div>

                            <div class="col-md-5 col-8">
                                <h5>{{ $item['product_name'] ?? '-' }}</h5>
                                <small class="text-muted">{{ $item['brand'] ?? 'Product' }}</small>
                                <p class="pack-size">Pack Size : {{ $item['pack_size'] ?? '-' }}</p>
                                <p class="qty-static">Qty : <span class="qty-value-static">{{ (int) ($item['qty'] ?? 1) }}</span></p>
                            </div>

                            <div class="col-md-3 col-6 text-md-end mt-3 mt-md-0">
                                @if($canViewTradePrice)
                                    <h5 class="item-total">£{{ number_format($itemTotal, 2) }}</h5>
                                @else
                                    <h6 class="text-muted mb-0">Login to view price</h6>
                                @endif
                            </div>

                            <div class="col-md-2 col-6 text-end mt-3 mt-md-0">
                                <form method="POST" action="{{ route('cart.remove-safe') }}">
                                    @csrf
                                    <input type="hidden" name="cart_key" value="{{ $item['cart_key'] ?? '' }}">
                                    <button type="submit" class="border-0 bg-transparent p-0 text-secondary" aria-label="Remove item">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="alert alert-warning">Your cart is empty. Add products from the products page.</div>
                @endforelse

            </div>

            <!-- TOTAL -->
            <div class="row mt-5 align-items-center">
                <div class="col-md-6">
                    <h3>Total Amount</h3>
                </div>
                <div class="col-md-6 text-md-end">
                    @if($canViewTradePrice)
                        <div class="quote-total-breakdown">
                            <div class="quote-total-line">
                                <span>Subtotal</span>
                                <span>£{{ number_format((float) $subTotal, 2) }}</span>
                            </div>
                            <div class="quote-total-line">
                                <span>VAT (20%)</span>
                                <span>£{{ number_format((float) $vatAmount, 2) }}</span>
                            </div>
                            <div class="quote-total-line quote-total-final">
                                <span>Total</span>
                                <span id="grandTotal">£{{ number_format((float) $grandTotal, 2) }}</span>
                            </div>
                        </div>
                    @else
                        <h5 class="text-muted mb-0">Trade Login to view price</h5>
                    @endif
                </div>
            </div>

            <!-- BUTTON -->
            <div class="text-center mt-4">
                @if($cartItems->isNotEmpty())
                    @auth
                    <form id="quoteRequestForm" method="POST" action="{{ route('quote-request.store') }}">
                        @csrf
                        <button type="submit" class="btn submit-btn px-5 py-3">Submit Request</button>
                    </form>
                    @else
                    <a href="/login" class="btn submit-btn px-5 py-3">Login to Submit Request</a>
                    @endauth
                @endif
            </div>

    </div>
</section>

<!-- ================= FOOTER ================= -->
@include('partials.footer')


<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Swiper JS -->

<!-- Owl Carousel JS -->

<!-- Custom JS -->
<script src="assets/js/script.js"></script>

</body>
</html>
