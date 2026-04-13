@extends('admin.layout')

@section('title', 'Edit Product')
@section('heading', 'Edit Product')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @method('PUT')
            @include('admin.partials.product-form', ['product' => $product, 'submitLabel' => 'Update Product'])
        </form>
    </div>
</div>
@endsection
