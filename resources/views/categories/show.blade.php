@extends('layouts.app')

@section('title', $category->name . ' - Laundry Shop')

@section('content')
<div class="container">
    <div class="page-header">
        <a href="{{ route('categories.index') }}" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i> Back to Categories
        </a>
        <h1>{{ $category->name }}</h1>
    </div>
    
    @if($category->description)
        <p class="category-description">{{ $category->description }}</p>
    @endif
    
    @if($products->count() > 0)
        <div class="products-grid">
            @foreach($products as $product)
                <div class="product-card">
                    <div class="product-image">
                        @php
                            $imagePath = public_path('images/' . $product->image);
                            $hasValidImage = $product->image && file_exists($imagePath) && filesize($imagePath) > 1000;
                        @endphp
                        @if($hasValidImage)
                            <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}" onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'product-image-placeholder\'><i class=\'fas fa-tshirt\'></i></div>';">
                        @else
                            <div class="product-image-placeholder">
                                <i class="fas fa-tshirt"></i>
                                <span>{{ substr($product->name, 0, 20) }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="product-info">
                        <h3>{{ $product->name }}</h3>
                        <p>{{ Str::limit($product->description ?? 'Quality laundry service', 100) }}</p>
                        <div class="product-footer">
                            <span class="product-price">${{ number_format($product->price, 2) }}</span>
                            <div class="product-actions-home">
                                <a href="{{ route('products.show', $product) }}" class="btn btn-outline btn-sm">View</a>
                                @if($product->is_active)
                                    <form action="{{ route('cart.add', $product) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            <i class="fas fa-cart-plus"></i> Add to Cart
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <!-- Pagination -->
        <div class="pagination-wrapper">
            {{ $products->links() }}
        </div>
    @else
        <div class="no-data">
            <i class="fas fa-box-open"></i>
            <h3>No products in this category</h3>
            <p>Products in this category will be displayed here once they are added.</p>
        </div>
    @endif
</div>
@endsection

