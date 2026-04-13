<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Privacy Policy | 7's Trading Ltd</title>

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
        <h1 class="contact-title">Privacy Policy</h1>
        <p class="contact-subtitle">How we collect, store, and use your information.</p>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="card shadow-sm border-0">
            <div class="card-body p-4 p-lg-5">
                <p><strong>Last updated:</strong> {{ now()->format('d M Y') }}</p>
                <p>7's Trading Ltd respects your privacy and is committed to protecting your personal data.</p>

                <h5>1. Information We Collect</h5>
                <p>We may collect your name, email address, phone number, company details, and order information when you submit forms, create an account, or place requests.</p>

                <h5>2. How We Use Information</h5>
                <p>We use this information to process orders, respond to enquiries, improve service quality, and provide business communications relevant to your account.</p>

                <h5>3. Data Sharing</h5>
                <p>We do not sell personal information. We may share limited information with delivery, hosting, and operational providers only when required to provide our services.</p>

                <h5>4. Data Security</h5>
                <p>We apply reasonable technical and organizational safeguards to protect your data from unauthorized access, misuse, or loss.</p>

                <h5>5. Your Rights</h5>
                <p>You can request access, correction, or deletion of your personal data by contacting us at <a href="mailto:sales@7strading.co.uk">sales@7strading.co.uk</a>.</p>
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
