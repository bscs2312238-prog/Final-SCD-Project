@extends('layouts.app')

@section('title', 'Products - Laundry Shop')

@section('content')
<div class="container">
    <!-- Page Header -->
    <div class="page-header">
        <h1>Our Products & Services</h1>
        @auth
            @if(auth()->user()->is_admin)
                <a href="{{ route('products.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Add New Product
                </a>
            @endif
        @endauth
    </div>
    
    <!-- Products Grid -->
    @if($products->count() > 0)
        <div class="products-grid">
            @foreach($products as $product)
                <div class="product-card">
                    <div class="product-image">
                        @php
                            $imagePath = public_path('images/' . $product->image);
                            $hasValidImage = $product->image && file_exists($imagePath) && filesize($imagePath) > 1000; // At least 1KB
                        @endphp
                        @if($hasValidImage)
                            <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}" onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'product-image-placeholder\'><i class=\'fas fa-tshirt\'></i></div>';">
                        @else
                            <div class="product-image-placeholder">
                                <i class="fas fa-tshirt"></i>
                                <span>{{ $product->name }}</span>
                            </div>
                        @endif
                        @if(!$product->is_active)
                            <span class="badge badge-inactive">Inactive</span>
                        @endif
                    </div>
                    <div class="product-info">
                        <span class="product-category">{{ $product->category->name }}</span>
                        <h3>{{ $product->name }}</h3>
                        <p>{{ Str::limit($product->description ?? 'Quality laundry service', 100) }}</p>
                        <div class="product-footer">
                            <span class="product-price">${{ number_format($product->price, 2) }}</span>
                            <span class="product-stock">Stock: {{ $product->stock }}</span>
                        </div>
                        <div class="product-actions">
                            @if($product->is_active)
                                <form action="{{ route('cart.add', $product) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-primary">
                                        <i class="fas fa-cart-plus"></i> Add to Cart
                                    </button>
                                </form>
                            @endif
                            <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline">
                                <i class="fas fa-eye"></i> View
                            </a>
                            @auth
                                @if(auth()->user()->is_admin)
                                    <a href="{{ route('products.edit', $product) }}" class="btn btn-sm btn-outline">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">
                                            <i class="fas fa-trash"></i> Delete
                                        </button>
                                    </form>
                                @endif
                            @endauth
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
            <h3>No products found</h3>
            <p>No products are available at the moment.</p>
            @auth
                @if(auth()->user()->is_admin)
                    <a href="{{ route('products.create') }}" class="btn btn-primary">Add Product</a>
                @endif
            @endauth
        </div>
    @endif
</div>
@endsection

