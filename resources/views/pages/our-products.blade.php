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

<body class="our-products-page">

<!-- ================= NAVBAR ================= -->
@include('partials.header')

<!-- ================= CATALOG BANNER ================= -->

<section class="catalog-banner d-flex align-items-center">
    <div class="overlay"></div>

    <div class="container text-center banner-content">
        <h1 class="catalog-title">
            Our Complete Catalog
        </h1>

        <p class="catalog-subtitle">
            Explore premium products across all our partner brands. <br class="d-none d-md-block">
            Wholesale pricing available for registered businesses.
        </p>
    </div>
</section>

<!-- ================= ALL PRODUCTS SECTION ================= -->

<section class="all-products py-5">
    <div class="container">

        <!-- FILTER BAR -->
        <div class="row align-items-center g-3 mb-4 filter-bar">

            <div class="col-lg-4">
                <input type="text" id="searchInput" class="form-control product-search"
                       placeholder="Search products...">
            </div>

            <div class="col-lg-2">
                <select id="brandFilter" class="form-select">
                    <option value="all">All Brands</option>
                    <option value="thekkans">Thekkans</option>
                    <option value="brahmins">Brahmins</option>
                    <option value="Marias">Marias</option>
                    <option value="Vishnubhavan">Vishnu Bhavan</option>
                </select>
            </div>

            <div class="col-lg-2">
                <select id="categoryFilter" class="form-select">
                    <option value="all">All Categories</option>
                    <option value="frozen">Frozen</option>
                    <option value="spices">Spices</option>
                </select>
            </div>

            <div class="col-lg-2">
                <select id="sortFilter" class="form-select">
                    <option value="featured">Sort by: Featured</option>
                    <option value="low">Price: Low to High</option>
                    <option value="high">Price: High to Low</option>
                </select>
            </div>

        </div>

        <p class="mb-4 text-muted">Showing <span id="productCount">6</span> products</p>

        <!-- PRODUCT GRID -->
        <div class="row g-4" id="productGrid">

            <!-- PRODUCT CARD -->
            <div class="col-12 col-sm-6 col-lg-4 product-item"
                 data-name="Catering Porotta"
                 data-brand="thekkans"
                 data-category="frozen"
                 data-price="60">

                <div class="product-card">

                    <span class="brand-badge green">Brahmins</span>

                    <div class="product-img">
                        <img src="assets/images/brands/brahmins-1.png" alt="">
                    </div>

                    <div class="product-body">
                        <h6>Catering Porotta</h6>
                        <p class="product-price-label">Wholesale Price</p>

                        <div class="product-card-actions">
                            <a href="#" class="view-details-btn">View Details</a>
                        </div>
                    </div>
                </div>
            </div>

                        <!-- PRODUCT CARD -->
            <div class="col-12 col-sm-6 col-lg-4 product-item"
                 data-name="Catering Porotta"
                 data-brand="thekkans"
                 data-category="frozen"
                 data-price="60">

                <div class="product-card">

                    <span class="brand-badge green">Brahmins</span>

                    <div class="product-img">
                        <img src="assets/images/brands/brahmins-2.png" alt="">
                    </div>

                    <div class="product-body">
                        <h6>Catering Porotta</h6>
                        <p class="product-price-label">Wholesale Price</p>

                        <div class="product-card-actions">
                            <a href="#" class="view-details-btn">View Details</a>
                        </div>
                    </div>
                </div>
            </div>

                              <!-- PRODUCT CARD -->
            <div class="col-12 col-sm-6 col-lg-4 product-item"
                 data-name="Catering Porotta"
                 data-brand="thekkans"
                 data-category="frozen"
                 data-price="60">

                <div class="product-card">

                    <span class="brand-badge green">Brahmins</span>

                    <div class="product-img">
                        <img src="assets/images/brands/brahmins-3.png" alt="">
                    </div>

                    <div class="product-body">
                        <h6>Catering Porotta</h6>
                        <p class="product-price-label">Wholesale Price</p>

                        <div class="product-card-actions">
                            <a href="#" class="view-details-btn">View Details</a>
                        </div>
                    </div>
                </div>
            </div>

                  <!-- PRODUCT CARD -->
            <div class="col-12 col-sm-6 col-lg-4 product-item"
                 data-name="Catering Porotta"
                 data-brand="thekkans"
                 data-category="frozen"
                 data-price="60">

                <div class="product-card">

                    <span class="brand-badge red">Thekkans</span>

                    <div class="product-img">
                        <img src="assets/images/brands/brahmins-4.png" alt="">
                    </div>

                    <div class="product-body">
                        <h6>Catering Porotta</h6>
                        <p class="product-price-label">Wholesale Price</p>

                        <div class="product-card-actions">
                            <a href="#" class="view-details-btn">View Details</a>
                        </div>
                    </div>
                </div>
            </div>

                              <!-- PRODUCT CARD -->
            <div class="col-12 col-sm-6 col-lg-4 product-item"
                 data-name="Catering Porotta"
                 data-brand="thekkans"
                 data-category="frozen"
                 data-price="60">

                <div class="product-card">

                    <span class="brand-badge yellow">Maria’s</span>

                    <div class="product-img">
                        <img src="assets/images/brands/marias-1.png" alt="">
                    </div>

                    <div class="product-body">
                        <h6>Catering Porotta</h6>
                        <p class="product-price-label">Wholesale Price</p>

                        <div class="product-card-actions">
                            <a href="#" class="view-details-btn">View Details</a>
                        </div>
                    </div>
                </div>
            </div>

                              <!-- PRODUCT CARD -->
            <div class="col-12 col-sm-6 col-lg-4 product-item"
                 data-name="Catering Porotta"
                 data-brand="thekkans"
                 data-category="frozen"
                 data-price="60">

                <div class="product-card">

                    <span class="brand-badge yellow">Maria’s</span>

                    <div class="product-img">
                        <img src="assets/images/brands/marias-2.png" alt="">
                    </div>

                    <div class="product-body">
                        <h6>Catering Porotta</h6>
                        <p class="product-price-label">Wholesale Price</p>

                        <div class="product-card-actions">
                            <a href="#" class="view-details-btn">View Details</a>
                        </div>
                    </div>
                </div>
            </div>

                              <!-- PRODUCT CARD -->
            <div class="col-12 col-sm-6 col-lg-4 product-item"
                 data-name="Catering Porotta"
                 data-brand="thekkans"
                 data-category="frozen"
                 data-price="60">

                <div class="product-card">

                    <span class="brand-badge yellow">Maria’s</span>

                    <div class="product-img">
                        <img src="assets/images/brands/marias-3.png" alt="">
                    </div>

                    <div class="product-body">
                        <h6>Catering Porotta</h6>
                        <p class="product-price-label">Wholesale Price</p>

                        <div class="product-card-actions">
                            <a href="#" class="view-details-btn">View Details</a>
                        </div>
                    </div>
                </div>
            </div>

                              <!-- PRODUCT CARD -->
            <div class="col-12 col-sm-6 col-lg-4 product-item"
                 data-name="Catering Porotta"
                 data-brand="thekkans"
                 data-category="frozen"
                 data-price="60">

                <div class="product-card">

                    <span class="brand-badge yellow">Maria’s</span>

                    <div class="product-img">
                        <img src="assets/images/brands/marias-4.png" alt="">
                    </div>

                    <div class="product-body">
                        <h6>Catering Porotta</h6>
                        <p class="product-price-label">Wholesale Price</p>

                        <div class="product-card-actions">
                            <a href="#" class="view-details-btn">View Details</a>
                        </div>
                    </div>
                </div>
            </div>

                              <!-- PRODUCT CARD -->
            <div class="col-12 col-sm-6 col-lg-4 product-item"
                 data-name="Catering Porotta"
                 data-brand="thekkans"
                 data-category="frozen"
                 data-price="60">

                <div class="product-card">

                    <span class="brand-badge light-green">Vishnu Bhavan</span>

                    <div class="product-img">
                        <img src="assets/images/brands/vishnubhavan-1.png" alt="">
                    </div>

                    <div class="product-body">
                        <h6>Catering Porotta</h6>
                        <p class="product-price-label">Wholesale Price</p>

                        <div class="product-card-actions">
                            <a href="#" class="view-details-btn">View Details</a>
                        </div>
                    </div>
                </div>
            </div>

                              <!-- PRODUCT CARD -->
            <div class="col-12 col-sm-6 col-lg-4 product-item"
                 data-name="Catering Porotta"
                 data-brand="thekkans"
                 data-category="frozen"
                 data-price="60">

                <div class="product-card">

                    <span class="brand-badge light-green">Vishnu Bhavan</span>

                    <div class="product-img">
                        <img src="assets/images/brands/vishnubhavan-2.png" alt="">
                    </div>

                    <div class="product-body">
                        <h6>Catering Porotta</h6>
                        <p class="product-price-label">Wholesale Price</p>

                        <div class="product-card-actions">
                            <a href="#" class="view-details-btn">View Details</a>
                        </div>
                    </div>
                </div>
            </div>

                              <!-- PRODUCT CARD -->
            <div class="col-12 col-sm-6 col-lg-4 product-item"
                 data-name="Catering Porotta"
                 data-brand="thekkans"
                 data-category="frozen"
                 data-price="60">

                <div class="product-card">

                    <span class="brand-badge light-green">Vishnu Bhavan</span>

                    <div class="product-img">
                        <img src="assets/images/brands/vishnu-bhavan-3.png" alt="">
                    </div>

                    <div class="product-body">
                        <h6>Catering Porotta</h6>
                        <p class="product-price-label">Wholesale Price</p>

                        <div class="product-card-actions">
                            <a href="#" class="view-details-btn">View Details</a>
                        </div>
                    </div>
                </div>
            </div>

            

            <div class="col-12 col-sm-6 col-lg-4 product-item"
                 data-name="Catering Porotta"
                 data-brand="thekkans"
                 data-category="frozen"
                 data-price="60">

                <div class="product-card">
                    <span class="brand-badge light-green">Vishnu Bhavan</span>
                    <div class="product-img">
                        <img src="assets/images/brands/vishnubhavan-4.png" alt="">
                    </div>
                    <div class="product-body">
                        <h6>Catering Porotta</h6>
                        <p class="product-price-label">Wholesale Price</p>

                        <div class="product-card-actions">
                            <a href="#" class="view-details-btn">View Details</a>
                        </div>
                    </div>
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

<!-- Swiper JS -->

<!-- Owl Carousel JS -->

<!-- Custom JS -->
<script src="assets/js/script.js"></script>

</body>
</html>
