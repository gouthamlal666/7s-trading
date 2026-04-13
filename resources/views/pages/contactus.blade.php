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

<body>

<!-- ================= NAVBAR ================= -->
@include('partials.header')

<!-- ================= CONTACT BANNER ================= -->

<section class="contact-banner">
    <div class="overlay"></div>

    <div class="container">
        <h1 class="contact-title">Get in Touch</h1>
        <p class="contact-subtitle">
            We're here to help you grow your business...
        </p>
    </div>
</section>

<section class="contact-section py-5">
    <div class="container">
        <div class="row g-4">

            <!-- LEFT CONTACT INFO -->
            <div class="col-lg-4">

                <!-- Call Card -->
                <div class="contact-card text-center">
                    <div class="icon-circle">
                        <i class="bi bi-telephone"></i>
                    </div>
                    <h5>Call Us</h5>
                    <p class="contact-main">+44(0)2012345678</p>
                    <small>Mon–Fri, 9am–6pm</small>
                </div>

                <!-- Email Card -->
                <div class="contact-card text-center mt-4">
                    <div class="icon-circle">
                        <i class="bi bi-envelope"></i>
                    </div>
                    <h5>Email Us</h5>
                    <p class="contact-main">sales@7strading.co.uk</p>
                    <small>24/7 Support</small>
                </div>

                <!-- Address Card -->
                <div class="contact-card text-center mt-4">
                    <div class="icon-circle">
                        <i class="bi bi-geo-alt"></i>
                    </div>
                    <h5>Visit Us</h5>
                    <p class="contact-main">
                        123 Trading Estate,<br>
                        Commerce Way,<br>
                        Stevenage SG1 2JE, United Kingdom
                    </p>
                </div>

            </div>

            <!-- RIGHT FORM -->
            <div class="col-lg-8">
                <div class="contact-form-wrapper">
                    <h3 class="form-title">Send us a Message</h3>

              @if(session('contact_success'))
                  <div class="alert alert-success">{{ session('contact_success') }}</div>
              @endif

              @if(session('contact_error'))
                  <div class="alert alert-danger">{{ session('contact_error') }}</div>
              @endif

              @if($errors->any())
                  <div class="alert alert-danger">
                      <ul class="mb-0 ps-3">
                          @foreach($errors->all() as $error)
                              <li>{{ $error }}</li>
                          @endforeach
                      </ul>
                  </div>
              @endif

              <form method="POST" action="{{ route('contact.submit') }}">
                  @csrf
                  <div class="row">
                      <div class="col-md-6 mb-4">
                          <label>First Name</label>
                          <input type="text" name="first_name" value="{{ old('first_name') }}" class="form-control custom-input" required>
                      </div>

                      <div class="col-md-6 mb-4">
                          <label>Last Name</label>
                          <input type="text" name="last_name" value="{{ old('last_name') }}" class="form-control custom-input">
                      </div>
                  </div>

                  <div class="mb-4">
                      <label>Email Address</label>
                      <input type="email" name="email" value="{{ old('email') }}" class="form-control custom-input" required>
                  </div>
                  
                  <div class="mb-4">
                      <label>Contact Number</label>
                      <input type="tel" name="phone" value="{{ old('phone') }}" class="form-control custom-input" placeholder="+44 7XXX XXXXXX" required>
                  </div>

                  <div class="mb-4">
                      <label>Message</label>
                      <textarea rows="6" name="message" class="form-control custom-input" required>{{ old('message') }}</textarea>
                  </div>

                  <button type="submit" class="btn send-btn w-100">
                      Send Message <i class="bi bi-send ms-2"></i>
                  </button>
              </form>


                </div>
            </div>

        </div>
    </div>
</section>

<!-- ================= MAP SECTION ================= -->

<section class="map-section">
    <div class="container-fluid p-0">

        <div class="map-wrapper">
            <iframe 
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2460.7144461147614!2d-0.2295865233551013!3d51.92092077191028!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4876310001754999%3A0x6aef80c16cc2d235!2s7%E2%80%99S%20Trading%20Ltd!5e0!3m2!1sen!2sin!4v1771999187524!5m2!1sen!2sin"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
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
