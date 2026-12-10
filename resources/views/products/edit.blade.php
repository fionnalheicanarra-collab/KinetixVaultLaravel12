@extends('layouts.app')

@section('title', 'Edit Product - Kinetix Vault')

@section('content')

@php
    $currentImage = $product->image;

    if ($currentImage && filter_var($currentImage, FILTER_VALIDATE_URL)) {
        $imageUrl = $currentImage;
    } elseif ($currentImage) {
        $imageUrl = asset('storage/' . $currentImage);
    } else {
        $imageUrl = null;
    }
@endphp

<h1>Edit Product</h1>

<div class="card">

    <form action="{{ route('products.update', $product->id) }}"
          method="POST" enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <label>Product Name</label>
        <input type="text" name="name"
            value="{{ old('name', $product->name) }}" required>

        @error('name')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Category</label>
        <select name="category_id" required>
            @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>

        @error('category_id')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Description</label>
        <textarea name="description" rows="4">{{ old('description', $product->description) }}</textarea>

        @error('description')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Price (₱)</label>
        <input type="number" name="price" step="0.01" min="0"
            value="{{ old('price', $product->price) }}" required>

        @error('price')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Stock Quantity</label>
        <input type="number" name="stock" min="0"
            value="{{ old('stock', $product->stock) }}" required>

        @error('stock')
            <p class="error">{{ $message }}</p>
        @enderror

        <label>Current Product Image</label>

        @if($imageUrl)
            <div style="margin: 10px 0 20px;">
                <img src="{{ $imageUrl }}"
                     alt="{{ $product->name }}"
                     style="width:200px; height:200px; object-fit:cover; border-radius:10px;"
                     onerror="this.style.display='none';">
            </div>
        @else
            <p>No image uploaded.</p>
        @endif

        <label>Change Product Image</label>
        <input type="file" name="image" accept="image/*">

        @error('image')
            <p class="error">{{ $message }}</p>
        @enderror

        <button type="submit" class="btn">
            Update Product
        </button>

        <a href="{{ route('products.index') }}" class="btn">
            Cancel
        </a>

    </form>

</div>

@endsection
