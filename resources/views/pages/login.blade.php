<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Trade Login | 7's Trading Ltd</title>

<link rel="icon" type="image/jpeg" href="assets/images/Fav-icon.jpg">
<link rel="icon" type="image/png" sizes="32x32" href="assets/images/Fav-icon.png">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="auth-page login-page">

@include('partials.header')

<section class="auth-top-banner auth-login-banner">
  <img src="{{ asset('assets/images/banners/main-banner-1.png') }}" alt="7's Trading wholesale banner" class="auth-top-banner-image">
  <div class="auth-top-banner-overlay">
    <div class="container">
      <div class="auth-top-banner-content">
        <span class="auth-top-banner-kicker">Trade Portal</span>
        <h1>Wholesale ordering made simple.</h1>
        <p>Access trusted Indian food brands, manage your cart faster, and request pricing in one place.</p>
        <div class="auth-top-banner-points">
          <span>Fast quote requests</span>
          <span>Reliable stock access</span>
          <span>Dedicated support</span>
        </div>
      </div>
    </div>
  </div>
</section>

<main class="auth-main">
  <div class="container auth-shell auth-shell-single">
    <div class="auth-container auth-panel">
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
        <h1>Welcome Back!</h1>
        <p>Sign in to Your Account</p>
      </div>

      <div class="auth-switch" role="tablist" aria-label="Auth switch">
        <button type="button" class="auth-switch-btn active" data-auth-switch="/login" aria-selected="true">Log in</button>
        <button type="button" class="auth-switch-btn" data-auth-switch="/sign-up" aria-selected="false">Sign Up</button>
      </div>

      <form class="auth-form auth-login-form" action="{{ route('customer.login') }}" method="post" novalidate>
        @csrf
        <div class="auth-input-wrap">
          <input type="email" name="email" value="{{ old('email') }}" class="auth-input" placeholder="Enter your email" aria-label="Email" required>
          <i class="bi bi-envelope auth-input-icon"></i>
        </div>

        <div class="auth-input-wrap">
          <input type="password" name="password" class="auth-input auth-password-input" placeholder="Enter your password" aria-label="Password" required>
          <button type="button" class="auth-password-toggle" aria-label="Toggle password visibility">
            <i class="bi bi-eye"></i>
          </button>
        </div>

        <div class="auth-row-between">
          <label class="auth-remember mb-0">
            <input type="checkbox" name="remember" value="1" checked>
            <span>Remember me</span>
          </label>
          <a href="#" class="auth-forgot-link">Forgot Password?</a>
        </div>

        <button type="submit" class="auth-submit-btn">Login</button>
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
