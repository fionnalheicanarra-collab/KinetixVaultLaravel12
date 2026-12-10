@extends('layouts.app')

@section('title', $product->name . ' - KinetixVault')

@section('content')

<div class="details-container">

    <a href="{{ route('products.index') }}" class="back-link">
        ← Back to Collection
    </a>

    <div class="details-card">

        <div class="details-image">
            @if($product->image)
                <img src="{{ $product->image }}" alt="{{ $product->name }}">
            @else
                <div class="no-image">NO IMAGE AVAILABLE</div>
            @endif
        </div>

        <div class="details-info">

            <p class="eyebrow">KINETIXVAULT EXCLUSIVE COLLECTION</p>

            <span class="category">
                {{ $product->category->name }}
            </span>

            <h1>{{ $product->name }}</h1>

            <div class="price">
                ₱{{ number_format($product->price, 2) }}
            </div>

            <div class="stock">
                @if($product->stock > 0)
                    <span class="available">● In Stock</span>
                @else
                    <span class="unavailable">● Out of Stock</span>
                @endif

                <span>{{ $product->stock }} available</span>
            </div>

            <div class="description">
                <h3>Product Description</h3>

                <p>
                    {{ $product->description ?: 'No product description available.' }}
                </p>
            </div>

            <div class="details-actions">

                <a href="{{ route('products.edit', $product->id) }}" class="btn">
                    Edit Product
                </a>

                <a href="{{ route('products.index') }}" class="secondary-btn">
                    Continue Browsing
                </a>

            </div>

        </div>

    </div>

</div>

<style>
    .details-container {
        max-width: 1100px;
        margin: auto;
    }

    .back-link {
        display: inline-block;
        color: #d5ad65;
        text-decoration: none;
        margin-bottom: 25px;
    }

    .details-card {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        background: #1b1b1b;
        border: 1px solid #333;
        border-radius: 12px;
        padding: 30px;
    }

    .details-image {
        min-height: 400px;
        background: #252525;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
    }

    .details-image img {
        width: 100%;
        height: 400px;
        object-fit: contain;
        padding: 20px;
    }

    .no-image {
        color: #888;
    }

    .eyebrow {
        color: #d5ad65;
        letter-spacing: 2px;
        font-size: 11px;
        margin-bottom: 20px;
    }

    .category {
        color: #d5ad65;
        text-transform: uppercase;
        font-size: 12px;
    }

    .details-info h1 {
        margin-top: 15px;
        font-size: 32px;
    }

    .price {
        color: #d5ad65;
        font-size: 28px;
        font-weight: bold;
        margin: 20px 0;
    }

    .stock {
        display: flex;
        gap: 15px;
        color: #aaa;
        margin-bottom: 30px;
        font-size: 14px;
    }

    .available {
        color: #70cf91;
    }

    .unavailable {
        color: #ff7777;
    }

    .description {
        border-top: 1px solid #333;
        padding-top: 20px;
        margin-bottom: 30px;
    }

    .description h3 {
        margin-bottom: 12px;
        color: #d5ad65;
    }

    .details-actions {
        display: flex;
        flex-wrap: wrap;
        gap: 12px;
    }

    .secondary-btn {
        display: inline-block;
        padding: 11px 17px;
        border: 1px solid #d5ad65;
        border-radius: 5px;
        color: #d5ad65;
        text-decoration: none;
    }

    @media(max-width: 750px) {
        .details-card {
            grid-template-columns: 1fr;
            padding: 18px;
        }

        .details-image,
        .details-image img {
            min-height: 280px;
            height: 280px;
        }

        .details-info h1 {
            font-size: 25px;
        }
    }
</style>

@endsection
