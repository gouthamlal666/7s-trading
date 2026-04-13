@extends('admin.layout')

@section('title', 'Create Product')
@section('heading', 'Create Product')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-body">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
            @include('admin.partials.product-form', ['submitLabel' => 'Create Product'])
        </form>
    </div>
</div>
@endsection
