@extends('layouts.app')

@section('title', $product->name . ' - Laundry Shop')

@section('content')
<div class="container">
    <div class="page-header">
        <a href="{{ route('products.index') }}" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i> Back to Products
        </a>
        <div class="header-actions">
            <a href="{{ route('products.edit', $product) }}" class="btn btn-primary">
                <i class="fas fa-edit"></i> Edit Product
            </a>
        </div>
    </div>
    
    <div class="product-detail">
        <div class="product-detail-image">
            @php
                $imagePath = public_path('images/' . $product->image);
                $hasValidImage = $product->image && file_exists($imagePath) && filesize($imagePath) > 1000;
            @endphp
            @if($hasValidImage)
                <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}" onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'product-image-placeholder large\'><i class=\'fas fa-tshirt\'></i><span>{{ $product->name }}</span></div>';">
            @else
                <div class="product-image-placeholder large">
                    <i class="fas fa-tshirt"></i>
                    <span>{{ $product->name }}</span>
                </div>
            @endif
        </div>
        
        <div class="product-detail-info">
            <span class="product-category">{{ $product->category->name }}</span>
            <h1>{{ $product->name }}</h1>
            
            @if($product->description)
                <div class="product-description">
                    <p>{{ $product->description }}</p>
                </div>
            @endif
            
            <div class="product-details-grid">
                <div class="detail-item">
                    <i class="fas fa-dollar-sign"></i>
                    <div>
                        <span class="label">Price</span>
                        <span class="value">${{ number_format($product->price, 2) }}</span>
                    </div>
                </div>
                
                <div class="detail-item">
                    <i class="fas fa-box"></i>
                    <div>
                        <span class="label">Stock</span>
                        <span class="value">{{ $product->stock }}</span>
                    </div>
                </div>
                
                <div class="detail-item">
                    <i class="fas fa-info-circle"></i>
                    <div>
                        <span class="label">Status</span>
                        <span class="value {{ $product->is_active ? 'active' : 'inactive' }}">
                            {{ $product->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
            </div>
            
            <div class="product-actions">
                @if($product->is_active)
                    <form action="{{ route('cart.add', $product) }}" method="POST" class="d-inline add-to-cart-form">
                        @csrf
                        <div class="add-to-cart-controls">
                            <label for="quantity">Quantity:</label>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="quantity-input-small">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-cart-plus"></i> Add to Cart
                            </button>
                        </div>
                    </form>
                @endif
                <div class="admin-actions" style="margin-top: 1rem;">
                    <a href="{{ route('products.edit', $product) }}" class="btn btn-outline">
                        <i class="fas fa-edit"></i> Edit Product
                    </a>
                    <form action="{{ route('products.destroy', $product) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this product?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash"></i> Delete Product
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

