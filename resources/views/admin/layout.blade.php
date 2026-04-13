<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') | 7's Trading</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f4f7; }
        .sidebar { min-height: 100vh; background: #211f2c; }
        .sidebar a { color: #d6d2e5; text-decoration: none; display: block; padding: 10px 14px; border-radius: 8px; }
        .sidebar a:hover, .sidebar a.active { background: #6f2dbd; color: #fff; }
        .brand { color: #fff; font-weight: 700; }
        .card-stat { border: 0; border-radius: 12px; }
    </style>
    @stack('styles')
</head>
<body>
<div class="container-fluid">
    <div class="row g-0">
        <aside class="col-md-3 col-lg-2 p-3 sidebar">
            <div class="brand mb-4">7's Trading Admin</div>
            <nav class="d-grid gap-2">
                <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">Dashboard</a>
                <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">Products</a>
                <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">Categories</a>
                <a href="{{ route('admin.brands.index') }}" class="{{ request()->routeIs('admin.brands.*') ? 'active' : '' }}">Brands</a>
                <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">Orders</a>
                <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">Signed Up Users</a>
                <a href="{{ url('/') }}" target="_blank">View Website</a>
            </nav>
            <form action="{{ route('admin.logout') }}" method="POST" class="mt-4">
                @csrf
                <button class="btn btn-sm btn-outline-light w-100">Logout</button>
            </form>
        </aside>

        <main class="col-md-9 col-lg-10 p-4 p-lg-5">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
                <h1 class="h4 mb-0">@yield('heading', 'Dashboard')</h1>
                <small class="text-muted">{{ now()->format('d M Y, h:i A') }}</small>
            </div>

            @if(session('status'))
                <div class="alert alert-success">{{ session('status') }}</div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if(!empty($pageWarning))
                <div class="alert alert-warning">{{ $pageWarning }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const successAlerts = document.querySelectorAll('.alert.alert-success');
        if (!successAlerts.length) {
            return;
        }

        setTimeout(function () {
            successAlerts.forEach(function (alertEl) {
                const instance = bootstrap.Alert.getOrCreateInstance(alertEl);
                instance.close();
            });
        }, 3000);
    });
</script>
@stack('scripts')
</body>
</html>
