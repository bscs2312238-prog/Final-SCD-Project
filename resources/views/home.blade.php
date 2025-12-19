@extends('layouts.app')

@section('title', 'Home - Laundry Shop')

@section('content')
<!-- Hero Section -->
<section class="hero">
    <div class="hero-overlay"></div>
    <div class="container">
        <div class="hero-content">
            <div class="hero-text">
                <h1>Welcome to Laundry Shop</h1>
                <p>Professional laundry services for all your needs</p>
                <div class="hero-buttons">
                    <a href="{{ route('products.index') }}" class="btn btn-primary">View Our Services</a>
                    <a href="{{ route('categories.index') }}" class="btn btn-outline">Browse Categories</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="categories-section">
    <div class="container">
        <h2 class="section-title">Our Service Categories</h2>
        <div class="categories-grid">
            @forelse($categories as $category)
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <h3>{{ $category->name }}</h3>
                    <p>{{ $category->description ?? 'Quality service for all your laundry needs' }}</p>
                    <span class="product-count">{{ $category->products_count }} Services</span>
                    <a href="{{ route('categories.show', $category) }}" class="btn btn-outline">View Services</a>
                </div>
            @empty
                <p class="no-data">No categories available at the moment.</p>
            @endforelse
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="featured-products">
    <div class="container">
        <h2 class="section-title">Featured Services</h2>
        <div class="products-grid">
            @forelse($featuredProducts as $product)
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
                        <span class="product-category">{{ $product->category->name }}</span>
                        <h3>{{ $product->name }}</h3>
                        <p>{{ Str::limit($product->description ?? 'Quality laundry service', 80) }}</p>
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
            @empty
                <p class="no-data">No featured products available at the moment.</p>
            @endforelse
        </div>
        <div class="text-center" style="margin-top: 2rem;">
            <a href="{{ route('products.index') }}" class="btn btn-primary">View All Products</a>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="why-choose-us">
    <div class="container">
        <h2 class="section-title">Why Choose Us?</h2>
        <div class="features-grid">
            <div class="feature-item">
                <i class="fas fa-clock"></i>
                <h3>Fast Service</h3>
                <p>Quick turnaround time for all your laundry needs</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-award"></i>
                <h3>Quality Guaranteed</h3>
                <p>We ensure the highest quality standards in every service</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-dollar-sign"></i>
                <h3>Affordable Prices</h3>
                <p>Competitive pricing for all our services</p>
            </div>
            <div class="feature-item">
                <i class="fas fa-heart"></i>
                <h3>Care & Attention</h3>
                <p>We treat your clothes with the utmost care</p>
            </div>
        </div>
    </div>
</section>
@endsection

