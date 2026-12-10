@extends('layouts.app')

@section('title', 'Collections - KinetixVault')

@section('content')

<div class="catalog-header">
    <div>
        <p class="eyebrow">KINETIXVAULT COLLECTION</p>
        <h1>Explore Our Collectibles</h1>
        <p>Discover figures, model kits, and exclusive collectibles.</p>
    </div>

    <a href="{{ route('products.create') }}" class="btn">
        + Add New Product
    </a>
</div>

<div class="catalog-info">
    <h2>All Products</h2>
    <span>{{ $products->total() }} Collectibles Available</span>
</div>

<div class="product-grid">

    @forelse($products as $product)

        <div class="product-card">

            <div class="product-image">
                @if($product->image)
                    <img src="{{ $product->image }}" alt="{{ $product->name }}">
                @else
                    <div class="no-image">NO IMAGE AVAILABLE</div>
                @endif
            </div>

            <div class="product-details">

                <span class="product-category">
                    {{ $product->category->name }}
                </span>

                <h3>{{ $product->name }}</h3>

                <div class="product-price">
                    ₱{{ number_format($product->price, 2) }}
                </div>

                <p class="stock">
                    Stock: {{ $product->stock }}
                </p>

                <div class="product-actions">

                    <a href="{{ route('products.show', $product->id) }}"
                       class="btn view-btn">
                        View
                    </a>

                    <a href="{{ route('products.edit', $product->id) }}"
                       class="btn edit-btn">
                        Edit
                    </a>

                    <form action="{{ route('products.destroy', $product->id) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this product?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn delete-btn">
                            Delete
                        </button>

                    </form>

                </div>

            </div>

        </div>

    @empty

        <p>No products found. Add your first collectible!</p>

    @endforelse

</div>

<div class="pagination">
    {{ $products->links() }}
</div>

<style>
    .catalog-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 20px;
        flex-wrap: wrap;
        margin-bottom: 45px;
    }

    .eyebrow {
        color: #d5ad65;
        letter-spacing: 3px;
        font-size: 12px;
        margin-bottom: 12px;
    }

    .catalog-header h1 {
        font-size: 36px;
        margin-bottom: 12px;
    }

    .catalog-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        gap: 15px;
    }

    .catalog-info span {
        color: #aaa;
        font-size: 14px;
    }

    .product-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 22px;
    }

    .product-card {
        background: #1b1b1b;
        border: 1px solid #333;
        border-radius: 10px;
        overflow: hidden;
        transition: 0.3s;
    }

    .product-card:hover {
        transform: translateY(-5px);
        border-color: #d5ad65;
    }

    .product-image {
        width: 100%;
        height: 230px;
        background: #252525;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .product-image img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        padding: 12px;
    }

    .no-image {
        color: #777;
        font-size: 12px;
    }

    .product-details {
        padding: 18px;
    }

    .product-category {
        color: #d5ad65;
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .product-details h3 {
        color: white;
        font-size: 16px;
        margin: 12px 0;
        min-height: 38px;
    }

    .product-price {
        color: #d5ad65;
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 10px;
    }

    .stock {
        font-size: 13px;
        margin-bottom: 18px;
    }

    .product-actions {
        display: flex;
        gap: 8px;
    }

    .product-actions form {
        flex: 1;
    }

    .product-actions .btn {
        display: block;
        width: 100%;
        text-align: center;
        font-size: 12px;
        padding: 10px 5px;
        white-space: nowrap;
    }

    .view-btn {
        background: #343434;
        color: white;
        border: 1px solid #d5ad65;
    }

    .view-btn:hover {
        background: #d5ad65;
        color: #111;
    }

    .edit-btn {
        background: #d5ad65;
    }

    .delete-btn {
        background: #a83232;
        color: white;
    }

    .pagination {
        margin-top: 35px;
        display: flex;
        justify-content: center;
    }

    .pagination nav {
        background: transparent;
        padding: 0;
        border: none;
    }

    @media(max-width: 1000px) {
        .product-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media(max-width: 700px) {
        .product-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 12px;
        }

        .product-image {
            height: 170px;
        }

        .product-details {
            padding: 12px;
        }

        .catalog-header h1 {
            font-size: 27px;
        }
    }

    @media(max-width: 380px) {
        .product-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

@endsection
