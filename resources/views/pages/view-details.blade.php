<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>View Details - 7's Trading Ltd</title>


<link rel="icon" type="image/jpeg" href="assets/images/Fav-icon.jpg">
<link rel="icon" type="image/png" sizes="32x32" href="assets/images/Fav-icon.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="view-details-page">
@php
    $queryTitle = (string) ($details['title'] ?? 'Catering Poratta');
    $queryBrand = (string) ($details['brand'] ?? 'Thekkans');
    $queryImage = (string) ($details['img'] ?? "assets/images/brands/7-'s-logo.png");
    $queryPackSize = (string) ($details['pack_size'] ?? '500g');
    $queryType = (string) ($details['type'] ?? 'HALF COOKED');
    $queryDescription = (string) ($details['description'] ?? '');
    $queryProductId = $details['product_id'] ?? null;
    $queryStockQuantity = (int) ($details['stock_quantity'] ?? 0);
    $queryBasePrice = number_format((float) ($details['base_price'] ?? 11.88), 2, '.', '');
@endphp

<div class="vd-backdrop-layer"></div>

<div class="modal fade" id="productDetailsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content vd-modal-content">
            <div class="modal-body p-0">
                <div class="row g-0">
                    <div class="col-lg-6 vd-left-pane">
                        <span class="vd-brand-badge" id="vdBrand">{{ $queryBrand }}</span>
                        <div class="vd-image-wrap">
                            <img id="vdImage" src="{{ $queryImage }}" alt="{{ $queryTitle }}">
                        </div>
                    </div>

                    <div class="col-lg-6 vd-right-pane">
                        <button type="button" class="vd-close-btn" id="vdCloseBtn" aria-label="Close">
                            <i class="bi bi-x-lg"></i>
                        </button>

                        <p class="vd-type mb-2" id="vdType">{{ $queryType }}</p>
                        <h1 class="vd-title" id="vdTitle">{{ $queryTitle }}</h1>
                        <p class="vd-desc mb-4" id="vdDescription">{{ $queryDescription }}</p>

                        <h6 class="vd-section-title">Select Pack Size</h6>
                        <div class="vd-size-grid mb-4">
                            <button type="button" class="vd-size-btn active" data-multiplier="1">{{ $queryPackSize }}</button>
                        </div>

                        <h6 class="vd-section-title">Quantity</h6>
                        <div class="vd-qty-wrap mb-4">
                            <button type="button" class="vd-qty-btn" id="vdMinus">-</button>
                            <span class="vd-qty-value" id="vdQty">1</span>
                            <button type="button" class="vd-qty-btn" id="vdPlus">+</button>
                        </div>
                        <p class="mb-4 text-muted" id="vdStockQty">No of products: {{ $queryStockQuantity }}</p>

                        @if($canViewTradePrice)
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <p class="vd-price-label mb-0">Estimated Wholesale Price</p>
                                <p class="vd-price mb-0" id="vdPrice">£{{ $queryBasePrice }}</p>
                            </div>
                        @else
                            <div class="alert alert-info py-2 px-3 mb-3">Trade Login to view price.</div>
                        @endif

                        <form method="POST" action="{{ route('cart.add-safe') }}" id="vdAddToCartForm">
                            @csrf
                            <input type="hidden" name="product_id" id="vdCartProductId" value="{{ $queryProductId }}">
                            <input type="hidden" name="product_name" id="vdCartProductName" value="{{ $queryTitle }}">
                            <input type="hidden" name="brand" id="vdCartBrand" value="{{ $queryBrand }}">
                            <input type="hidden" name="pack_size" id="vdCartPackSize" value="{{ $queryPackSize }}">
                            <input type="hidden" name="unit_price" id="vdCartUnitPrice" value="{{ $queryBasePrice }}">
                            <input type="hidden" name="qty" id="vdCartQty" value="1">
                            <input type="hidden" name="image" id="vdCartImage" value="{{ $queryImage }}">
                            <button type="submit" class="btn vd-add-btn w-100" id="vdAddToCart">
                                <i class="bi bi-cart"></i> Add to Cart
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.getElementById('vdAddToCartForm');
    var qtyInput = document.getElementById('vdCartQty');
    var qtyLabel = document.getElementById('vdQty');

    if (!form || !qtyInput || !qtyLabel) {
        return;
    }

    form.addEventListener('submit', function () {
        var qtyFromLabel = parseInt((qtyLabel.textContent || '1').trim(), 10);
        if (!Number.isFinite(qtyFromLabel) || qtyFromLabel < 1) {
            qtyFromLabel = 1;
        }
        qtyInput.value = String(qtyFromLabel);
    });
});
</script>

</body>
</html>
