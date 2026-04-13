// nav active
document.addEventListener("DOMContentLoaded", function () {
    // Normalize current path for extensionless routing.
    const currentPage = window.location.pathname.replace(/\/+$/, "") || "/";

    // loop all nav links
    document.querySelectorAll(".nav-link").forEach(link => {

        const linkPage = new URL(link.getAttribute("href"), window.location.origin).pathname.replace(/\/+$/, "") || "/";

        // remove active from all first
        link.classList.remove("active");

        // match current page
        if (linkPage === currentPage) {
            link.classList.add("active");
        }

    });

});

// hero animation
$(document).ready(function(){

    // Fade in animation
    $(".hero-text").hide().fadeIn(1200);

    // Button hover animation
    $(".btn-brand").hover(
        function(){
            $(this).animate({paddingLeft:"35px"},200);
        },
        function(){
            $(this).animate({paddingLeft:"28px"},200);
        }
    );

});

// Search toggles
$(document).on("click", ".nav-search-item .search-icon", function () {
    $(".search-input").toggleClass("active").focus();
});

$(document).on("click", ".mobile-search .search-icon", function (e) {
    e.preventDefault();
    const $panel = $(".mobile-search-panel");
    $panel.toggleClass("active");

    if ($panel.hasClass("active")) {
        $panel.find(".mobile-search-input").first().focus();
    }
});

// Account dropdown: click + desktop hover
$(document).ready(function () {
    if (typeof bootstrap === "undefined") {
        return;
    }

    const desktopBreakpoint = 992;

    $(".account-dropdown").each(function () {
        const $dropdown = $(this);
        const toggle = $dropdown.find(".dropdown-toggle")[0];
        if (!toggle) {
            return;
        }

        const dropdownInstance = bootstrap.Dropdown.getOrCreateInstance(toggle, { autoClose: true });
        let hideTimer = null;

        const showMenu = function () {
            if (hideTimer) {
                clearTimeout(hideTimer);
                hideTimer = null;
            }
            if (window.innerWidth >= desktopBreakpoint) {
                dropdownInstance.show();
            }
        };

        const hideMenu = function () {
            if (window.innerWidth >= desktopBreakpoint) {
                hideTimer = setTimeout(function () {
                    dropdownInstance.hide();
                }, 180);
            }
        };

        $dropdown.on("mouseenter", showMenu);
        $dropdown.on("mouseleave", hideMenu);
        $dropdown.find(".dropdown-menu").on("mouseenter", showMenu).on("mouseleave", hideMenu);
    });
});

// Redirect all "View Details" buttons to shared popup page with product data
$(document).on("click", ".mini-view-btn, .view-details-btn, .tk-btn-outline", function (e) {
    e.preventDefault();

    const $card = $(this).closest(".product-card, .tk-product-card");
    if (!$card.length) {
        window.location.href = "/view-details";
        return;
    }

    const brand = $.trim($card.find(".brand-badge, .tk-product-badge").first().text()) || "Thekkans";
    const title = $.trim($card.find("h6, .tk-product-title").first().text()) || "Catering Poratta";
    const img = $card.find(".product-img img, .tk-product-image img").first().attr("src") || "assets/images/brands/7-'s-logo.png";
    const priceText = ($card.find(".fw-bold, .tk-product-price, .product-price-label").first().text() || "").replace(/[^0-9.]/g, "");
    const basePrice = parseFloat(priceText);
    const resolvedPrice = Number.isFinite(basePrice) && basePrice > 0 ? basePrice.toFixed(2) : "11.88";
    const description = $.trim($card.find(".tk-product-description, .product-description").first().text()) || "";

    const params = new URLSearchParams();
    params.set("brand", brand);
    params.set("title", title);
    params.set("img", img);
    params.set("type", "HALF COOKED");
    params.set("description", description);
    params.set("basePrice", resolvedPrice);

    window.location.href = "/view-details?" + params.toString();
});

// View details popup page logic
$(document).ready(function () {
    if (!document.body.classList.contains("view-details-page")) {
        return;
    }

    const params = new URLSearchParams(window.location.search);
    const currentBrand = ($("#vdBrand").text() || "").trim();
    const currentTitle = ($("#vdTitle").text() || "").trim();
    const currentType = ($("#vdType").text() || "").trim();
    const currentImage = $("#vdImage").attr("src") || "";
    const currentDescription = ($("#vdDescription").text() || "").trim();
    const currentPriceText = ($("#vdPrice").text() || "").replace(/[^0-9.]/g, "");

    const brand = params.get("brand") || currentBrand || "Thekkans";
    const title = params.get("title") || currentTitle || "Catering Poratta";
    const img = params.get("img") || currentImage || "assets/images/brands/7-'s-logo.png";
    const type = params.get("type") || currentType || "HALF COOKED";
    const description = currentDescription || params.get("description") || "Premium quality frozen porottas crafted for consistent taste and texture. Soft, flaky layers with authentic South Indian flavour.";
    const basePriceParam = (params.get("basePrice") || currentPriceText || "11.88").replace(/[^0-9.]/g, "");
    const parsedBasePrice = parseFloat(basePriceParam);
    const basePrice = Number.isFinite(parsedBasePrice) && parsedBasePrice > 0 ? parsedBasePrice : 11.88;
    const cartForm = $("#vdAddToCartForm");
    const productIdParam = params.get("product_id");

    $("#vdBrand").text(brand);
    $("#vdTitle").text(title);
    $("#vdImage").attr("src", img).attr("alt", title);
    $("#vdType").text(type);
    $("#vdDescription").text(description);
    if (productIdParam && /^\d+$/.test(productIdParam)) {
        $("#vdCartProductId").val(productIdParam);
    }

    let qty = 1;
    const formatPrice = function (value) {
        return "£" + value.toFixed(2);
    };

    const updatePrice = function () {
        const total = basePrice * qty;
        $("#vdPrice").text(formatPrice(total));
    };

    const updateAddToCartPayload = function () {
        if (!cartForm.length) {
            return;
        }

        const packSize = $(".vd-size-btn.active").first().text().trim() || ($("#vdCartPackSize").val() || "500g");
        const unitPrice = Math.max(0.01, basePrice).toFixed(2);
        $("#vdCartProductName").val(title);
        $("#vdCartBrand").val(brand);
        $("#vdCartPackSize").val(packSize);
        $("#vdCartUnitPrice").val(unitPrice);
        $("#vdCartQty").val(String(qty));
        $("#vdCartImage").val(img);
    };

    $("#vdPlus").on("click", function () {
        qty += 1;
        $("#vdQty").text(qty);
        updatePrice();
        updateAddToCartPayload();
    });

    $("#vdMinus").on("click", function () {
        qty = Math.max(1, qty - 1);
        $("#vdQty").text(qty);
        updatePrice();
        updateAddToCartPayload();
    });

    $("#vdCloseBtn").on("click", function () {
        if (document.referrer) {
            window.history.back();
            return;
        }
        window.location.href = "/";
    });

    updatePrice();
    updateAddToCartPayload();

    cartForm.on("submit", function () {
        const qtyFromLabel = parseInt(($("#vdQty").text() || "1").trim(), 10);
        $("#vdCartQty").val(String(Number.isFinite(qtyFromLabel) && qtyFromLabel > 0 ? qtyFromLabel : 1));

        if (!$("#vdCartProductName").val()) {
            $("#vdCartProductName").val(title);
        }
        if (!$("#vdCartBrand").val()) {
            $("#vdCartBrand").val(brand);
        }
        if (!$("#vdCartPackSize").val()) {
            $("#vdCartPackSize").val(($(".vd-size-btn.active").first().text() || "500g").trim());
        }
        if (!$("#vdCartUnitPrice").val() || parseFloat($("#vdCartUnitPrice").val()) <= 0) {
            $("#vdCartUnitPrice").val(basePrice.toFixed(2));
        }
        if (!$("#vdCartImage").val()) {
            $("#vdCartImage").val(img);
        }
    });

    if (typeof bootstrap !== "undefined") {
        const modalInstance = bootstrap.Modal.getOrCreateInstance(document.getElementById("productDetailsModal"), {
            backdrop: "static",
            keyboard: true
        });
        modalInstance.show();
    }
});

// Mobile navbar UX improvements
$(document).ready(function () {
    const mobileBreakpoint = 992;
    const mobileDrawer = document.getElementById("mobileNavDrawer");

    if (!mobileDrawer || typeof bootstrap === "undefined") {
        return;
    }

    const offcanvasInstance = bootstrap.Offcanvas.getOrCreateInstance(mobileDrawer);

    const closeDrawer = function () {
        if (window.innerWidth < mobileBreakpoint && mobileDrawer.classList.contains("show")) {
            offcanvasInstance.hide();
        }
    };

    // Close drawer after selecting any link on mobile.
    $(document).on("click", "#mobileNavDrawer .nav-link, #mobileNavDrawer .dropdown-item, #mobileNavDrawer .header-mobile-auth-btn", function () {
        closeDrawer();
    });
});

// hero stats
let counted = false;

$(window).on("scroll", function () {
    const $heroStats = $(".hero-stats");
    if (!$heroStats.length) {
        return;
    }

    let sectionTop = $heroStats.offset().top - window.innerHeight + 100;

    if (!counted && $(window).scrollTop() > sectionTop) {

        counted = true;

        $(".counter").each(function () {

            let $this = $(this);
            let target = parseInt($this.data("target"));

            $({ countNum: 0 }).animate(
            { countNum: target },
            {
                duration: 2000,
                easing: "swing",
                step: function () {

                    if(target >= 1000){
                        $this.text((Math.floor(this.countNum)/1000).toFixed(1) + "k+");
                    }else{
                        $this.text(Math.floor(this.countNum) + "+");
                    }

                },
                complete: function () {

                    if(target >= 1000){
                        $this.text((target/1000).toFixed(1) + "k+");
                    }else{
                        $this.text(target + "+");
                    }

                }
            });

        });

    }

});

// Auto-hide success alerts after 3 seconds.
$(document).ready(function () {
    const successAlerts = document.querySelectorAll(".alert.alert-success");
    if (!successAlerts.length) {
        return;
    }

    setTimeout(function () {
        successAlerts.forEach(function (alertEl) {
            if (typeof bootstrap !== "undefined" && bootstrap.Alert) {
                const instance = bootstrap.Alert.getOrCreateInstance(alertEl);
                instance.close();
                return;
            }

            alertEl.style.transition = "opacity .25s ease";
            alertEl.style.opacity = "0";
            setTimeout(function () {
                alertEl.remove();
            }, 250);
        });
    }, 3000);
});

// testimonial sliders
 $(document).ready(function () {

        var owl = $(".testimonial-slider");
        if (!owl.length || typeof $.fn.owlCarousel !== "function") {
            return;
        }

        owl.owlCarousel({
            loop: true,
            margin: 24,
            nav: false,
            dots: false,
            autoplay: true,
            autoplayTimeout: 4000,
            autoplayHoverPause: true,
            responsive: {
                0: { items: 1, stagePadding: 0 },
                576: { items: 1, stagePadding: 0 },
                768: { items: 1, stagePadding: 0 },
                992: { items: 2, stagePadding: 20 },
                1200: { items: 2, stagePadding: 40 }
            }
        });

        $(".next-btn").click(function () {
            owl.trigger('next.owl.carousel');
        });

        $(".prev-btn").click(function () {
            owl.trigger('prev.owl.carousel');
        });

    });

// Faq accordion
$(document).ready(function(){

    $(".faq-question").click(function(){

        var parent = $(this).parent();

        if(parent.hasClass("active")){
            parent.removeClass("active");
            parent.find(".faq-icon")
                  .removeClass("bi-dash")
                  .addClass("bi-plus");
        } else {
            $(".faq-item").removeClass("active");
            $(".faq-icon").removeClass("bi-dash").addClass("bi-plus");

            parent.addClass("active");
            parent.find(".faq-icon")
                  .removeClass("bi-plus")
                  .addClass("bi-dash");
        }

    });

});

// all products page - filter
$(document).ready(function(){

    function updateCount(){
        $("#productCount").text($(".product-item:visible").length);
    }

    function filterProducts(){

        let search = $("#searchInput").val().toLowerCase();
        let brand = $("#brandFilter").val();
        let category = $("#categoryFilter").val();

        $(".product-item").each(function(){

            let name = $(this).data("name").toLowerCase();
            let itemBrand = $(this).data("brand");
            let itemCategory = $(this).data("category");

            let matchSearch = name.includes(search);
            let matchBrand = (brand === "all" || brand === itemBrand);
            let matchCategory = (category === "all" || category === itemCategory);

            if(matchSearch && matchBrand && matchCategory){
                $(this).show();
            } else {
                $(this).hide();
            }
        });

        updateCount();
    }

    $("#searchInput, #brandFilter, #categoryFilter").on("keyup change", function(){
        filterProducts();
    });

    $("#sortFilter").change(function(){

        let sortValue = $(this).val();
        let items = $(".product-item").get();

        items.sort(function(a,b){
            let priceA = parseInt($(a).data("price"));
            let priceB = parseInt($(b).data("price"));

            if(sortValue === "low") return priceA - priceB;
            if(sortValue === "high") return priceB - priceA;
            return 0;
        });

        $.each(items, function(index,item){
            $("#productGrid").append(item);
        });

    });

    updateCount();

});

// add-to-cart page interactions
$(document).ready(function () {
    if (!document.body.classList.contains("add-cart-page")) {
        return;
    }

    const updateQuoteCount = function () {
        $("#quoteItemCount").text($("#quoteItemsWrap [data-item]").length);
    };

    $(document).on("click", ".quote-pack-btn", function () {
        const $group = $(this).closest(".quote-pack-sizes");
        $group.find(".quote-pack-btn").removeClass("active");
        $(this).addClass("active");

        const packText = $(this).text().trim();
        $(this).closest("[data-item]").find(".quote-meta span").text("Pack Size : " + packText);
    });

    $(document).on("click", ".qty-plus", function () {
        const $value = $(this).siblings(".qty-value");
        const qty = parseInt($value.text(), 10) || 1;
        $value.text(qty + 1);
    });

    $(document).on("click", ".qty-minus", function () {
        const $value = $(this).siblings(".qty-value");
        const qty = parseInt($value.text(), 10) || 1;
        $value.text(Math.max(1, qty - 1));
    });

    $(document).on("click", ".quote-remove", function () {
        $(this).closest("[data-item]").remove();
        updateQuoteCount();
    });

    updateQuoteCount();
});


// auth pages interactions
$(document).ready(function () {
    if (!document.body.classList.contains("auth-page")) {
        return;
    }

    $(document).on("click", "[data-auth-switch]", function () {
        const target = $(this).data("auth-switch");
        if (target && window.location.pathname !== target) {
            window.location.href = target;
        }
    });

    $(document).on("click", ".auth-password-toggle", function () {
        const $btn = $(this);
        const $input = $btn.closest(".auth-input-wrap").find(".auth-password-input");

        if (!$input.length) {
            return;
        }

        const isPassword = $input.attr("type") === "password";
        $input.attr("type", isPassword ? "text" : "password");
        $btn.find("i").toggleClass("bi-eye bi-eye-slash");
    });
});

$(document).ready(function(){

    function updateTotals(){

        let grandTotal = 0;
        let itemCount = 0;

        $(".quote-card").each(function(){

            let price = parseFloat($(this).data("price"));
            let qty = parseInt($(this).data("qty"), 10);

            if (!Number.isFinite(qty) || qty < 1) {
                qty = 1;
            }

            let total = price * qty;
            $(this).find(".item-total").text("£" + total.toFixed(2));

            grandTotal += total;
            itemCount++;
        });

        $("#grandTotal").text("£" + grandTotal.toFixed(2));
        $("#itemCount").text(itemCount);
    }

    function collectQuoteItems() {
        const items = [];

        $(".quote-card").each(function(){
            const $card = $(this);
            const productName = $.trim($card.find("h5").first().text());
            const packSizeText = $.trim($card.find(".pack-size").text()).replace("Pack Size :", "").trim();
            const qty = parseInt($card.data("qty"), 10) || 1;
            const unitPrice = parseFloat($card.data("price")) || 0;

            if (!productName || unitPrice <= 0) {
                return;
            }

            items.push({
                product_name: productName,
                pack_size: packSizeText || null,
                qty: qty,
                unit_price: unitPrice
            });
        });

        return items;
    }

    // Delete item
    $(document).on("click", ".delete-item", function(){
        $(this).closest(".quote-card").remove();
        updateTotals();
    });

    $("#quoteRequestForm").on("submit", function(e){
        const items = collectQuoteItems();

        if (items.length === 0) {
            e.preventDefault();
            alert("Please keep at least one product before submitting.");
            return;
        }

        $("#itemsJsonField").val(JSON.stringify(items));
    });

    updateTotals();

});
