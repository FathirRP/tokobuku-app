@extends('layouts.user')

@section('title', 'Detail Pesanan')

@section('content')
<style>
    .order-detail-header {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #e5e7eb;
    }
    .order-detail-header .back-btn {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #6b7280;
        margin-right: 1rem;
        text-decoration: none;
        transition: all 0.2s;
    }
    .order-detail-header .back-btn:hover {
        background: #e5e7eb;
        color: #374151;
    }
    .order-detail-header h1 {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }
    .order-detail-header .order-id {
        color: var(--amber-600);
    }
    .detail-section {
        background: white;
        border-radius: 16px;
        padding: 1.25rem;
        margin-bottom: 1rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }
    .section-title {
        font-size: 1rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .section-title i {
        color: var(--amber-500);
    }
    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.875rem;
    }
    .status-badge.pending {
        background: #fef3c7;
        color: #92400e;
    }
    .status-badge.processing {
        background: #dbeafe;
        color: #1e40af;
    }
    .status-badge.shipped {
        background: #e0e7ff;
        color: #4338ca;
    }
    .status-badge.completed {
        background: #d1fae5;
        color: #065f46;
    }
    .status-badge.cancelled {
        background: #fee2e2;
        color: #991b1b;
    }
    .info-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f3f4f6;
    }
    .info-row:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .info-row:first-child {
        padding-top: 0;
    }
    .info-label {
        font-size: 0.85rem;
        color: #6b7280;
    }
    .info-value {
        font-weight: 600;
        color: #1f2937;
        text-align: right;
        max-width: 60%;
    }
    .order-item-card {
        display: flex;
        gap: 0.75rem;
        padding: 1rem 0;
        border-bottom: 1px solid #f3f4f6;
    }
    .order-item-card:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .order-item-card:first-child {
        padding-top: 0;
    }
    .item-img {
        width: 60px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        flex-shrink: 0;
    }
    .item-placeholder {
        width: 60px;
        height: 80px;
        border-radius: 8px;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .item-details {
        flex: 1;
        min-width: 0;
    }
    .item-title {
        font-weight: 600;
        color: #1f2937;
        font-size: 0.9rem;
        margin-bottom: 0.25rem;
    }
    .item-author {
        font-size: 0.8rem;
        color: #6b7280;
        margin-bottom: 0.5rem;
    }
    .item-price-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .item-qty-price {
        font-size: 0.85rem;
        color: #6b7280;
    }
    .item-subtotal {
        font-weight: 700;
        color: var(--amber-600);
    }
    .summary-card {
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        border-radius: 12px;
        padding: 1rem;
        margin-top: 1rem;
    }
    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        font-size: 0.9rem;
    }
    .summary-row.total {
        border-top: 2px dashed var(--amber-300);
        margin-top: 0.5rem;
        padding-top: 1rem;
    }
    .summary-row.total .label {
        font-weight: 700;
        color: #1f2937;
    }
    .summary-row.total .value {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--amber-600);
    }
    .qris-section {
        text-align: center;
        padding: 1rem;
        background: #f8fafc;
        border-radius: 12px;
    }
    .qris-section img {
        max-width: 200px;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        margin-bottom: 1rem;
    }
    .merchant-info {
        background: white;
        border-radius: 10px;
        padding: 0.75rem;
        margin-top: 0.75rem;
        font-size: 0.85rem;
    }
    .upload-section {
        background: #f8fafc;
        border-radius: 12px;
        padding: 1rem;
    }
    .payment-uploaded {
        text-align: center;
    }
    .payment-uploaded img {
        max-width: 100%;
        border-radius: 12px;
        margin-bottom: 1rem;
        cursor: pointer;
    }
    .btn-upload {
        background: linear-gradient(135deg, var(--amber-500), var(--amber-600));
        color: white;
        border: none;
        border-radius: 12px;
        padding: 0.875rem 1.5rem;
        font-weight: 600;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: all 0.2s;
    }
    .btn-upload:hover {
        background: linear-gradient(135deg, var(--amber-600), var(--amber-700));
        color: white;
        transform: translateY(-2px);
    }
    .rating-section {
        text-align: center;
        padding: 1rem;
    }
    .rating-input {
        display: flex;
        flex-direction: row-reverse;
        justify-content: center;
        gap: 0.5rem;
        margin-bottom: 1rem;
    }
    .rating-input input {
        display: none;
    }
    .rating-input label {
        cursor: pointer;
        font-size: 2rem;
        color: #ddd;
        transition: color 0.2s;
    }
    .rating-input label:hover,
    .rating-input label:hover ~ label,
    .rating-input input:checked ~ label {
        color: #fbbf24;
    }
    .rating-stars {
        display: flex;
        justify-content: center;
        gap: 0.25rem;
        font-size: 1.5rem;
        margin-bottom: 0.5rem;
    }
    .success-indicator {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: #d1fae5;
        color: #065f46;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }
    .warning-indicator {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: #fef3c7;
        color: #92400e;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        margin-bottom: 1rem;
    }
    .instructions-list {
        text-align: left;
        padding-left: 1.25rem;
        margin: 1rem 0;
        font-size: 0.875rem;
        color: #4b5563;
    }
    .instructions-list li {
        margin-bottom: 0.5rem;
    }
    @media (max-width: 991px) {
        .detail-container {
            padding-bottom: 20px;
        }
    }
</style>
<!-- Success/Error Messages -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 12px;">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert" style="border-radius: 12px;">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="order-detail-header">
    <a href="{{ route('orders.index') }}" class="back-btn">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h1>Detail Pesanan <span class="order-id">#{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}</span></h1>
</div>

<div class="detail-container">
    <!-- Order Status -->
    <div class="detail-section">
        <h5 class="section-title">
            <i class="fas fa-info-circle"></i>
            Status Pesanan
        </h5>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            @php
                $statusLabels = [
                    'pending' => 'Menunggu',
                    'processing' => 'Diproses',
                    'shipped' => 'Dikirim',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan'
                ];
            @endphp
            <span class="status-badge {{ $order->status }}">
                <i class="fas fa-{{ $order->status == 'completed' ? 'check-circle' : ($order->status == 'cancelled' ? 'times-circle' : 'clock') }}"></i>
                {{ $statusLabels[$order->status] ?? ucfirst($order->status) }}
            </span>
            <span style="font-size: 0.85rem; color: #6b7280;">
                <i class="fas fa-calendar me-1"></i>{{ $order->created_at->format('d M Y, H:i') }}
            </span>
        </div>
    </div>

    <!-- Order Items -->
    <div class="detail-section">
        <h5 class="section-title">
            <i class="fas fa-shopping-bag"></i>
            Produk Pesanan
        </h5>
        @foreach($order->orderItems as $item)
            <div class="order-item-card">
                @if($item->book->image)
                    <img src="{{ Storage::url($item->book->image) }}" alt="{{ $item->book->title }}" class="item-img">
                @else
                    <div class="item-placeholder">
                        <i class="fas fa-book text-muted"></i>
                    </div>
                @endif
                <div class="item-details">
                    <div class="item-title">{{ $item->book->title }}</div>
                    @if($item->book->author)
                        <div class="item-author">{{ $item->book->author }}</div>
                    @endif
                    <div class="item-price-row">
                        <span class="item-qty-price">Rp {{ number_format($item->price, 0, ',', '.') }} × {{ $item->quantity }}</span>
                        <span class="item-subtotal">Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        @endforeach
        
        @php
            $subtotal = $order->total_amount - ($order->shipping_cost ?? 0);
        @endphp
        <div class="summary-card">
            <div class="summary-row">
                <span class="text-muted">Subtotal</span>
                <span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row">
                <span class="text-muted">Ongkos Kirim</span>
                <span>Rp {{ number_format($order->shipping_cost ?? 0, 0, ',', '.') }}</span>
            </div>
            <div class="summary-row total">
                <span class="label">Total</span>
                <span class="value">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>

    <!-- Shipping Information -->
    <div class="detail-section">
        <h5 class="section-title">
            <i class="fas fa-truck"></i>
            Informasi Pengiriman
        </h5>
        <div class="info-row">
            <span class="info-label">Nama Penerima</span>
            <span class="info-value">{{ $order->customer_name }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">No. Telepon</span>
            <span class="info-value">{{ $order->customer_phone }}</span>
        </div>
        <div class="info-row">
            <span class="info-label">Alamat</span>
            <span class="info-value">{{ $order->shipping_address }}</span>
        </div>
        @if($order->shipping_method)
            @php $shippingDetails = $order->getShippingMethodDetails(); @endphp
            <div class="info-row">
                <span class="info-label">Ekspedisi</span>
                <div class="info-value">
                    <div style="color: var(--amber-600); font-weight: 700;">{{ $shippingDetails['name'] ?? $order->shipping_method }}</div>
                    @if($shippingDetails)
                        <div style="font-size: 0.8rem; color: #6b7280; font-weight: 400;">Est. {{ $shippingDetails['estimate'] }}</div>
                    @endif
                </div>
            </div>
        @endif
    </div>

    <!-- Payment Method -->
    <div class="detail-section">
        <h5 class="section-title">
            <i class="fas fa-credit-card"></i>
            Pembayaran QRIS
        </h5>
        <div class="qris-section">
            <img src="{{ asset('images/qris.jpg') }}" alt="QRIS Payment">
            <p style="font-size: 0.85rem; color: #6b7280; margin-bottom: 0.5rem;">
                Scan dengan GoPay, OVO, Dana, atau e-wallet lainnya
            </p>
            <div class="merchant-info">
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Merchant:</span>
                    <strong>Fathir gaksuka duren</strong>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Proof -->
    <div class="detail-section">
        <h5 class="section-title">
            <i class="fas fa-receipt"></i>
            Bukti Pembayaran
        </h5>
        @if($order->payment_proof)
            <div class="payment-uploaded">
                <img src="{{ Storage::url($order->payment_proof) }}" 
                     alt="Payment Proof" 
                     onclick="window.open(this.src, '_blank')">
                <div class="success-indicator">
                    <i class="fas fa-check-circle"></i>
                    Bukti pembayaran sudah diupload
                </div>
            </div>
        @else
            <div class="upload-section">
                <div class="warning-indicator">
                    <i class="fas fa-exclamation-triangle"></i>
                    Belum ada bukti pembayaran
                </div>
                
                @if($order->status === 'pending')
                    <p style="font-size: 0.9rem; font-weight: 600; color: #1f2937; margin-bottom: 0.5rem;">Langkah Pembayaran:</p>
                    <ol class="instructions-list">
                        <li>Scan QRIS di atas menggunakan aplikasi e-wallet</li>
                        <li>Bayar sebesar <strong style="color: var(--amber-600);">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></li>
                        <li>Screenshot bukti pembayaran</li>
                        <li>Upload screenshot di bawah ini</li>
                    </ol>
                    
                    <form action="{{ route('orders.payment', $order) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <input type="file" name="payment_proof" class="form-control" accept="image/*" required style="border-radius: 10px;">
                            <small class="text-muted">Format: JPG, PNG, JPEG (Max: 2MB)</small>
                        </div>
                        <button type="submit" class="btn-upload">
                            <i class="fas fa-upload"></i>
                            Upload Bukti Pembayaran
                        </button>
                    </form>
                @endif
            </div>
        @endif
    </div>

    <!-- Rating & Review -->
    @if($order->status === 'completed')
        <div class="detail-section">
            <h5 class="section-title">
                <i class="fas fa-star"></i>
                Rating & Review
            </h5>
            <div class="rating-section">
                @if($order->rating)
                    <div class="success-indicator">
                        <i class="fas fa-check-circle"></i>
                        Anda sudah memberi rating
                    </div>
                    <div class="rating-stars">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= $order->rating ? 'text-warning' : 'text-muted' }}"></i>
                        @endfor
                    </div>
                    @if($order->review)
                        <p style="color: #4b5563; font-style: italic;">"{{ $order->review }}"</p>
                    @endif
                    <small class="text-muted">
                        <i class="fas fa-clock me-1"></i>{{ \Carbon\Carbon::parse($order->rated_at)->format('d M Y, H:i') }}
                    </small>
                @else
                    <p style="font-size: 0.9rem; color: #6b7280; margin-bottom: 1rem;">Bagaimana pengalaman belanja Anda?</p>
                    <form action="{{ route('orders.rate', $order) }}" method="POST">
                        @csrf
                        <div class="rating-input">
                            @for($i = 5; $i >= 1; $i--)
                                <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}" required>
                                <label for="star{{ $i }}">
                                    <i class="fas fa-star"></i>
                                </label>
                            @endfor
                        </div>
                        @error('rating')
                            <div class="text-danger small mb-2">{{ $message }}</div>
                        @enderror
                        
                        <div class="mb-3">
                            <textarea class="form-control @error('review') is-invalid @enderror" 
                                      name="review" 
                                      rows="3" 
                                      placeholder="Tulis ulasan Anda (opsional)..."
                                      style="border-radius: 12px;">{{ old('review') }}</textarea>
                            @error('review')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <button type="submit" class="btn-upload">
                            <i class="fas fa-paper-plane"></i>
                            Kirim Rating
                        </button>
                    </form>
                @endif
            </div>
        </div>
    @endif
</div>
@endsection

