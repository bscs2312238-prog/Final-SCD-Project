@extends('layouts.app')

@section('title', 'Admin Dashboard - Laundry Shop')

@section('content')
<div class="container">
    <div class="page-header">
        <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
        <div class="admin-nav">
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add Product
            </a>
            <a href="{{ route('products.index') }}" class="btn btn-outline">
                <i class="fas fa-box"></i> Manage Products
            </a>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon" style="background: #3498db;">
                <i class="fas fa-box"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $totalProducts }}</h3>
                <p>Total Products</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: #2ecc71;">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $totalOrders }}</h3>
                <p>Total Orders</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: #f39c12;">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $pendingOrders }}</h3>
                <p>Pending Orders</p>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon" style="background: #9b59b6;">
                <i class="fas fa-tags"></i>
            </div>
            <div class="stat-info">
                <h3>{{ $totalCategories }}</h3>
                <p>Categories</p>
            </div>
        </div>
    </div>

    <!-- Recent Orders -->
    <div class="admin-section">
        <div class="section-header">
            <h2><i class="fas fa-list"></i> Recent Orders</h2>
            <a href="{{ route('admin.orders.index') }}" class="btn btn-outline btn-sm">View All</a>
        </div>

        @if($recentOrders->count() > 0)
            <div class="table-responsive">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Customer</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                            <tr>
                                <td>#{{ $order->id }}</td>
                                <td>{{ $order->customer_name }}</td>
                                <td>${{ number_format($order->total, 2) }}</td>
                                <td>
                                    <span class="status-badge status-{{ $order->status }}">
                                        {{ ucfirst($order->status) }}
                                    </span>
                                </td>
                                <td>{{ $order->created_at->format('M d, Y') }}</td>
                                <td>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline">
                                        <i class="fas fa-eye"></i> View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="no-data">
                <i class="fas fa-inbox"></i>
                <p>No orders yet</p>
            </div>
        @endif
    </div>

    <!-- Quick Actions -->
    <div class="admin-section">
        <h2><i class="fas fa-bolt"></i> Quick Actions</h2>
        <div class="quick-actions">
            <a href="{{ route('products.create') }}" class="action-card">
                <i class="fas fa-plus-circle"></i>
                <span>Add New Product</span>
            </a>
            <a href="{{ route('admin.orders.index') }}" class="action-card">
                <i class="fas fa-shopping-bag"></i>
                <span>Manage Orders</span>
            </a>
            <a href="{{ route('products.index') }}" class="action-card">
                <i class="fas fa-edit"></i>
                <span>Edit Products</span>
            </a>
        </div>
    </div>
</div>
@endsection



