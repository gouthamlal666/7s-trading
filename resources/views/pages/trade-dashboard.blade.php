<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Trade Dashboard | 7's Trading Ltd</title>

<link rel="icon" type="image/jpeg" href="{{ asset('assets/images/Fav-icon.jpg') }}">
<link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/images/Fav-icon.png') }}">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body class="trade-dashboard-body">

@include('partials.header')

<main class="trade-dashboard-main">
    <section class="trade-dashboard-section py-4 py-lg-5">
        <div class="container">
            @if(!empty($dashboardWarning))
                <div class="alert alert-warning trade-dashboard-alert">{{ $dashboardWarning }}</div>
            @endif

            <div class="trade-dashboard-layout">
                <aside class="trade-dashboard-sidebar">
                    <div class="trade-dashboard-sidebar-card">
                        <span class="trade-dashboard-sidebar-kicker">Trade Account</span>
                        <h2>{{ $user->company_name ?: ($user->trading_name ?: $user->name) }}</h2>
                        <p>Manage your wholesale relationship, view recent orders, and keep your account information up to date.</p>
                        <div class="trade-dashboard-company-meta">
                            <span><i class="bi bi-envelope"></i>{{ $user->email }}</span>
                            @if(!empty($user->phone))
                                <span><i class="bi bi-telephone"></i>{{ $user->phone }}</span>
                            @endif
                        </div>
                    </div>

                    <nav class="trade-dashboard-nav">
                        <a href="#overview" class="trade-dashboard-nav-link active"><i class="bi bi-grid"></i><span>Overview</span></a>
                        <a href="#orders" class="trade-dashboard-nav-link"><i class="bi bi-box-seam"></i><span>Orders</span></a>
                        <a href="#notifications" class="trade-dashboard-nav-link"><i class="bi bi-bell"></i><span>Notifications</span></a>
                        <a href="#support" class="trade-dashboard-nav-link"><i class="bi bi-headset"></i><span>Support & Help</span></a>
                        <a href="#profile" class="trade-dashboard-nav-link"><i class="bi bi-person"></i><span>Profile</span></a>
                        <a href="#security" class="trade-dashboard-nav-link"><i class="bi bi-shield-lock"></i><span>Reset Password</span></a>
                    </nav>
                </aside>

                <div class="trade-dashboard-content">
                    <section id="overview" class="trade-dashboard-welcome">
                        <div class="trade-dashboard-welcome-copy">
                            <span class="trade-dashboard-kicker">Welcome Back</span>
                            <h1>Hello {{ strtok((string) $user->name, ' ') ?: $user->name }}</h1>
                            <p>Track orders, review account activity, and place fresh product requests from one place.</p>
                        </div>

                        <div class="trade-dashboard-welcome-user">
                            <div class="trade-dashboard-user-name">{{ $user->name }}</div>
                            <div class="trade-dashboard-user-email">{{ $user->email }}</div>
                        </div>
                    </section>

                    <div class="trade-dashboard-stats-grid">
                        <article class="trade-dashboard-stat-card">
                            <div class="trade-dashboard-stat-head">
                                <span>Total Orders</span>
                                <i class="bi bi-bag-check"></i>
                            </div>
                            <strong>{{ $stats['total_orders'] }}</strong>
                            <p>Wholesale requests submitted through your account.</p>
                        </article>

                        <article class="trade-dashboard-stat-card">
                            <div class="trade-dashboard-stat-head">
                                <span>Active Orders</span>
                                <i class="bi bi-hourglass-split"></i>
                            </div>
                            <strong>{{ $stats['active_orders'] }}</strong>
                            <p>Pending, approved, or processing orders currently open.</p>
                        </article>

                        <article class="trade-dashboard-stat-card">
                            <div class="trade-dashboard-stat-head">
                                <span>Total Spend</span>
                                <i class="bi bi-currency-pound"></i>
                            </div>
                            <strong>GBP {{ number_format((float) $stats['total_spend'], 2) }}</strong>
                            <p>Total order value including VAT across your account.</p>
                        </article>

                        <article class="trade-dashboard-stat-card">
                            <div class="trade-dashboard-stat-head">
                                <span>Notifications</span>
                                <i class="bi bi-bell"></i>
                            </div>
                            <strong>{{ $stats['notifications'] }}</strong>
                            <p>Recent order and account updates available to review.</p>
                        </article>
                    </div>

                    <section id="orders" class="trade-dashboard-panel">
                        <div class="trade-dashboard-panel-head">
                            <div>
                                <h3>Order Status</h3>
                                <p>See your most recent quote requests and where each one stands.</p>
                            </div>
                            <a href="{{ route('our-products') }}" class="trade-dashboard-action-btn">Place New Order</a>
                        </div>

                        <div class="trade-dashboard-status-grid">
                            @foreach(['pending', 'approved', 'processing', 'completed', 'cancelled'] as $status)
                                <div class="trade-dashboard-status-chip status-{{ $status }}">
                                    <span>{{ ucfirst($status) }}</span>
                                    <strong>{{ (int) ($statusCounts[$status] ?? 0) }}</strong>
                                </div>
                            @endforeach
                        </div>

                        <div class="trade-dashboard-orders-list">
                            @forelse($recentOrders as $order)
                                <article class="trade-dashboard-order-card">
                                    <div class="trade-dashboard-order-top">
                                        <div>
                                            <div class="trade-dashboard-order-number">{{ $order->order_number }}</div>
                                            <div class="trade-dashboard-order-meta">
                                                {{ $order->items_count ?? 0 }} item{{ ($order->items_count ?? 0) === 1 ? '' : 's' }}
                                                <span class="trade-dashboard-dot"></span>
                                                {{ optional($order->created_at)->format('d M Y') }}
                                            </div>
                                        </div>
                                        <span class="trade-dashboard-order-badge order-{{ $order->status }}">{{ ucfirst((string) $order->status) }}</span>
                                    </div>

                                    <div class="trade-dashboard-order-bottom">
                                        <div class="trade-dashboard-order-total">GBP {{ number_format($order->grandTotalAmount(), 2) }}</div>
                                        <div class="trade-dashboard-order-caption">Inclusive of VAT</div>
                                    </div>
                                </article>
                            @empty
                                <div class="trade-dashboard-empty-card">
                                    <h4>No orders yet</h4>
                                    <p>You have not submitted a quote request yet. Browse our catalog and build your first trade cart when ready.</p>
                                    <a href="{{ route('our-products') }}" class="trade-dashboard-action-btn">Explore Products</a>
                                </div>
                            @endforelse
                        </div>
                    </section>

                    <div class="row g-4 mt-1">
                        <div class="col-xl-6">
                            <section id="notifications" class="trade-dashboard-panel h-100">
                                <div class="trade-dashboard-panel-head compact">
                                    <div>
                                        <h3>Notifications</h3>
                                        <p>Recent account and order updates.</p>
                                    </div>
                                </div>

                                <div class="trade-dashboard-notification-list">
                                    @foreach($notifications as $notification)
                                        <article class="trade-dashboard-notification tone-{{ $notification['tone'] }}">
                                            <div class="trade-dashboard-notification-icon">
                                                <i class="bi {{ $notification['icon'] }}"></i>
                                            </div>
                                            <div>
                                                <h4>{{ $notification['title'] }}</h4>
                                                <p>{{ $notification['body'] }}</p>
                                                <span>{{ $notification['meta'] }}</span>
                                            </div>
                                        </article>
                                    @endforeach
                                </div>
                            </section>
                        </div>

                        <div class="col-xl-6">
                            <section id="support" class="trade-dashboard-panel h-100">
                                <div class="trade-dashboard-panel-head compact">
                                    <div>
                                        <h3>Support & Help</h3>
                                        <p>Fast ways to get help from the 7’s Trading team.</p>
                                    </div>
                                </div>

                                <div class="trade-dashboard-help-list">
                                    <a href="tel:+447923449586" class="trade-dashboard-help-card">
                                        <i class="bi bi-telephone"></i>
                                        <div>
                                            <strong>Call Support</strong>
                                            <span>+44 07923 449 586</span>
                                        </div>
                                    </a>
                                    <a href="mailto:sales@7strading.co.uk" class="trade-dashboard-help-card">
                                        <i class="bi bi-envelope"></i>
                                        <div>
                                            <strong>Email Support</strong>
                                            <span>sales@7strading.co.uk</span>
                                        </div>
                                    </a>
                                    <a href="/contactus" class="trade-dashboard-help-card">
                                        <i class="bi bi-chat-dots"></i>
                                        <div>
                                            <strong>Contact Form</strong>
                                            <span>Send our team a message anytime.</span>
                                        </div>
                                    </a>
                                </div>

                                <div class="trade-dashboard-help-note">
                                    <h4>Need help with a new request?</h4>
                                    <p>Our wholesale support team can help with product availability, account details, and order follow-ups.</p>
                                </div>
                            </section>
                        </div>
                    </div>

                    <div class="row g-4 mt-1">
                        <div class="col-xl-7">
                            <section id="profile" class="trade-dashboard-panel">
                                <div class="trade-dashboard-panel-head compact">
                                    <div>
                                        <h3>Profile Information</h3>
                                        <p>Keep your trade contact and business details current.</p>
                                    </div>
                                </div>

                                @if($errors->profileUpdate->any())
                                    <div class="alert alert-danger trade-dashboard-form-alert">
                                        <ul class="mb-0">
                                            @foreach($errors->profileUpdate->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form action="{{ route('trade.profile.update') }}" method="POST" class="trade-dashboard-form">
                                    @csrf
                                    @method('PATCH')

                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="trade-dashboard-label">Full Name</label>
                                            <input type="text" name="name" class="trade-dashboard-input" value="{{ old('name', $user->name) }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="trade-dashboard-label">Email Address</label>
                                            <input type="email" name="email" class="trade-dashboard-input" value="{{ old('email', $user->email) }}" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="trade-dashboard-label">Phone Number</label>
                                            <input type="text" name="phone" class="trade-dashboard-input" value="{{ old('phone', $user->phone) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="trade-dashboard-label">Job Title</label>
                                            <input type="text" name="job_title" class="trade-dashboard-input" value="{{ old('job_title', $user->job_title) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="trade-dashboard-label">Company Name</label>
                                            <input type="text" name="company_name" class="trade-dashboard-input" value="{{ old('company_name', $user->company_name) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="trade-dashboard-label">Trading Name</label>
                                            <input type="text" name="trading_name" class="trade-dashboard-input" value="{{ old('trading_name', $user->trading_name) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="trade-dashboard-label">VAT Number</label>
                                            <input type="text" name="vat_number" class="trade-dashboard-input" value="{{ old('vat_number', $user->vat_number) }}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="trade-dashboard-label">Country</label>
                                            <input type="text" name="country" class="trade-dashboard-input" value="{{ old('country', $user->country) }}">
                                        </div>
                                        <div class="col-md-8">
                                            <label class="trade-dashboard-label">Trading Address</label>
                                            <input type="text" name="trading_address" class="trade-dashboard-input" value="{{ old('trading_address', $user->trading_address) }}">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="trade-dashboard-label">Postcode</label>
                                            <input type="text" name="postcode" class="trade-dashboard-input" value="{{ old('postcode', $user->postcode) }}">
                                        </div>
                                    </div>

                                    <button type="submit" class="trade-dashboard-submit-btn mt-4">Update Profile</button>
                                </form>
                            </section>
                        </div>

                        <div class="col-xl-5">
                            <section id="security" class="trade-dashboard-panel h-100">
                                <div class="trade-dashboard-panel-head compact">
                                    <div>
                                        <h3>Reset Password</h3>
                                        <p>Choose a strong password to keep your trade account secure.</p>
                                    </div>
                                </div>

                                @if($errors->passwordUpdate->any())
                                    <div class="alert alert-danger trade-dashboard-form-alert">
                                        <ul class="mb-0">
                                            @foreach($errors->passwordUpdate->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                @endif

                                <form action="{{ route('trade.password.update') }}" method="POST" class="trade-dashboard-form">
                                    @csrf
                                    @method('PUT')

                                    <div class="mb-3">
                                        <label class="trade-dashboard-label">Current Password</label>
                                        <input type="password" name="current_password" class="trade-dashboard-input" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="trade-dashboard-label">New Password</label>
                                        <input type="password" name="password" class="trade-dashboard-input" required>
                                    </div>

                                    <div class="mb-3">
                                        <label class="trade-dashboard-label">Confirm New Password</label>
                                        <input type="password" name="password_confirmation" class="trade-dashboard-input" required>
                                    </div>

                                    <div class="trade-dashboard-security-note">
                                        Use at least 8 characters. Mixing upper and lower case, numbers, and symbols is best.
                                    </div>

                                    <button type="submit" class="trade-dashboard-submit-btn mt-4">Update Password</button>
                                </form>
                            </section>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

@include('partials.footer')

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('assets/js/script.js') }}"></script>
</body>
</html>
