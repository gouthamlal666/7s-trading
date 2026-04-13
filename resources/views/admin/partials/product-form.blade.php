@csrf
@php($editingProduct = $product ?? null)
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Category</label>
        <select name="category_id" class="form-select" required>
            <option value="">Select category</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', optional($editingProduct)->category_id) == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-6">
        <label class="form-label">Name</label>
        <input name="name" class="form-control" value="{{ old('name', optional($editingProduct)->name) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Brand</label>
        <select name="brand_id" class="form-select" required>
            <option value="">Select brand</option>
            @foreach($brands as $brand)
                <option value="{{ $brand->id }}" @selected(old('brand_id', optional($editingProduct)->brand_id) == $brand->id)>{{ $brand->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label">Pack Size</label>
        <input name="pack_size" class="form-control" value="{{ old('pack_size', optional($editingProduct)->pack_size ?? '500g') }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">Price</label>
        <input type="number" step="0.01" min="0" name="price" class="form-control" value="{{ old('price', optional($editingProduct)->price) }}" required>
    </div>
    <div class="col-md-3">
        <label class="form-label">No of Products</label>
        <input type="number" min="0" step="1" name="stock_quantity" class="form-control" value="{{ old('stock_quantity', optional($editingProduct)->stock_quantity ?? 0) }}">
    </div>
    <div class="col-md-6">
        <label class="form-label">Featured Image</label>
        <input type="file" name="image" id="featured-image-input" class="form-control" accept="image/*">
        @if(optional($editingProduct)->image)
            @php($existingImage = str_starts_with($editingProduct->image, 'http') ? $editingProduct->image : asset($editingProduct->image))
            <div class="mt-2">
                <img id="featured-image-preview" src="{{ $existingImage }}" alt="Featured Image" style="max-height:120px; border-radius:8px;">
            </div>
        @else
            <div class="mt-2">
                <img id="featured-image-preview" src="" alt="Featured Image" style="max-height:120px; border-radius:8px; display:none;">
            </div>
        @endif
    </div>
    <div class="col-md-6 d-flex align-items-end">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active" @checked(old('is_active', optional($editingProduct)->is_active ?? true))>
            <label class="form-check-label" for="is_active">Active</label>
        </div>
    </div>
    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" rows="4" class="form-control">{{ old('description', optional($editingProduct)->description) }}</textarea>
    </div>
</div>
<div class="mt-3">
    <button class="btn btn-primary">{{ $submitLabel ?? 'Save Product' }}</button>
    <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">Cancel</a>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const input = document.getElementById('featured-image-input');
    const preview = document.getElementById('featured-image-preview');
    if (!input || !preview) return;

    input.addEventListener('change', function (event) {
        const file = event.target.files && event.target.files[0];
        if (!file) return;

        const objectUrl = URL.createObjectURL(file);
        preview.src = objectUrl;
        preview.style.display = 'block';
    });
});
</script>
