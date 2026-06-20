@extends('layouts.admin')

@section('title', $category->exists ? 'Edit Category' : 'Create Category')

@section('content')
    <h1>{{ $category->exists ? 'Edit Category' : 'Create Category' }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="card card-body">
        @csrf
        @if ($category->exists)
            @method('PUT')
        @endif
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input name="name" class="form-control" value="{{ old('name', $category->name) }}" required>
        </div>
        <button class="btn btn-primary">{{ $category->exists ? 'Update' : 'Create' }}</button>
    </form>
@endsection
