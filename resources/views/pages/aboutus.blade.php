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

</head>

<body>

<!-- ================= NAVBAR ================= -->
@include('partials.header')

<!-- ================= ABOUT BANNER ================= -->

<section class="about-banner">
    <div class="container text-center">
        <div class="about-banner-content">

            <h1 class="about-banner-title">
                Our Story & Mission
            </h1>

            <p class="about-banner-subtitle">
                Bridging the gap between heritage manufacturers and global retailers.
                We are dedicated to bringing the authentic taste of India to the world.
            </p>

        </div>
    </div>
</section>

<!-- ================= WHO WE ARE ================= -->

<section class="who-section py-5">
    <div class="container text-center">

        <!-- Small Badge -->
        <div class="who-badge mb-4">
            Who We Are
        </div>

        <!-- Main Title -->
        <h2 class="who-title mb-4">
            Leading Wholesale Distributors of <br>
            Authentic Indian Food Products
        </h2>

        <!-- Paragraph 1 -->
        <p class="who-text mx-auto">
            Established with a mission to simplify and strengthen the supply of premium ethnic
            food brands, 7’s Trading has evolved into a reliable distribution partner for retailers,
            supermarkets, and food service businesses across the UK and Europe.
        </p>

        <!-- Paragraph 2 -->
        <p class="who-text mx-auto">
            We collaborate directly with respected brands such as Thekkans, Brahmins,
            Marias and Vishnu Bhavan, guaranteeing genuine products that meet the highest
            standards of quality and taste. Our strong supplier relationships enable us to
            provide consistent stock availability, competitive pricing, and efficient logistics support.
        </p>

        <!-- Paragraph 3 -->
        <p class="who-text mx-auto">
            With a focus on trust, transparency, and long-term partnerships, we are committed
            to helping our clients grow their businesses by delivering authentic flavors that
            customers love. From pantry essentials to specialty regional products, 7’s Trading
            ensures excellence at every step of the supply chain.
        </p>

        <!-- Image -->
        <div class="who-image mt-5">
            <img src="assets/images/about/who-we-are.png" 
                 class="img-fluid" 
                 alt="Warehouse">
        </div>

    </div>
</section>

<!-- ================= CORE VALUES ================= -->

<section class="core-values-section py-5">
    <div class="container text-center">

        <!-- Title -->
        <h2 class="core-title mb-5">Our Core Values</h2>

        <div class="row g-4 justify-content-center">

            <!-- CARD 1 -->
            <div class="col-lg-4 col-md-6">
                <div class="core-card">

                    <div class="core-icon">
                        <i class="bi bi-award"></i>
                    </div>

                    <h5>Quality First</h5>

                    <p>
                        We never compromise on the quality of products we distribute.
                        Authenticity is our guarantee.
                    </p>

                </div>
            </div>

            <!-- CARD 2 -->
            <div class="col-lg-4 col-md-6">
                <div class="core-card">

                    <div class="core-icon">
                        <i class="bi bi-truck"></i>
                    </div>

                    <h5>Reliable Supply</h5>

                    <p>
                        Consistent inventory and timely deliveries ensure your business
                        never runs out of stock.
                    </p>

                </div>
            </div>

            <!-- CARD 3 -->
            <div class="col-lg-4 col-md-6">
                <div class="core-card">

                    <div class="core-icon">
                        <i class="bi bi-people"></i>
                    </div>

                    <h5>Partnership</h5>

                    <p>
                        We view our clients as partners, working together to grow
                        the market for ethnic foods.
                    </p>

                </div>
            </div>

        </div>

    </div>
</section>


<!-- ================= FOOTER ================= -->
@include('partials.footer')


<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<!-- Custom JS -->
<script src="assets/js/script.js"></script>

</body>
</html>
