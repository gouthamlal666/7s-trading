@extends('admin.layout')

@section('title', 'Dashboard')
@section('heading', 'Admin Dashboard')

@section('content')
@if(!empty($dashboardWarning))
<div class="alert alert-warning">{{ $dashboardWarning }}</div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card card-stat shadow-sm"><div class="card-body"><div class="text-muted">Products</div><div class="h3 mb-0">{{ $stats['products'] }}</div></div></div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat shadow-sm"><div class="card-body"><div class="text-muted">Orders</div><div class="h3 mb-0">{{ $stats['orders'] }}</div></div></div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat shadow-sm"><div class="card-body"><div class="text-muted">Pending Orders</div><div class="h3 mb-0">{{ $stats['pending_orders'] }}</div></div></div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat shadow-sm"><div class="card-body"><div class="text-muted">Admins</div><div class="h3 mb-0">{{ $stats['admins'] }}</div></div></div>
    </div>
    <div class="col-md-3">
        <div class="card card-stat shadow-sm"><div class="card-body"><div class="text-muted">Customers</div><div class="h3 mb-0">{{ $stats['customers'] }}</div></div></div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h2 class="h6">Recent Orders</h2>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead><tr><th>No.</th><th>Status</th><th>Total</th></tr></thead>
                        <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td><a href="{{ route('admin.orders.show', $order) }}">{{ $order->order_number }}</a></td>
                                <td><span class="badge text-bg-secondary text-capitalize">{{ $order->status }}</span></td>
                                <td>£{{ number_format((float) $order->grandTotalAmount(), 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-muted">No orders yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h2 class="h6">Recent Products</h2>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead><tr><th>Name</th><th>Pack</th><th>Price</th></tr></thead>
                        <tbody>
                        @forelse($recentProducts as $product)
                            <tr>
                                <td>{{ $product->name }}</td>
                                <td>{{ $product->pack_size }}</td>
                                <td>£{{ number_format((float) $product->price, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-muted">No products yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-12">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h2 class="h6 mb-0">Recent Signups</h2>
                    <a href="{{ route('admin.users.index') }}" class="small">View all users</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm align-middle">
                        <thead><tr><th>Name</th><th>Email</th><th>Company</th><th>Phone</th><th>Joined</th></tr></thead>
                        <tbody>
                        @forelse($recentUsers as $user)
                            <tr>
                                <td>{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->company_name ?: '-' }}</td>
                                <td>{{ $user->phone ?: '-' }}</td>
                                <td>{{ optional($user->created_at)->format('d M Y, h:i A') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-muted">No customer signups yet.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
