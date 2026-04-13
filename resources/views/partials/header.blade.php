@php
    $brandNavItems = [
        ['name' => 'Thekkans', 'url' => '/thekkans'],
        ['name' => 'Brahmins', 'url' => '/brahmins'],
        ['name' => 'Marias', 'url' => '/marias'],
        ['name' => 'Vishnu Bhavan', 'url' => '/vishnubhavan'],
    ];
    $tradeLoggedIn = auth()->check() && ! ((bool) (auth()->user()?->is_admin ?? false));
    $tradeUserName = $tradeLoggedIn ? (string) (auth()->user()?->name ?? '') : '';
    $tradeUserName = $tradeUserName !== '' ? strtok($tradeUserName, ' ') : 'Guest';
@endphp

<header class="site-header-fixed">
    <div class="header-top-strip d-none d-lg-block">
        <div class="container header-top-row">
            <div class="header-top-left">
                <a href="tel:+447923449586">+44 07923 449 586</a>
                <span class="header-sep">|</span>
                <a href="mailto:sales@7strading.co.uk">sales@7strading.co.uk</a>
            </div>

            <div class="header-top-right">
                <div class="header-top-auth">
                    @if($tradeLoggedIn)
                        <a href="{{ route('trade.dashboard') }}">Trade Account</a>
                        <span class="header-sep">|</span>
                        <form method="POST" action="{{ route('customer.logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="header-link-btn">Logout</button>
                        </form>
                    @else
                        <a href="/sign-up">Trade Sign Up</a>
                        <span class="header-sep">|</span>
                        <a href="/login">Trade Login</a>
                    @endif
                </div>

                <div class="header-top-social">
                    <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                    <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                    <a href="https://wa.me/447923449586" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </div>

    <div class="header-top-strip header-top-strip-mobile d-lg-none">
        <div class="container header-top-mobile-row">
            <a href="tel:+447923449586">+44 07923 449 586</a>
            <span class="header-sep">|</span>
            <a href="mailto:sales@7strading.co.uk">sales@7strading.co.uk</a>
        </div>
    </div>

    <div class="header-main-wrap d-none d-lg-block">
        <div class="container header-main-grid">
            <a class="navbar-brand header-brand" href="/">
                <img src="{{ asset('assets/images/main-logo.png') }}" class="navbar-logo" alt="7s Trading Logo">
            </a>

            <div class="header-main-tools">
                <form action="{{ route('our-products') }}" method="GET" class="header-search-form">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Search">
                    <button type="submit" class="header-search-btn" aria-label="Search">
                        <i class="bi bi-search"></i>
                    </button>
                </form>

                <div class="header-user-panel">
                    <a href="{{ route('cart.page') }}" class="header-cart-link" aria-label="View cart">
                        <i class="bi bi-cart3 cart-icon"></i>
                        <span class="header-cart-text">Cart</span>
                        <span class="cart-badge">{{ $cartCount ?? 0 }}</span>
                    </a>

                    <div class="header-user-quick">
                        <span>Hello {{ $tradeUserName }}</span>
                        <div class="dropdown account-dropdown">
                            <a href="#" class="account-link dropdown-toggle" id="desktopAccountDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
                                <i class="bi bi-person-circle"></i>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end account-menu" aria-labelledby="desktopAccountDropdown">
                                @if($tradeLoggedIn)
                                    <li><a class="dropdown-item" href="{{ route('trade.dashboard') }}">Dashboard</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li>
                                        <form method="POST" action="{{ route('customer.logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item border-0 bg-transparent w-100 text-start">Logout</button>
                                        </form>
                                    </li>
                                @else
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="/login">Trade Login</a></li>
                                    <li><a class="dropdown-item" href="/sign-up">Trade Sign Up</a></li>
                                @endif
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="header-nav-strip d-none d-lg-block">
        <div class="container">
            <ul class="header-desktop-nav">
                <li><a class="nav-link" href="/">Home</a></li>
                <li><a class="nav-link" href="/aboutus">About Us</a></li>
                <li><a class="nav-link" href="/our-products">Our Products</a></li>
                <li class="dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown" role="button" aria-expanded="false">Brands</a>
                    <ul class="dropdown-menu">
                        @foreach($brandNavItems as $brandItem)
                            <li><a class="dropdown-item" href="{{ $brandItem['url'] }}">{{ $brandItem['name'] }}</a></li>
                        @endforeach
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item" href="{{ route('other-brands') }}">Other Brands</a></li>
                    </ul>
                </li>
                <li><a class="nav-link" href="/contactus">Contact Us</a></li>
            </ul>
        </div>
    </div>

    <div class="header-main-mobile d-lg-none">
        <div class="container header-mobile-grid">
            <a class="navbar-brand header-brand" href="/">
                <img src="{{ asset('assets/images/main-logo.png') }}" class="navbar-logo" alt="7s Trading Logo">
            </a>

            <div class="header-mobile-actions">
                <a href="{{ route('cart.page') }}" class="header-mobile-cart" aria-label="View cart">
                    <i class="bi bi-cart3 cart-icon"></i>
                    <span class="cart-badge">{{ $cartCount ?? 0 }}</span>
                </a>

                <button class="navbar-toggler header-mobile-toggle" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileNavDrawer" aria-controls="mobileNavDrawer" aria-label="Open menu">
                    <i class="bi bi-list"></i>
                </button>
            </div>
        </div>
    </div>

    <div class="header-feature-strip">
        <div class="container">
            <div class="header-feature-text">
                <span>FREE Nationwide Delivery</span>
                <span>|</span>
                <span>Dedicated Customer Support</span>
                <span>|</span>
                <span>Friendly Services</span>
                <span>|</span>
                <span>Great Brands</span>
            </div>
        </div>
    </div>

    <div class="offcanvas offcanvas-end header-mobile-drawer d-lg-none" tabindex="-1" id="mobileNavDrawer" aria-labelledby="mobileNavDrawerLabel">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title" id="mobileNavDrawerLabel">Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
            <div class="header-mobile-user">
                <span class="header-mobile-user-label">Hello {{ $tradeUserName }}</span>
                <div class="header-mobile-user-icons">
                    <a href="{{ route('cart.page') }}" class="header-mobile-cart-inline">
                        <i class="bi bi-cart3"></i>
                        <span>{{ $cartCount ?? 0 }}</span>
                    </a>
                </div>
            </div>

            <form action="{{ route('our-products') }}" method="GET" class="header-mobile-search">
                <div class="header-mobile-search-field">
                    <input type="text" name="q" value="{{ request('q') }}" class="form-control mobile-search-input" placeholder="Search">
                    <button type="submit" class="header-mobile-search-btn" aria-label="Search">
                        <i class="bi bi-search"></i>
                    </button>
                </div>
            </form>

            <ul class="header-mobile-nav">
                @if($tradeLoggedIn)
                    <li><a class="nav-link" href="{{ route('trade.dashboard') }}">Dashboard</a></li>
                @endif
                <li><a class="nav-link" href="/">Home</a></li>
                <li><a class="nav-link" href="/aboutus">About Us</a></li>
                <li><a class="nav-link" href="/our-products">Our Products</a></li>
                <li class="header-mobile-nav-label">Brands</li>
                @foreach($brandNavItems as $brandItem)
                    <li><a class="nav-link sub-link" href="{{ $brandItem['url'] }}">{{ $brandItem['name'] }}</a></li>
                @endforeach
                <li><a class="nav-link sub-link" href="{{ route('other-brands') }}">Other Brands</a></li>
                <li><a class="nav-link" href="/contactus">Contact Us</a></li>
            </ul>

            <div class="header-mobile-auth">
                @if($tradeLoggedIn)
                    <form method="POST" action="{{ route('customer.logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-sm header-mobile-auth-btn">Logout</button>
                    </form>
                @else
                    <a href="/login" class="btn btn-sm header-mobile-auth-btn">Trade Login</a>
                    <a href="/sign-up" class="btn btn-sm header-mobile-auth-btn alt">Trade Sign Up</a>
                @endif
            </div>

            <div class="header-mobile-contact">
                <a href="tel:+447923449586">+44 07923 449 586</a>
                <a href="mailto:sales@7strading.co.uk">sales@7strading.co.uk</a>
            </div>

            <div class="header-mobile-social">
                <a href="#" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
                <a href="#" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
                <a href="https://wa.me/447923449586" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
            </div>

            <div class="header-mobile-trust">
                <span>FREE Nationwide Delivery</span>
                <span>Dedicated Customer Support</span>
                <span>Friendly Services</span>
                <span>Great Brands</span>
            </div>
        </div>
    </div>
</header>

@if(session('status'))
    <div class="site-success-toast-wrap">
        <div class="alert alert-success site-success-toast mb-0" role="status" aria-live="polite">{{ session('status') }}</div>
    </div>
@endif
