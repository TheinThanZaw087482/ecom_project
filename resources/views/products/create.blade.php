@extends('layouts.app')

@section('title', 'Add Product')

@section('content')
<h4 class="mb-3">Add Product</h4>
<div class="card p-4">
    <form method="post" action="{{ route('products.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Name</label>
                <input name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Category</label>
                <select name="category_id" class="form-select" required>
                    <option value="">Select</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Price</label>
                <input name="price" type="number" step="0.01" class="form-control" value="{{ old('price') }}" required>
                @error('price')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Stock</label>
                <input name="stock" type="number" class="form-control" value="{{ old('stock') }}" required>
                @error('stock')<div class="text-danger small">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Image</label>
                <input id="imageInput" name="image" type="file" class="form-control" accept="image/*">
                @error('image')<div class="text-danger small">{{ $message }}</div>@enderror
                <div class="mt-3">
                    <div class="small text-muted mb-2">Preview</div>
                    <img id="imagePreview" src="#" alt="Preview" class="img-fluid rounded border d-none" style="max-height: 180px;">
                </div>
            </div>
            <div class="col-12">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button class="btn btn-accent" type="submit">Save</button>
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const imageInput = document.getElementById('imageInput');
    const imagePreview = document.getElementById('imagePreview');

    imageInput?.addEventListener('change', (event) => {
        const [file] = event.target.files || [];
        if (!file) {
            imagePreview.classList.add('d-none');
            imagePreview.src = '#';
            return;
        }
        imagePreview.src = URL.createObjectURL(file);
        imagePreview.classList.remove('d-none');
    });
</script>
@endpush
