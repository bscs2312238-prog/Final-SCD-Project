@extends('layouts.app')

@section('title', 'Categories - Laundry Shop')

@section('content')
<div class="container">
    <div class="page-header">
        <h1>Service Categories</h1>
    </div>
    
    @if($categories->count() > 0)
        <div class="categories-grid">
            @foreach($categories as $category)
                <div class="category-card">
                    <div class="category-icon">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <h3>{{ $category->name }}</h3>
                    @if($category->description)
                        <p>{{ $category->description }}</p>
                    @endif
                    <span class="product-count">{{ $category->products->count() }} Services</span>
                    <a href="{{ route('categories.show', $category) }}" class="btn btn-primary">
                        View Services <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="no-data">
            <i class="fas fa-folder-open"></i>
            <h3>No categories found</h3>
            <p>Categories will be displayed here once they are added to the system.</p>
        </div>
    @endif
</div>
@endsection

