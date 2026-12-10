
@extends('layouts.app')

@section('title', 'Add Category - Kinetix Vault')

@section('content')

    <h1>Add New Category</h1>

    <div class="card">

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf

            <label>Category Name</label>
            <input type="text" name="name" value="{{ old('name') }}"
                placeholder="Enter category name" required>

            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Description</label>
            <textarea name="description" rows="4"
                placeholder="Enter category description">{{ old('description') }}</textarea>

            @error('description')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn">
                Save Category
            </button>

            <a href="{{ route('categories.index') }}" class="btn">
                Cancel
            </a>

        </form>

    </div>

@endsection
