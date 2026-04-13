@extends('admin.layout')

@section('title', 'Order '.$order->order_number)
@section('heading', 'Order '.$order->order_number)

@section('content')
<div class="row g-4">
    <div class="col-lg-4">
            <div class="card shadow-sm border-0">
            <div class="card-body">
                <h2 class="h6">Order Details</h2>
                @php
                    $subTotal = $order->subtotalAmount();
                    $vatAmount = $order->vatAmount();
                    $grandTotal = $order->grandTotalAmount();
                @endphp
                <p class="mb-1"><strong>Customer:</strong> {{ $order->customer_name }}</p>
                <p class="mb-1"><strong>Email:</strong> {{ $order->customer_email ?? '-' }}</p>
                <p class="mb-1"><strong>Phone:</strong> {{ $order->customer_phone ?? '-' }}</p>
                <p class="mb-1"><strong>Subtotal:</strong> £{{ number_format($subTotal, 2) }}</p>
                <p class="mb-1"><strong>VAT (20%):</strong> £{{ number_format($vatAmount, 2) }}</p>
                <p class="mb-3"><strong>Total:</strong> £{{ number_format($grandTotal, 2) }}</p>

                <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="d-grid gap-2">
                    @csrf
                    @method('PATCH')
                    <label class="form-label">Update Status</label>
                    <select name="status" class="form-select">
                        @foreach(['pending', 'approved', 'processing', 'completed', 'cancelled'] as $status)
                            <option value="{{ $status }}" @selected($order->status === $status)>{{ ucfirst($status) }}</option>
                        @endforeach
                    </select>
                    <button class="btn btn-primary">Save Status</button>
                </form>
                <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" class="mt-3" onsubmit="return confirm('Delete this order? This cannot be undone.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger w-100">Delete Order</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h2 class="h6">Items</h2>
                <div class="table-responsive">
                    <table class="table align-middle">
                        <thead><tr><th>Product</th><th>Pack</th><th>Qty</th><th>Unit</th><th>Line Total</th></tr></thead>
                        <tbody>
                        @forelse($order->items as $item)
                            <tr>
                                <td>{{ $item->product_name }}</td>
                                <td>{{ $item->pack_size }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>£{{ number_format((float) $item->unit_price, 2) }}</td>
                                <td>£{{ number_format((float) $item->line_total, 2) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-muted">No items in this order.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
