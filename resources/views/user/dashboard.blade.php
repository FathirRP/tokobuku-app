@extends('layouts.user')

@section('title', 'Dashboard')

@section('content')
<h1 class="page-title">
    <i class="fas fa-home me-2"></i>Dashboard
</h1>

<!-- Statistics Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="fas fa-box stat-icon"></i>
                <h6 class="text-muted mb-2">Total Orders</h6>
                <h2 class="mb-0 fw-bold">{{ $totalOrders }}</h2>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="fas fa-clock stat-icon"></i>
                <h6 class="text-muted mb-2">Pending Orders</h6>
                <h2 class="mb-0 fw-bold text-warning">{{ $pendingOrders }}</h2>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="fas fa-check-circle stat-icon"></i>
                <h6 class="text-muted mb-2">Completed Orders</h6>
                <h2 class="mb-0 fw-bold text-success">{{ $completedOrders }}</h2>
            </div>
        </div>
    </div>
    
    <div class="col-md-3">
        <div class="card stat-card">
            <div class="card-body">
                <i class="fas fa-wallet stat-icon"></i>
                <h6 class="text-muted mb-2">Total Spent</h6>
                <h2 class="mb-0 fw-bold">Rp {{ number_format($totalSpent, 0, ',', '.') }}</h2>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <a href="{{ route('books.index') }}" class="text-decoration-none">
            <div class="card text-center h-100 hover-shadow">
                <div class="card-body py-4">
                    <div class="mb-3">
                        <i class="fas fa-book fa-3x" style="color: var(--amber-600);"></i>
                    </div>
                    <h5 class="mb-2">Browse Books</h5>
                    <p class="text-muted small mb-0">Explore our collection</p>
                </div>
            </div>
        </a>
    </div>
    
    <div class="col-md-3">
        <a href="{{ route('cart.index') }}" class="text-decoration-none">
            <div class="card text-center h-100 hover-shadow">
                <div class="card-body py-4">
                    <div class="mb-3">
                        <i class="fas fa-shopping-cart fa-3x" style="color: var(--amber-600);"></i>
                    </div>
                    <h5 class="mb-2">My Cart</h5>
                    <p class="text-muted small mb-0">View items in cart</p>
                </div>
            </div>
        </a>
    </div>
    
    <div class="col-md-3">
        <a href="{{ route('orders.index') }}" class="text-decoration-none">
            <div class="card text-center h-100 hover-shadow">
                <div class="card-body py-4">
                    <div class="mb-3">
                        <i class="fas fa-box fa-3x" style="color: var(--amber-600);"></i>
                    </div>
                    <h5 class="mb-2">My Orders</h5>
                    <p class="text-muted small mb-0">Track your orders</p>
                </div>
            </div>
        </a>
    </div>
    
    <div class="col-md-3">
        <a href="{{ route('contact') }}" class="text-decoration-none">
            <div class="card text-center h-100 hover-shadow">
                <div class="card-body py-4">
                    <div class="mb-3">
                        <i class="fas fa-envelope fa-3x" style="color: var(--amber-600);"></i>
                    </div>
                    <h5 class="mb-2">Send Message</h5>
                    <p class="text-muted small mb-0">Contact admin</p>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Recent Orders -->
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">
            <i class="fas fa-history me-2"></i>Recent Orders
        </h5>
        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-amber">View All</a>
    </div>
    <div class="card-body p-0">
        @if($recentOrders->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Order ID</th>
                            <th>Date</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentOrders as $order)
                        <tr>
                            <td>
                                <strong>#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</strong>
                            </td>
                            <td>{{ $order->created_at->format('d M Y') }}</td>
                            <td>{{ $order->orderItems->count() }} item(s)</td>
                            <td>
                                <strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong>
                            </td>
                            <td>
                                @php
                                    $statusColors = [
                                        'pending' => 'warning',
                                        'processing' => 'info',
                                        'shipped' => 'primary',
                                        'completed' => 'success',
                                        'cancelled' => 'danger'
                                    ];
                                    $color = $statusColors[$order->status] ?? 'secondary';
                                @endphp
                                <span class="badge badge-status bg-{{ $color }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                            <td>
                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="fas fa-eye"></i> View
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-box-open fa-4x text-muted mb-3"></i>
                <h5 class="text-muted">No orders yet</h5>
                <p class="text-muted">Start shopping to see your orders here</p>
                <a href="{{ route('home') }}" class="btn btn-amber mt-2">
                    <i class="fas fa-book me-2"></i>Browse Books
                </a>
            </div>
        @endif
    </div>
</div>

@push('styles')
<style>
    .hover-shadow {
        transition: all 0.3s;
    }
    
    .hover-shadow:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.12) !important;
    }
</style>
@endpush
@endsection
