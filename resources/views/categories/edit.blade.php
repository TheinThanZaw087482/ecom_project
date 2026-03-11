@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')
<h4 class="mb-3">Edit Category</h4>
<div class="card p-4">
    <form method="post" action="{{ route('categories.update', $category) }}">
        @csrf
        @method('put')
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
            @error('name')<div class="text-danger small">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description', $category->description) }}</textarea>
        </div>
        <div class="d-flex gap-2">
            <button class="btn btn-accent" type="submit">Update</button>
            <a href="{{ route('categories.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
