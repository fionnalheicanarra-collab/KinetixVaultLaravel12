@extends('layouts.app')

@section('title', 'Edit Category - Kinetix Vault')

@section('content')

    <h1>Edit Category</h1>

    <div class="card">

        <form action="{{ route('categories.update', $category->id) }}" method="POST">
            @csrf
            @method('PUT')

            <label>Category Name</label>
            <input type="text" name="name"
                value="{{ old('name', $category->name) }}" required>

            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Description</label>
            <textarea name="description" rows="4">{{ old('description', $category->description) }}</textarea>

            @error('description')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn">
                Update Category
            </button>

            <a href="{{ route('categories.index') }}" class="btn">
                Cancel
            </a>

        </form>

    </div>

@endsection
