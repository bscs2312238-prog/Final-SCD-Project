@extends('layouts.app')

@section('title', 'Edit Product - Laundry Shop')

@section('content')
<div class="container">
    <div class="page-header">
        <h1>Edit Product</h1>
        <a href="{{ route('products.index') }}" class="btn btn-outline">
            <i class="fas fa-arrow-left"></i> Back to Products
        </a>
    </div>
    
    <div class="form-container">
        <form action="{{ route('products.update', $product) }}" method="POST" class="product-form" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="name">Product Name <span class="required">*</span></label>
                <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" required>
                @error('name')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="category_id">Category <span class="required">*</span></label>
                <select id="category_id" name="category_id" required>
                    <option value="">Select a category</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" rows="5">{{ old('description', $product->description) }}</textarea>
                @error('description')
                    <span class="error-message">{{ $message }}</span>
                @enderror
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="price">Price <span class="required">*</span></label>
                    <input type="number" id="price" name="price" step="0.01" min="0" value="{{ old('price', $product->price) }}" required>
                    @error('price')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="stock">Stock <span class="required">*</span></label>
                    <input type="number" id="stock" name="stock" min="0" value="{{ old('stock', $product->stock) }}" required>
                    @error('stock')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                </div>
            </div>
            
            <div class="form-group">
                <label for="image">Product Image</label>
                @if($product->image)
                    <div class="current-image">
                        <p><strong>Current Image:</strong></p>
                        <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}" class="current-image-preview">
                        <p class="current-image-name">{{ $product->image }}</p>
                    </div>
                    <p class="form-help">Leave blank to keep current image, or upload a new one to replace it.</p>
                @endif
                <input type="file" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                <small class="form-help">Accepted formats: JPG, PNG, GIF, WEBP. Max size: 2MB</small>
                @error('image')
                    <span class="error-message">{{ $message }}</span>
                @enderror
                <div id="imagePreview" class="image-preview" style="display: none;">
                    <p><strong>New Image Preview:</strong></p>
                    <img id="previewImg" src="" alt="Preview">
                    <button type="button" onclick="removePreview()" class="btn-remove-preview">
                        <i class="fas fa-times"></i> Remove
                    </button>
                </div>
            </div>
            
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }}>
                    <span>Active (Product will be visible to customers)</span>
                </label>
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Product
                </button>
                <a href="{{ route('products.index') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Image preview functionality
    function previewImage(input) {
        const preview = document.getElementById('imagePreview');
        const previewImg = document.getElementById('previewImg');
        
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            
            reader.onload = function(e) {
                previewImg.src = e.target.result;
                preview.style.display = 'block';
            }
            
            reader.readAsDataURL(input.files[0]);
        } else {
            preview.style.display = 'none';
        }
    }
    
    function removePreview() {
        const input = document.getElementById('image');
        const preview = document.getElementById('imagePreview');
        input.value = '';
        preview.style.display = 'none';
    }
</script>
@endpush
@endsection

