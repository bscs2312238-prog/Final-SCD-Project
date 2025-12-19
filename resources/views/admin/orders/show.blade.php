@extends('layouts.app')

@section('title', 'Order Details - Admin')

@section('content')
<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-receipt"></i> Order #{{ $order->id }}</h1>
        <div>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline">
                <i class="fas fa-arrow-left"></i> Back to Orders
            </a>
        </div>
    </div>

    <div class="order-details-grid">
        <!-- Order Information -->
        <div class="order-section">
            <h2><i class="fas fa-info-circle"></i> Order Information</h2>
            <div class="info-card">
                <div class="info-row">
                    <strong>Order ID:</strong>
                    <span>#{{ $order->id }}</span>
                </div>
                <div class="info-row">
                    <strong>Status:</strong>
                    <span class="status-badge status-{{ $order->status }}">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>
                <div class="info-row">
                    <strong>Date:</strong>
                    <span>{{ $order->created_at->format('F d, Y H:i A') }}</span>
                </div>
                <div class="info-row">
                    <strong>Subtotal:</strong>
                    <span>${{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="info-row">
                    <strong>Tax:</strong>
                    <span>${{ number_format($order->tax, 2) }}</span>
                </div>
                <div class="info-row">
                    <strong>Total:</strong>
                    <span class="total-amount">${{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>

        <!-- Customer Information -->
        <div class="order-section">
            <h2><i class="fas fa-user"></i> Customer Information</h2>
            <div class="info-card">
                <div class="info-row">
                    <strong>Name:</strong>
                    <span>{{ $order->customer_name }}</span>
                </div>
                <div class="info-row">
                    <strong>Email:</strong>
                    <span>{{ $order->customer_email }}</span>
                </div>
                @if($order->customer_phone)
                    <div class="info-row">
                        <strong>Phone:</strong>
                        <span>{{ $order->customer_phone }}</span>
                    </div>
                @endif
                @if($order->customer_address)
                    <div class="info-row">
                        <strong>Address:</strong>
                        <span>{{ $order->customer_address }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Order Items -->
    <div class="order-section">
        <h2><i class="fas fa-shopping-cart"></i> Order Items</h2>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Quantity</th>
                        <th>Price</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $items = is_array($order->order_items) ? $order->order_items : json_decode($order->order_items, true);
                    @endphp
                    @if($items)
                        @foreach($items as $item)
                            <tr>
                                <td>{{ $item['name'] ?? 'N/A' }}</td>
                                <td>{{ $item['quantity'] ?? 1 }}</td>
                                <td>${{ number_format($item['price'] ?? 0, 2) }}</td>
                                <td>${{ number_format(($item['price'] ?? 0) * ($item['quantity'] ?? 1), 2) }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="text-center">No items found</td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </div>
    </div>

    <!-- Update Order Status -->
    <div class="order-section">
        <h2><i class="fas fa-edit"></i> Update Order Status</h2>
        <form action="{{ route('admin.orders.update', $order) }}" method="POST" class="order-update-form">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="status">Status <span class="required">*</span></label>
                <select id="status" name="status" required>
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Processing</option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completed</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                </select>
            </div>

            <div class="form-group">
                <label for="notes">Notes</label>
                <textarea id="notes" name="notes" rows="3">{{ old('notes', $order->notes) }}</textarea>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Update Order
                </button>
            </div>
        </form>
    </div>
</div>
@endsection



