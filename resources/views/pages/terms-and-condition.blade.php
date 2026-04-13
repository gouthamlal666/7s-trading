<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Terms and Conditions | 7's Trading Ltd</title>

<link rel="icon" type="image/jpeg" href="{{ asset('assets/images/Fav-icon.jpg') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/Fav-icon.png') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>
<!-- ================= NAVBAR ================= -->
@include('partials.header')

<section class="contact-banner">
    <div class="overlay"></div>
    <div class="container">
        <h1 class="contact-title">Terms and Conditions</h1>
        <p class="contact-subtitle">Please read these terms before using our services.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-lg-5">
                <p><strong>Last updated:</strong> {{ now()->format('d M Y') }}</p>

                <h5>1. Scope</h5>
                <p>These terms apply to all product enquiries, quote requests, and website usage for 7's Trading Ltd.</p>

                <h5>2. Product Information</h5>
                <p>We try to keep product details accurate. Availability, pack size, and pricing may change without prior notice.</p>

                <h5>3. Orders and Quotes</h5>
                <p>Submitting a quote request does not confirm an order. Final acceptance, pricing, and delivery terms are confirmed by our team.</p>

                <h5>4. Payment and Delivery</h5>
                <p>Payment terms and delivery schedules are agreed per order and may vary based on location, stock, and logistics.</p>

                <h5>5. Liability</h5>
                <p>To the fullest extent permitted by law, 7's Trading Ltd is not liable for indirect or consequential losses arising from use of this website.</p>

                <h5>6. Contact</h5>
                <p>For commercial or legal queries, contact <a href="mailto:sales@7strading.co.uk">sales@7strading.co.uk</a>.</p>
            </div>
        </div>
    </div>
</section>

<!-- ================= FOOTER ================= -->
@include('partials.footer')

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/script.js') }}"></script>

</body>
</html>
