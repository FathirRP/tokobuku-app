@extends('layouts.user')

@section('title', 'Pesanan Saya')

@section('content')
<div class="orders-page-header">
    <h1>Pesanan Saya</h1>
    <p>Lacak status pesanan Anda</p>
</div>

<style>
    .orders-page-header {
        margin-bottom: 1.5rem;
    }
    .orders-page-header h1 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 0.25rem 0;
    }
    .orders-page-header p {
        font-size: 0.9rem;
        color: #6b7280;
        margin: 0;
    }
</style>

@if($orders->count() > 0)
    <!-- Orders List with Progress Bar -->
    <div class="orders-container">
        @foreach($orders as $order)
            @php
                $statusSteps = ['pending', 'processing', 'shipped', 'completed'];
                $currentStepIndex = array_search($order->status, $statusSteps);
                if ($currentStepIndex === false) $currentStepIndex = -1;
                
                $statusIcons = [
                    'pending' => 'fa-hourglass-half',
                    'processing' => 'fa-cog',
                    'shipped' => 'fa-shipping-fast',
                    'completed' => 'fa-check-double'
                ];
                
                $statusLabels = [
                    'pending' => 'Menunggu',
                    'processing' => 'Diproses',
                    'shipped' => 'Dikirim',
                    'completed' => 'Selesai'
                ];
            @endphp
            
            <div class="order-card mb-4">
                <!-- Order Header -->
                <div class="order-header">
                    <div class="header-pattern"></div>
                    <div class="header-content">
                        <div class="order-info">
                            <div class="order-id-wrapper">
                                <i class="fas fa-receipt"></i>
                                <span class="order-id">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="order-meta">
                                <span class="order-date">
                                    <i class="fas fa-calendar me-1"></i>{{ $order->created_at->format('d M Y') }}
                                </span>
                                <span class="order-time">
                                    <i class="fas fa-clock me-1"></i>{{ $order->created_at->format('H:i') }} WIB
                                </span>
                            </div>
                        </div>
                        <div class="order-amount">
                            <span class="amount-label">Total Pembayaran</span>
                            <span class="amount-value">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                
                <!-- Progress Bar -->
                @if($order->status !== 'cancelled')
                    <div class="progress-section">
                        <div class="progress-track">
                            <div class="progress-fill" style="width: {{ ($currentStepIndex / 3) * 100 }}%"></div>
                        </div>
                        <div class="progress-steps">
                            @foreach($statusSteps as $index => $step)
                                @php
                                    $isCompleted = $index <= $currentStepIndex;
                                    $isCurrent = $index === $currentStepIndex;
                                @endphp
                                <div class="step {{ $isCompleted ? 'completed' : '' }} {{ $isCurrent ? 'current' : '' }}">
                                    <div class="step-dot">
                                        <i class="fas {{ $statusIcons[$step] }} {{ $isCurrent && $step == 'processing' ? 'fa-spin' : '' }}"></i>
                                    </div>
                                    <span class="step-text">{{ $statusLabels[$step] }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="cancelled-section">
                        <div class="cancelled-icon">
                            <i class="fas fa-times-circle"></i>
                        </div>
                        <div class="cancelled-text">
                            <strong>Pesanan Dibatalkan</strong>
                            <span>Order ini telah dibatalkan</span>
                        </div>
                    </div>
                @endif
                
                <!-- Order Content -->
                <div class="order-content">
                    <div class="order-items">
                        <div class="items-preview">
                            @foreach($order->orderItems->take(4) as $item)
                                <div class="item-thumb">
                                    @if($item->book && $item->book->image)
                                        <img src="{{ Storage::url($item->book->image) }}" alt="{{ $item->book->title }}">
                                    @else
                                        <div class="thumb-placeholder">
                                            <i class="fas fa-book"></i>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                            @if($order->orderItems->count() > 4)
                                <div class="item-thumb more">
                                    <span>+{{ $order->orderItems->count() - 4 }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="items-detail">
                            <span class="items-count">
                                <i class="fas fa-shopping-bag me-1"></i>
                                {{ $order->orderItems->count() }} Produk
                            </span>
                            @if($order->shipping_method)
                                @php $shippingDetails = $order->getShippingMethodDetails(); @endphp
                                <span class="shipping-info">
                                    <i class="fas fa-truck me-1"></i>
                                    {{ $shippingDetails['name'] ?? $order->shipping_method }}
                                </span>
                            @endif
                        </div>
                    </div>
                    
                    <div class="order-actions">
                        <div class="payment-indicator {{ $order->payment_proof ? 'paid' : 'unpaid' }}">
                            @if($order->payment_proof)
                                <i class="fas fa-check-circle"></i>
                                <span>Sudah Bayar</span>
                            @else
                                <i class="fas fa-exclamation-triangle"></i>
                                <span>Belum Bayar</span>
                            @endif
                        </div>
                        <a href="{{ route('orders.show', $order) }}" class="btn-detail">
                            <span>Detail Pesanan</span>
                            <i class="fas fa-chevron-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $orders->links() }}
    </div>
@else
    <!-- Empty State -->
    <div class="empty-orders">
        <div class="empty-illustration">
            <div class="empty-box">
                <i class="fas fa-box-open"></i>
            </div>
            <div class="empty-sparkles">
                <span></span><span></span><span></span>
            </div>
        </div>
        <h3>Belum Ada Pesanan</h3>
        <p>Anda belum memiliki pesanan. Yuk mulai belanja buku favorit Anda!</p>
        <a href="{{ route('home') }}" class="btn-shop">
            <i class="fas fa-book-open me-2"></i>Mulai Belanja
        </a>
    </div>
@endif

<style>
/* ========== ORDER CARD ========== */
.order-card {
    background: #fff;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 4px 25px rgba(180, 83, 9, 0.1);
    border: 1px solid rgba(180, 83, 9, 0.1);
    transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
}

.order-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 20px 40px rgba(180, 83, 9, 0.15);
}

/* ========== ORDER HEADER ========== */
.order-header {
    background: linear-gradient(135deg, #b45309 0%, #92400e 50%, #78350f 100%);
    padding: 24px;
    position: relative;
    overflow: hidden;
}

.header-pattern {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    opacity: 0.5;
}

.header-content {
    position: relative;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 16px;
}

.order-info {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.order-id-wrapper {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #fff;
}

.order-id-wrapper i {
    font-size: 1.5rem;
    opacity: 0.9;
}

.order-id {
    font-size: 1.4rem;
    font-weight: 800;
    letter-spacing: 1px;
}

.order-meta {
    display: flex;
    gap: 16px;
    flex-wrap: wrap;
}

.order-date, .order-time {
    color: rgba(255,255,255,0.85);
    font-size: 0.85rem;
}

.order-amount {
    text-align: right;
    color: #fff;
}

.amount-label {
    display: block;
    font-size: 0.75rem;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    opacity: 0.8;
    margin-bottom: 4px;
}

.amount-value {
    font-size: 1.6rem;
    font-weight: 800;
    text-shadow: 0 2px 10px rgba(0,0,0,0.2);
}

/* ========== PROGRESS SECTION ========== */
.progress-section {
    padding: 32px 24px;
    background: linear-gradient(180deg, #fffbeb 0%, #fff 100%);
    position: relative;
}

.progress-track {
    position: absolute;
    top: 56px;
    left: 60px;
    right: 60px;
    height: 6px;
    background: #fef3c7;
    border-radius: 3px;
    overflow: hidden;
}

.progress-fill {
    height: 100%;
    background: linear-gradient(90deg, #f59e0b, #d97706, #b45309);
    border-radius: 3px;
    transition: width 0.8s ease;
    position: relative;
}

.progress-fill::after {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
    animation: shimmer 2s infinite;
}

@keyframes shimmer {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

.progress-steps {
    display: flex;
    justify-content: space-between;
    position: relative;
}

.step {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 1;
}

.step-dot {
    width: 48px;
    height: 48px;
    border-radius: 50%;
    background: #fff;
    border: 4px solid #fef3c7;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1rem;
    color: #d4a574;
    transition: all 0.4s ease;
    position: relative;
    z-index: 2;
}

.step.completed .step-dot {
    background: linear-gradient(135deg, #f59e0b, #d97706);
    border-color: #f59e0b;
    color: #fff;
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.4);
}

.step.current .step-dot {
    background: linear-gradient(135deg, #fbbf24, #f59e0b);
    border-color: #fbbf24;
    color: #fff;
    box-shadow: 0 0 0 6px rgba(251, 191, 36, 0.3), 0 4px 20px rgba(245, 158, 11, 0.5);
    animation: pulse-amber 2s infinite;
}

@keyframes pulse-amber {
    0%, 100% { box-shadow: 0 0 0 6px rgba(251, 191, 36, 0.3), 0 4px 20px rgba(245, 158, 11, 0.5); }
    50% { box-shadow: 0 0 0 12px rgba(251, 191, 36, 0.1), 0 4px 25px rgba(245, 158, 11, 0.6); }
}

.step-text {
    margin-top: 12px;
    font-size: 0.8rem;
    font-weight: 600;
    color: #a8a29e;
    text-align: center;
    transition: color 0.3s ease;
}

.step.completed .step-text,
.step.current .step-text {
    color: #92400e;
}

/* ========== CANCELLED SECTION ========== */
.cancelled-section {
    padding: 24px;
    background: linear-gradient(135deg, #fef2f2 0%, #fee2e2 100%);
    display: flex;
    align-items: center;
    gap: 16px;
    border-left: 4px solid #ef4444;
}

.cancelled-icon {
    width: 50px;
    height: 50px;
    background: #fee2e2;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #dc2626;
    font-size: 1.5rem;
}

.cancelled-text strong {
    display: block;
    color: #dc2626;
    font-size: 1rem;
}

.cancelled-text span {
    color: #b91c1c;
    font-size: 0.85rem;
}

/* ========== ORDER CONTENT ========== */
.order-content {
    padding: 20px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    border-top: 1px solid #fef3c7;
    flex-wrap: wrap;
}

.order-items {
    display: flex;
    align-items: center;
    gap: 20px;
}

.items-preview {
    display: flex;
    gap: -8px;
}

.item-thumb {
    width: 55px;
    height: 70px;
    border-radius: 8px;
    overflow: hidden;
    border: 3px solid #fff;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    margin-left: -8px;
    transition: all 0.3s ease;
    position: relative;
}

.item-thumb:first-child {
    margin-left: 0;
}

.item-thumb:hover {
    transform: translateY(-4px) scale(1.05);
    z-index: 5;
}

.item-thumb img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.thumb-placeholder {
    width: 100%;
    height: 100%;
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #b45309;
}

.item-thumb.more {
    background: linear-gradient(135deg, #b45309, #92400e);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-weight: 700;
    font-size: 0.9rem;
}

.items-detail {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.items-count {
    font-weight: 600;
    color: #78350f;
    font-size: 0.95rem;
}

.shipping-info {
    color: #92400e;
    font-size: 0.8rem;
    background: #fef3c7;
    padding: 4px 10px;
    border-radius: 20px;
}

/* ========== ORDER ACTIONS ========== */
.order-actions {
    display: flex;
    align-items: center;
    gap: 16px;
}

.payment-indicator {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 10px 16px;
    border-radius: 25px;
    font-size: 0.85rem;
    font-weight: 600;
}

.payment-indicator.paid {
    background: linear-gradient(135deg, #d1fae5, #a7f3d0);
    color: #065f46;
}

.payment-indicator.unpaid {
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    color: #92400e;
}

.btn-detail {
    display: flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: #fff;
    padding: 12px 24px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 700;
    font-size: 0.9rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
}

.btn-detail:hover {
    background: linear-gradient(135deg, #d97706, #b45309);
    transform: translateX(4px);
    box-shadow: 0 6px 20px rgba(217, 119, 6, 0.4);
    color: #fff;
}

.btn-detail i {
    transition: transform 0.3s ease;
}

.btn-detail:hover i {
    transform: translateX(4px);
}

/* ========== EMPTY STATE ========== */
.empty-orders {
    text-align: center;
    padding: 60px 20px;
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 4px 25px rgba(180, 83, 9, 0.1);
}

.empty-illustration {
    position: relative;
    width: 150px;
    height: 150px;
    margin: 0 auto 30px;
}

.empty-box {
    width: 150px;
    height: 150px;
    background: linear-gradient(135deg, #fef3c7, #fde68a);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 4rem;
    color: #b45309;
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

.empty-sparkles {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
}

.empty-sparkles span {
    position: absolute;
    width: 10px;
    height: 10px;
    background: #f59e0b;
    border-radius: 50%;
    animation: sparkle 2s ease-in-out infinite;
}

.empty-sparkles span:nth-child(1) { top: 10%; left: 20%; animation-delay: 0s; }
.empty-sparkles span:nth-child(2) { top: 20%; right: 15%; animation-delay: 0.5s; }
.empty-sparkles span:nth-child(3) { bottom: 25%; left: 10%; animation-delay: 1s; }

@keyframes sparkle {
    0%, 100% { transform: scale(0); opacity: 0; }
    50% { transform: scale(1); opacity: 1; }
}

.empty-orders h3 {
    color: #78350f;
    font-size: 1.5rem;
    margin-bottom: 10px;
}

.empty-orders p {
    color: #92400e;
    margin-bottom: 24px;
}

.btn-shop {
    display: inline-flex;
    align-items: center;
    background: linear-gradient(135deg, #f59e0b, #d97706);
    color: #fff;
    padding: 14px 32px;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 700;
    font-size: 1rem;
    transition: all 0.3s ease;
    box-shadow: 0 4px 20px rgba(245, 158, 11, 0.4);
}

.btn-shop:hover {
    background: linear-gradient(135deg, #d97706, #b45309);
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(217, 119, 6, 0.5);
    color: #fff;
}

/* ========== RESPONSIVE ========== */
@media (max-width: 768px) {
    .orders-container {
        padding-bottom: 20px;
    }
    
    .header-content {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .order-amount {
        text-align: left;
        width: 100%;
        padding-top: 12px;
        border-top: 1px solid rgba(255,255,255,0.2);
    }
    
    .progress-track {
        left: 40px;
        right: 40px;
    }
    
    .step-dot {
        width: 40px;
        height: 40px;
        font-size: 0.85rem;
    }
    
    .step-text {
        font-size: 0.7rem;
    }
    
    .order-content {
        flex-direction: column;
        align-items: stretch;
    }
    
    .order-items {
        flex-direction: column;
        align-items: flex-start;
    }
    
    .order-actions {
        flex-direction: column;
        width: 100%;
    }
    
    .payment-indicator, .btn-detail {
        width: 100%;
        justify-content: center;
    }
}
</style>
@endsection
