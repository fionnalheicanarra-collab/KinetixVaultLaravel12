@extends('layouts.app')

@section('title', 'Add Product - Kinetix Vault')

@section('content')

    <h1>Add New Product</h1>

    <div class="card">

        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <label>Product Name</label>
            <input type="text" name="name"
                value="{{ old('name') }}"
                placeholder="Enter product name" required>

            @error('name')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Category</label>
            <select name="category_id" required>
                <option value="">Select Category</option>

                @foreach($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach

            </select>

            @error('category_id')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Description</label>
            <textarea name="description" rows="4"
                placeholder="Enter product description">{{ old('description') }}</textarea>

            @error('description')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Price (₱)</label>
            <input type="number" name="price" step="0.01" min="0"
                value="{{ old('price') }}"
                placeholder="Enter price" required>

            @error('price')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Stock Quantity</label>
            <input type="number" name="stock" min="0"
                value="{{ old('stock', 0) }}"
                placeholder="Enter stock quantity" required>

            @error('stock')
                <p class="error">{{ $message }}</p>
            @enderror

            <label>Product Image</label>
            <input type="file" name="image" accept="image/*">

            @error('image')
                <p class="error">{{ $message }}</p>
            @enderror

            <button type="submit" class="btn">
                Save Product
            </button>

            <a href="{{ route('products.index') }}" class="btn">
                Cancel
            </a>

        </form>

    </div>

@endsection
