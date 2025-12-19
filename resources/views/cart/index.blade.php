@extends('layouts.app')

@section('title', 'Shopping Cart - Laundry Shop')

@section('content')
<div class="container">
    <div class="page-header">
        <h1>Shopping Cart</h1>
        @if(count($cartItems) > 0)
            <form action="{{ route('cart.clear') }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to clear your entire cart?');">
                @csrf
                <button type="submit" class="btn btn-danger">
                    <i class="fas fa-trash"></i> Clear Cart
                </button>
            </form>
        @endif
    </div>
    
    @if(count($cartItems) > 0)
        <div class="cart-container">
            <div class="cart-items">
                @foreach($cartItems as $item)
                    <div class="cart-item">
                        <div class="cart-item-image">
                            @php
                                $imagePath = public_path('images/' . $item['product']->image);
                                $hasValidImage = $item['product']->image && file_exists($imagePath) && filesize($imagePath) > 1000;
                            @endphp
                            @if($hasValidImage)
                                <img src="{{ asset('images/' . $item['product']->image) }}" alt="{{ $item['product']->name }}" onerror="this.onerror=null; this.parentElement.innerHTML='<div class=\'product-image-placeholder\' style=\'width:150px;height:150px;\'><i class=\'fas fa-tshirt\'></i></div>';">
                            @else
                                <div class="product-image-placeholder" style="width:150px;height:150px;">
                                    <i class="fas fa-tshirt"></i>
                                </div>
                            @endif
                        </div>
                        
                        <div class="cart-item-details">
                            <h3>{{ $item['product']->name }}</h3>
                            <p class="cart-item-category">{{ $item['product']->category->name }}</p>
                            @if($item['product']->description)
                                <p class="cart-item-description">{{ Str::limit($item['product']->description, 100) }}</p>
                            @endif
                            <p class="cart-item-price">${{ number_format($item['product']->price, 2) }} each</p>
                        </div>
                        
                        <div class="cart-item-quantity">
                            <form action="{{ route('cart.update', $item['product']) }}" method="POST" class="quantity-form">
                                @csrf
                                @method('PUT')
                                <label for="quantity_{{ $item['product']->id }}">Quantity:</label>
                                <div class="quantity-controls">
                                    <input type="number" 
                                           id="quantity_{{ $item['product']->id }}" 
                                           name="quantity" 
                                           value="{{ $item['quantity'] }}" 
                                           min="1" 
                                           class="quantity-input"
                                           onchange="this.form.submit()">
                                </div>
                            </form>
                        </div>
                        
                        <div class="cart-item-subtotal">
                            <strong>${{ number_format($item['subtotal'], 2) }}</strong>
                        </div>
                        
                        <div class="cart-item-actions">
                            <form action="{{ route('cart.remove', $item['product']) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" title="Remove from cart">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="cart-summary">
                <div class="summary-card">
                    <h3>Order Summary</h3>
                    <div class="summary-row">
                        <span>Subtotal:</span>
                        <span>${{ number_format($total, 2) }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Tax:</span>
                        <span>${{ number_format($total * 0.1, 2) }}</span>
                    </div>
                    <div class="summary-row total">
                        <span><strong>Total:</strong></span>
                        <span><strong>${{ number_format($total * 1.1, 2) }}</strong></span>
                    </div>
                    
                    <div class="cart-actions">
                        <a href="{{ route('products.index') }}" class="btn btn-outline">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                        <button type="button" class="btn btn-primary" onclick="document.getElementById('checkoutModal').classList.add('show')">
                            <i class="fas fa-shopping-bag"></i> Proceed to Checkout
                        </button>
                    </div>
                </div>
            </div>

            <!-- Checkout Modal -->
            <div class="modal" id="checkoutModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h2>Checkout</h2>
                            <button type="button" class="btn-close" onclick="document.getElementById('checkoutModal').classList.remove('show')">&times;</button>
                        </div>
                        <form action="{{ route('cart.checkout') }}" method="POST">
                            @csrf
                            <div class="modal-body">
                                <div class="form-group">
                                    <label for="customer_name">Full Name <span class="required">*</span></label>
                                    <input type="text" id="customer_name" name="customer_name" required>
                                </div>
                                <div class="form-group">
                                    <label for="customer_email">Email <span class="required">*</span></label>
                                    <input type="email" id="customer_email" name="customer_email" required>
                                </div>
                                <div class="form-group">
                                    <label for="customer_phone">Phone</label>
                                    <input type="text" id="customer_phone" name="customer_phone">
                                </div>
                                <div class="form-group">
                                    <label for="customer_address">Address</label>
                                    <textarea id="customer_address" name="customer_address" rows="3"></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="notes">Order Notes</label>
                                    <textarea id="notes" name="notes" rows="2" placeholder="Any special instructions..."></textarea>
                                </div>
                                <div class="checkout-summary">
                                    <p><strong>Total: ${{ number_format($total * 1.1, 2) }}</strong></p>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-outline" onclick="document.getElementById('checkoutModal').classList.remove('show')">Cancel</button>
                                <button type="submit" class="btn btn-primary">Place Order</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
                </div>
            </div>
        </div>
    @else
        <div class="cart-empty">
            <i class="fas fa-shopping-cart"></i>
            <h2>Your cart is empty</h2>
            <p>Add some products to your cart to get started!</p>
            <a href="{{ route('products.index') }}" class="btn btn-primary">
                <i class="fas fa-shopping-bag"></i> Browse Products
            </a>
        </div>
    @endif
</div>
@endsection

