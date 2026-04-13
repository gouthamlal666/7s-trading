<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Trade Sign Up | 7's Trading Ltd</title>

<link rel="icon" type="image/jpeg" href="assets/images/Fav-icon.jpg">
<link rel="icon" type="image/png" sizes="32x32" href="assets/images/Fav-icon.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="auth-page signup-page">

@include('partials.header')

<section class="auth-top-banner auth-signup-banner">
  <img src="{{ asset('assets/images/banners/main-banner-4.png') }}" alt="7's Trading partner brands banner" class="auth-top-banner-image">
  <div class="auth-top-banner-overlay">
    <div class="container">
      <div class="auth-top-banner-content">
        <span class="auth-top-banner-kicker">Become a Trade Customer</span>
        <h1>Join 7's Trading and grow with premium brands.</h1>
        <p>Register once to explore our product range, build your quote cart, and get support from a dedicated wholesale team.</p>
        <div class="auth-top-banner-points">
          <span>Trusted UK distribution</span>
          <span>Multiple heritage brands</span>
          <span>Responsive account support</span>
        </div>
      </div>
    </div>
  </div>
</section>

<main class="auth-main">
  <div class="container auth-shell auth-shell-single auth-shell-signup-single">
    <div class="auth-container auth-signup-container auth-panel">
      @if($errors->any())
        <div class="alert alert-danger">
          <ul class="mb-0">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <div class="auth-head text-center">
        <h1>Create Your Account</h1>
        <p>Start Your Wholesale Journey</p>
      </div>

      <div class="auth-switch" role="tablist" aria-label="Auth switch">
        <button type="button" class="auth-switch-btn" data-auth-switch="/login" aria-selected="false">Log in</button>
        <button type="button" class="auth-switch-btn active" data-auth-switch="/sign-up" aria-selected="true">Sign Up</button>
      </div>

      <form class="auth-form auth-signup-form" action="{{ route('customer.register') }}" method="post" novalidate>
        @csrf
        <div class="row g-3 g-lg-4">
        <div class="col-md-6">
          <label class="auth-label">Registered Company Name</label>
          <input type="text" name="company_name" value="{{ old('company_name') }}" class="auth-input" placeholder="">
        </div>
        <div class="col-md-6">
          <label class="auth-label">Trading Name (if Different)</label>
          <input type="text" name="trading_name" value="{{ old('trading_name') }}" class="auth-input" placeholder="">
        </div>

        <div class="col-md-6">
          <label class="auth-label">Company Registration Number</label>
          <input type="text" name="company_registration_number" value="{{ old('company_registration_number') }}" class="auth-input" placeholder="">
        </div>
        <div class="col-md-6">
          <label class="auth-label">VAT Number</label>
          <input type="text" name="vat_number" value="{{ old('vat_number') }}" class="auth-input" placeholder="">
        </div>

        <div class="col-md-6">
          <label class="auth-label">Company Type</label>
          <input type="text" name="company_type" value="{{ old('company_type') }}" class="auth-input" placeholder="Ltd, Sole Trader, Partnership...">
        </div>
        <div class="col-md-6">
          <label class="auth-label">Industry Type</label>
          <input type="text" name="industry_type" value="{{ old('industry_type') }}" class="auth-input" placeholder="Builder's Merchant, Civil Contractor...">
        </div>

        <div class="col-12">
          <label class="auth-label">Trading Address</label>
          <input type="text" name="trading_address" value="{{ old('trading_address') }}" class="auth-input" placeholder="">
        </div>

        <div class="col-md-6">
          <label class="auth-label">Postcode</label>
          <input type="text" name="postcode" value="{{ old('postcode') }}" class="auth-input" placeholder="">
        </div>
        <div class="col-md-6">
          <label class="auth-label">Country</label>
          <input type="text" name="country" value="{{ old('country') }}" class="auth-input" placeholder="">
        </div>

        <div class="col-md-6">
          <label class="auth-label">Full Name</label>
          <input type="text" name="name" value="{{ old('name') }}" class="auth-input" placeholder="" required>
        </div>
        <div class="col-md-6">
          <label class="auth-label">Job Title</label>
          <input type="text" name="job_title" value="{{ old('job_title') }}" class="auth-input" placeholder="">
        </div>

        <div class="col-md-6">
          <label class="auth-label">Phone Number</label>
          <input type="text" name="phone" value="{{ old('phone') }}" class="auth-input" placeholder="">
        </div>
        <div class="col-md-6">
          <label class="auth-label">Email Address (for invoicing)</label>
          <input type="email" name="email" value="{{ old('email') }}" class="auth-input" placeholder="" required>
        </div>

        <div class="col-md-6">
          <label class="auth-label">Create Password</label>
          <div class="auth-input-wrap">
            <input type="password" name="password" class="auth-input auth-password-input" placeholder="" required>
            <button type="button" class="auth-password-toggle" aria-label="Toggle password visibility">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>

        <div class="col-md-6">
          <label class="auth-label">Confirm Password</label>
          <div class="auth-input-wrap">
            <input type="password" name="password_confirmation" class="auth-input auth-password-input" placeholder="" required>
            <button type="button" class="auth-password-toggle" aria-label="Toggle password visibility">
              <i class="bi bi-eye"></i>
            </button>
          </div>
        </div>
        </div>

        <button type="submit" class="auth-submit-btn mt-4 mt-lg-5">Sign Up</button>
      </form>
    </div>
  </div>
</main>

@include('partials.footer')

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>

</body>
</html>
