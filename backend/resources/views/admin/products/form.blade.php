@extends('layouts.admin')

@section('title', $product->exists ? 'Edit Product' : 'Create Product')

@section('content')
    <h1>{{ $product->exists ? 'Edit Product' : 'Create Product' }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" class="card card-body">
        @csrf
        @if ($product->exists)
            @method('PUT')
        @endif
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input name="name" class="form-control" value="{{ old('name', $product->name) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Category</label>
            <select name="category_id" class="form-select">
                <option value="">Uncategorized</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description', $product->description) }}</textarea>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Price</label>
                <input name="price" type="number" step="0.01" min="0" class="form-control" value="{{ old('price', $product->price) }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Stock</label>
                <input name="stock" type="number" min="0" class="form-control" value="{{ old('stock', $product->stock ?? 0) }}" required>
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Image</label>
                <input name="image" type="file" class="form-control">
            </div>
        </div>
        <div class="form-check mb-3">
            <input name="is_active" value="1" type="checkbox" class="form-check-input" @checked(old('is_active', $product->is_active))>
            <label class="form-check-label">Active</label>
        </div>
        <button class="btn btn-primary">{{ $product->exists ? 'Update' : 'Create' }}</button>
    </form>
@endsection
