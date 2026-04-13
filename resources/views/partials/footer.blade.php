<footer class="footer-section pt-5">
    <div class="container">
        <div class="row gy-5">
            <div class="col-lg-3 col-md-6">
                <div class="footer-logo mb-3">
                    <img src="{{ asset('assets/images/main-logo.png') }}" height="35" alt="7s Trading Logo">
                </div>

                <p class="footer-text">
                    Your premier B2B wholesale partner for authentic Indian food brands.
                    Connecting heritage manufacturers with UK retailers and catering businesses.
                </p>

                <div class="footer-social mt-3">
                    <a href="https://www.facebook.com/Sevenstrading/"><i class="bi bi-facebook"></i></a>
                    <a href="#"><i class="bi bi-instagram"></i></a>
                    <a href="#"><i class="bi bi-linkedin"></i></a>
                </div>
            </div>

            <div class="col-lg-2 col-md-6">
                <h6 class="footer-title">Explore</h6>
                <ul class="footer-links">
                    <li><a href="/">Home</a></li>
                    <li><a href="/aboutus">About Us</a></li>
                    <li><a href="/our-products">Our Products</a></li>
                    <li><a href="/our-products">Brands</a></li>
                    <li><a href="/contactus">Contact Us</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="footer-title">Contact Us</h6>

                <ul class="footer-contact">
                    <li>
                        <i class="bi bi-geo-alt"></i>
                        Unit 16, Shangri-la Farm, Todds Green, Stevenage Rd,<br>
                        Stevenage SG1 2JE, United Kingdom
                    </li>
                    <li>
                        <i class="bi bi-telephone"></i>
                        07923 449 586
                    </li>
                    <li>
                        <i class="bi bi-envelope"></i>
                        sales@7strading.co.uk
                    </li>
                </ul>
            </div>

            <div class="col-lg-4 col-md-6">
                <h6 class="footer-title">Catalog Updates</h6>
                <p class="footer-text">
                    Get the latest price lists and new product notifications.
                </p>

                <form class="newsletter-form">
                    <input type="email" placeholder="Business email">
                    <button type="submit">Subscribe</button>
                </form>
            </div>
        </div>

        <div class="footer-bottom mt-5 pt-4 d-flex flex-column flex-md-row justify-content-between align-items-center">
            <div class="footer-bottom-meta mb-3 mb-md-0">
                <p class="mb-1">© 2026 7’s Trading Ltd. All rights reserved</p>
                <p class="footer-credit mb-0">Designed and Developed By <a href="https://geodesignmedia.co.uk/" target="_blank" rel="noopener noreferrer">Geo Design Media</a></p>
            </div>

            <div class="footer-bottom-links">
                <a href="/privacy-policy">Privacy Policy</a>
                <a href="/terms-and-condition">Term and Conditions</a>
            </div>
        </div>
    </div>
</footer>

<div class="floating-buttons" aria-label="Quick contact actions">
    <a href="tel:+447923449586" class="float-call" aria-label="Call 7's Trading">
        <i class="bi bi-telephone-fill"></i>
    </a>
    <a href="https://wa.me/447923449586" class="float-whatsapp" target="_blank" rel="noopener noreferrer" aria-label="Chat on WhatsApp">
        <i class="bi bi-whatsapp"></i>
    </a>
</div>

<script>
    (function () {
        const aosCssId = "aos-css-cdn";
        const aosScriptId = "aos-js-cdn";

        if (!document.getElementById(aosCssId)) {
            const link = document.createElement("link");
            link.id = aosCssId;
            link.rel = "stylesheet";
            link.href = "https://unpkg.com/aos@2.3.4/dist/aos.css";
            document.head.appendChild(link);
        }

        const applyAosAttributes = function () {
            const groups = [
                { selector: "main > section, .hero, .about-banner, .catalog-banner, .contact-banner, .other-brands-banner, .tk-brand-hero, .auth-visual, .auth-panel, .trade-dashboard-welcome, .trade-dashboard-panel, .trade-dashboard-stat-card, .who-section, .core-values-section, .brands-section, .premium-section, .why-section, .products-section, .testimonial-section, .faq-section, .contact-section, .map-section", effect: "fade-up", step: 80 },
                { selector: ".brand-card, .core-card, .feature-box, .contact-card, .contact-form-wrapper, .product-card, .tk-product-card, .quote-card, .other-brands-content .card, .trade-dashboard-order-card, .trade-dashboard-notification, .trade-dashboard-help-card", effect: "fade-up", step: 70 },
                { selector: ".hero-stats .stat-box, .trade-dashboard-status-chip", effect: "zoom-in", step: 60 },
                { selector: ".footer-section .row > div", effect: "fade-up", step: 90 }
            ];

            groups.forEach(function (group) {
                document.querySelectorAll(group.selector).forEach(function (element, index) {
                    if (!element.hasAttribute("data-aos")) {
                        element.setAttribute("data-aos", group.effect);
                    }

                    if (!element.hasAttribute("data-aos-delay")) {
                        element.setAttribute("data-aos-delay", String((index % 4) * group.step));
                    }

                    if (!element.hasAttribute("data-aos-duration")) {
                        element.setAttribute("data-aos-duration", "700");
                    }
                });
            });
        };

        const initAos = function () {
            applyAosAttributes();

            if (typeof AOS !== "undefined") {
                AOS.init({
                    once: true,
                    duration: 700,
                    easing: "ease-out-cubic",
                    offset: 60,
                    mirror: false
                });
            }
        };

        if (typeof AOS !== "undefined") {
            initAos();
            return;
        }

        let script = document.getElementById(aosScriptId);

        if (!script) {
            script = document.createElement("script");
            script.id = aosScriptId;
            script.src = "https://unpkg.com/aos@2.3.4/dist/aos.js";
            script.async = true;
            script.onload = initAos;
            document.body.appendChild(script);
        } else {
            script.addEventListener("load", initAos, { once: true });
        }
    })();
</script>

<style>
    .floating-buttons {
        position: fixed;
        right: 20px;
        bottom: 20px;
        display: flex;
        flex-direction: column;
        gap: 12px;
        z-index: 999;
    }

    .float-call,
    .float-whatsapp {
        width: 52px;
        height: 52px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 1.3rem;
        text-decoration: none;
        box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .float-call {
        background: #6f2dbd;
    }

    .float-whatsapp {
        background: #25d366;
    }

    .float-call:hover,
    .float-whatsapp:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 24px rgba(0, 0, 0, 0.25);
        color: #fff;
    }

    @media (max-width: 576px) {
        .floating-buttons {
            right: 14px;
            bottom: 14px;
            gap: 10px;
        }

        .float-call,
        .float-whatsapp {
            width: 48px;
            height: 48px;
            font-size: 1.15rem;
        }
    }
</style>
