@extends('admin.layout')

@section('title', 'Products')
@section('heading', 'Products')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
    <form action="{{ route('admin.products.index') }}" method="GET" class="row g-2 align-items-end flex-grow-1">
        <div class="col-12 col-xl-4">
            <label for="search" class="form-label mb-1">Search products</label>
            <input
                type="text"
                id="search"
                name="search"
                value="{{ $filters['search'] ?? '' }}"
                class="form-control"
                placeholder="Search by product, category or brand"
            >
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <label for="category_id" class="form-label mb-1">Category</label>
            <select id="category_id" name="category_id" class="form-select">
                <option value="">All categories</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(($filters['category_id'] ?? '') === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-6 col-xl-3">
            <label for="brand_id" class="form-label mb-1">Brand</label>
            <select id="brand_id" name="brand_id" class="form-select">
                <option value="">All brands</option>
                @foreach($brands as $brand)
                    <option value="{{ $brand->id }}" @selected(($filters['brand_id'] ?? '') === (string) $brand->id)>{{ $brand->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-xl-2 d-flex gap-2">
            <button type="submit" class="btn btn-dark flex-fill">Search</button>
        </div>
    </form>

    <a href="{{ route('admin.products.create') }}" class="btn btn-primary">Add Product</a>
</div>
<div class="card shadow-sm border-0">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <div class="text-muted small">
                Showing {{ $products->count() }} of {{ $products->total() }} products
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Name</th><th>Category</th><th>Brand</th><th>Pack</th><th>Price</th><th>No of Products</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->category->name ?? '-' }}</td>
                        <td>{{ $product->brandRelation->name ?? $product->brand ?? '-' }}</td>
                        <td>{{ $product->pack_size }}</td>
                        <td>£{{ number_format((float) $product->price, 2) }}</td>
                        <td>{{ (int) ($product->stock_quantity ?? 0) }}</td>
                        <td><span class="badge {{ $product->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">{{ $product->is_active ? 'Active' : 'Inactive' }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.products.edit', $product) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this product?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-muted">No products found.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        {{ $products->links() }}
    </div>
</div>
@endsection
