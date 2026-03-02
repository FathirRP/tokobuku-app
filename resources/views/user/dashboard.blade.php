@extends('layouts.user')

@section('title', 'Dashboard')

@section('content')
<!-- Welcome Banner -->
<div class="welcome-banner mb-4">
    <div class="welcome-content">
        <div class="welcome-text">
            <h2 class="welcome-title">Halo, {{ auth()->user()->name }}! 👋</h2>
            <p class="welcome-subtitle">Selamat datang di Litersmedia. Temukan buku favorit Anda!</p>
        </div>
        <div class="welcome-illustration">
            <svg width="120" height="120" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                <circle cx="100" cy="100" r="80" fill="rgba(255,255,255,0.1)"/>
                <path d="M60 50 L60 150 L100 130 L140 150 L140 50 Z" fill="rgba(255,255,255,0.9)"/>
                <rect x="70" y="70" width="40" height="4" rx="2" fill="#d97706"/>
                <rect x="70" y="82" width="55" height="4" rx="2" fill="#fbbf24"/>
                <rect x="70" y="94" width="30" height="4" rx="2" fill="#d97706"/>
                <circle cx="100" cy="125" r="15" fill="#fbbf24"/>
                <path d="M95 125 L100 130 L108 118" stroke="white" stroke-width="3" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <div class="stat-card h-100">
            <div class="card-body p-3">
                <div class="stat-icon-wrapper stat-primary">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-label">Total Pesanan</span>
                    <h3 class="stat-value">{{ $totalOrders }}</h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-lg-3">
        <div class="stat-card h-100">
            <div class="card-body p-3">
                <div class="stat-icon-wrapper stat-warning">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-label">Pending</span>
                    <h3 class="stat-value text-warning">{{ $pendingOrders }}</h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-lg-3">
        <div class="stat-card h-100">
            <div class="card-body p-3">
                <div class="stat-icon-wrapper stat-success">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-label">Selesai</span>
                    <h3 class="stat-value text-success">{{ $completedOrders }}</h3>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-6 col-lg-3">
        <div class="stat-card h-100">
            <div class="card-body p-3">
                <div class="stat-icon-wrapper stat-amber">
                    <i class="fas fa-wallet"></i>
                </div>
                <div class="stat-info">
                    <span class="stat-label">Total Belanja</span>
                    <h3 class="stat-value stat-money">Rp {{ number_format($totalSpent, 0, ',', '.') }}</h3>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<h5 class="section-title mb-3">
    <i class="fas fa-bolt me-2"></i>Aksi Cepat
</h5>
<div class="quick-actions mb-4">
    <a href="{{ route('books.index') }}" class="quick-action-item">
        <div class="quick-action-icon">
            <i class="fas fa-search"></i>
        </div>
        <span class="quick-action-text">Cari Buku</span>
    </a>
    
    <a href="{{ route('cart.index') }}" class="quick-action-item">
        <div class="quick-action-icon">
            <i class="fas fa-shopping-bag"></i>
        </div>
        <span class="quick-action-text">Keranjang</span>
    </a>
    
    <a href="{{ route('orders.index') }}" class="quick-action-item">
        <div class="quick-action-icon">
            <i class="fas fa-truck"></i>
        </div>
        <span class="quick-action-text">Lacak Pesanan</span>
    </a>
    
    <a href="{{ route('profile.edit') }}" class="quick-action-item">
        <div class="quick-action-icon">
            <i class="fas fa-user-cog"></i>
        </div>
        <span class="quick-action-text">Profil</span>
    </a>
</div>

<!-- Recent Orders -->
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="mb-0 d-flex align-items-center">
            <i class="fas fa-history me-2" style="color: var(--amber-600);"></i>Pesanan Terbaru
        </h5>
        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-amber">
            Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
        </a>
    </div>
    <div class="card-body p-0">
        @if($recentOrders->count() > 0)
            <div class="order-list">
                @foreach($recentOrders as $order)
                    <a href="{{ route('orders.show', $order) }}" class="order-item">
                        <div class="order-item-left">
                            <div class="order-icon">
                                @php
                                    $statusIcons = [
                                        'pending' => 'fa-hourglass-half',
                                        'processing' => 'fa-cog fa-spin',
                                        'shipped' => 'fa-truck',
                                        'completed' => 'fa-check-circle',
                                        'cancelled' => 'fa-times-circle'
                                    ];
                                    $statusColors = [
                                        'pending' => '#f59e0b',
                                        'processing' => '#3b82f6',
                                        'shipped' => '#8b5cf6',
                                        'completed' => '#10b981',
                                        'cancelled' => '#ef4444'
                                    ];
                                @endphp
                                <i class="fas {{ $statusIcons[$order->status] ?? 'fa-box' }}" style="color: {{ $statusColors[$order->status] ?? '#9ca3af' }}"></i>
                            </div>
                            <div class="order-info">
                                <div class="order-id">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</div>
                                <div class="order-date">{{ $order->created_at->format('d M Y, H:i') }}</div>
                            </div>
                        </div>
                        <div class="order-item-right">
                            <div class="order-amount">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</div>
                            <div class="order-status">
                                <span class="status-badge status-{{ $order->status }}">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right order-chevron"></i>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">
                    <i class="fas fa-box-open"></i>
                </div>
                <h5>Belum Ada Pesanan</h5>
                <p>Mulai belanja untuk melihat pesanan Anda di sini</p>
                <a href="{{ route('books.index') }}" class="btn btn-amber">
                    <i class="fas fa-book me-2"></i>Jelajahi Buku
                </a>
            </div>
        @endif
    </div>
</div>

@push('styles')
<style>
    /* Welcome Banner */
    .welcome-banner {
        background: linear-gradient(135deg, var(--amber-600) 0%, var(--amber-700) 50%, var(--amber-800) 100%);
        border-radius: 20px;
        padding: 1.5rem;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .welcome-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }

    .welcome-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        z-index: 1;
    }

    .welcome-title {
        font-size: 1.35rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
    }

    .welcome-subtitle {
        font-size: 0.9rem;
        opacity: 0.9;
        margin: 0;
    }

    .welcome-illustration {
        display: none;
    }

    @media (min-width: 576px) {
        .welcome-illustration {
            display: block;
        }
    }

    /* Section Title */
    .section-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--amber-800);
        display: flex;
        align-items: center;
    }

    /* Stat Cards */
    .stat-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    .stat-icon-wrapper {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        margin-bottom: 0.75rem;
    }

    .stat-icon-wrapper.stat-primary {
        background: linear-gradient(135deg, #e0e7ff, #c7d2fe);
        color: #4f46e5;
    }

    .stat-icon-wrapper.stat-warning {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #d97706;
    }

    .stat-icon-wrapper.stat-success {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #059669;
    }

    .stat-icon-wrapper.stat-amber {
        background: linear-gradient(135deg, var(--amber-100), var(--amber-200));
        color: var(--amber-700);
    }

    .stat-label {
        font-size: 0.75rem;
        color: #6b7280;
        font-weight: 500;
    }

    .stat-value {
        font-size: 1.5rem;
        font-weight: 800;
        color: #1f2937;
        margin: 0;
        line-height: 1.2;
    }

    .stat-value.stat-money {
        font-size: 1.1rem;
    }

    @media (min-width: 768px) {
        .stat-value {
            font-size: 1.75rem;
        }
        .stat-value.stat-money {
            font-size: 1.25rem;
        }
    }

    /* Quick Actions */
    .quick-actions {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.75rem;
    }

    .quick-action-item {
        background: white;
        border-radius: 16px;
        padding: 1rem 0.5rem;
        text-align: center;
        text-decoration: none;
        color: #374151;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
    }

    .quick-action-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(217, 119, 6, 0.15);
        color: var(--amber-700);
    }

    .quick-action-icon {
        width: 45px;
        height: 45px;
        border-radius: 12px;
        background: linear-gradient(135deg, var(--amber-100), var(--amber-200));
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--amber-700);
        font-size: 1.1rem;
    }

    .quick-action-text {
        font-size: 0.7rem;
        font-weight: 600;
    }

    @media (min-width: 576px) {
        .quick-action-text {
            font-size: 0.8rem;
        }
    }

    /* Order List */
    .order-list {
        padding: 0;
    }

    .order-item {
        display: flex;
        align-items: center;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f3f4f6;
        text-decoration: none;
        color: inherit;
        transition: all 0.2s ease;
    }

    .order-item:last-child {
        border-bottom: none;
    }

    .order-item:hover {
        background: #fefce8;
    }

    .order-item-left {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        flex: 1;
    }

    .order-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: #f9fafb;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .order-info {
        flex: 1;
    }

    .order-id {
        font-weight: 700;
        font-size: 0.9rem;
        color: #1f2937;
    }

    .order-date {
        font-size: 0.75rem;
        color: #9ca3af;
    }

    .order-item-right {
        text-align: right;
        margin-right: 0.5rem;
    }

    .order-amount {
        font-weight: 700;
        font-size: 0.9rem;
        color: var(--amber-700);
    }

    .status-badge {
        display: inline-block;
        padding: 0.25rem 0.5rem;
        border-radius: 50px;
        font-size: 0.65rem;
        font-weight: 600;
    }

    .status-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .status-processing {
        background: #dbeafe;
        color: #1e40af;
    }

    .status-shipped {
        background: #ede9fe;
        color: #5b21b6;
    }

    .status-completed {
        background: #d1fae5;
        color: #065f46;
    }

    .status-cancelled {
        background: #fee2e2;
        color: #991b1b;
    }

    .order-chevron {
        color: #d1d5db;
        font-size: 0.8rem;
    }

    /* Empty State */
    .empty-state {
        text-align: center;
        padding: 3rem 1.5rem;
    }

    .empty-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--amber-100), var(--amber-200));
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 2rem;
        color: var(--amber-600);
    }

    .empty-state h5 {
        font-weight: 700;
        color: #374151;
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        color: #9ca3af;
        font-size: 0.9rem;
        margin-bottom: 1.5rem;
    }
</style>
@endpush
@endsection
