@extends('layouts.user')

@section('title', 'Keranjang Belanja')

@section('content')
<h1 class="page-title">
    <i class="fas fa-shopping-cart me-2"></i>Keranjang Belanja
</h1>

@if(session('cart') && count(session('cart')) > 0)
    <div class="row">
        <div class="col-lg-8">
            <!-- Cart Items - Mobile Friendly -->
            <div class="cart-items-list">
                @php $total = 0; @endphp
                @foreach(session('cart') as $id => $item)
                    @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
                    <div class="cart-item-card">
                        <div class="cart-item-image">
                            @if(isset($item['image']))
                                <img src="{{ Storage::url($item['image']) }}" alt="{{ $item['title'] }}">
                            @else
                                <div class="cart-item-placeholder">
                                    <i class="fas fa-book"></i>
                                </div>
                            @endif
                        </div>
                        <div class="cart-item-details">
                            <h5 class="cart-item-title">{{ $item['title'] }}</h5>
                            @if(isset($item['author']))
                                <p class="cart-item-author">oleh {{ $item['author'] }}</p>
                            @endif
                            <div class="cart-item-price">
                                Rp {{ number_format($item['price'], 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="cart-item-actions">
                            <form action="{{ route('cart.update', $id) }}" method="POST" class="quantity-form">
                                @csrf
                                @method('PATCH')
                                <div class="quantity-control">
                                    <button type="button" class="qty-btn" onclick="this.nextElementSibling.stepDown(); this.form.submit();">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" name="quantity" class="qty-input" 
                                           value="{{ $item['quantity'] }}" min="1" max="{{ $item['stock'] ?? 99 }}">
                                    <button type="button" class="qty-btn" onclick="this.previousElementSibling.stepUp(); this.form.submit();">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </form>
                            <div class="cart-item-subtotal">
                                <span class="subtotal-label">Subtotal:</span>
                                <span class="subtotal-value">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="remove-btn" onclick="return confirm('Hapus item ini dari keranjang?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Actions -->
            <div class="cart-actions">
                <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Lanjut Belanja
                </a>
                <form action="{{ route('cart.clear') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger" onclick="return confirm('Kosongkan semua item?')">
                        <i class="fas fa-trash me-2"></i>Kosongkan
                    </button>
                </form>
            </div>
        </div>

        <!-- Cart Summary -->
        <div class="col-lg-4">
            <div class="cart-summary-card">
                <div class="summary-header">
                    <h5><i class="fas fa-receipt me-2"></i>Ringkasan Pesanan</h5>
                </div>
                <div class="summary-body">
                    <div class="summary-row">
                        <span>Subtotal ({{ count(session('cart')) }} item)</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Ongkos Kirim</span>
                        <span class="text-muted">Dihitung saat checkout</span>
                    </div>
                    <hr>
                    <div class="summary-row total">
                        <strong>Total</strong>
                        <strong class="total-amount">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                    </div>
                    
                    @auth
                        <a href="{{ route('checkout') }}" class="btn-checkout">
                            <i class="fas fa-credit-card me-2"></i>Lanjut ke Checkout
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-checkout">
                            <i class="fas fa-sign-in-alt me-2"></i>Login untuk Checkout
                        </a>
                    @endauth

                    <div class="trust-badges">
                        <div class="trust-item">
                            <i class="fas fa-shield-alt"></i>
                            <span>Pembayaran Aman</span>
                        </div>
                        <div class="trust-item">
                            <i class="fas fa-truck"></i>
                            <span>Pengiriman Cepat</span>
                        </div>
                        <div class="trust-item">
                            <i class="fas fa-undo"></i>
                            <span>Garansi Pengembalian</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@else
    <!-- Empty Cart -->
    <div class="empty-cart">
        <div class="empty-cart-icon">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <h4>Keranjang Masih Kosong</h4>
        <p>Sepertinya Anda belum menambahkan buku ke keranjang.</p>
        <a href="{{ route('books.index') }}" class="btn btn-amber">
            <i class="fas fa-book me-2"></i>Jelajahi Buku
        </a>
    </div>
@endif

@push('styles')
<style>
    .cart-items-list {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .cart-item-card {
        background: white;
        border-radius: 16px;
        padding: 1rem;
        display: flex;
        gap: 1rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }

    .cart-item-card:hover {
        box-shadow: 0 8px 25px rgba(0,0,0,0.1);
    }

    .cart-item-image {
        width: 80px;
        height: 100px;
        flex-shrink: 0;
        border-radius: 10px;
        overflow: hidden;
    }

    .cart-item-image img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cart-item-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--amber-100), var(--amber-200));
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--amber-600);
        font-size: 1.5rem;
    }

    .cart-item-details {
        flex: 1;
        min-width: 0;
    }

    .cart-item-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.25rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .cart-item-author {
        font-size: 0.75rem;
        color: #6b7280;
        margin-bottom: 0.5rem;
    }

    .cart-item-price {
        font-size: 1rem;
        font-weight: 700;
        color: var(--amber-600);
    }

    .cart-item-actions {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        justify-content: space-between;
        gap: 0.5rem;
    }

    .quantity-control {
        display: flex;
        align-items: center;
        background: #f3f4f6;
        border-radius: 10px;
        overflow: hidden;
    }

    .qty-btn {
        width: 32px;
        height: 32px;
        border: none;
        background: transparent;
        color: #6b7280;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .qty-btn:hover {
        background: var(--amber-100);
        color: var(--amber-700);
    }

    .qty-input {
        width: 40px;
        height: 32px;
        border: none;
        text-align: center;
        background: transparent;
        font-weight: 600;
        font-size: 0.9rem;
    }

    .qty-input::-webkit-outer-spin-button,
    .qty-input::-webkit-inner-spin-button {
        -webkit-appearance: none;
    }

    .cart-item-subtotal {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
    }

    .subtotal-label {
        font-size: 0.7rem;
        color: #9ca3af;
    }

    .subtotal-value {
        font-weight: 700;
        color: #1f2937;
    }

    .remove-btn {
        width: 32px;
        height: 32px;
        border: none;
        background: #fee2e2;
        color: #dc2626;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .remove-btn:hover {
        background: #dc2626;
        color: white;
    }

    .cart-actions {
        display: flex;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    /* Cart Summary */
    .cart-summary-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        position: sticky;
        top: 80px;
    }

    .summary-header {
        background: linear-gradient(135deg, var(--amber-600), var(--amber-700));
        color: white;
        padding: 1rem 1.25rem;
    }

    .summary-header h5 {
        margin: 0;
        font-weight: 700;
    }

    .summary-body {
        padding: 1.25rem;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
        font-size: 0.9rem;
    }

    .summary-row.total {
        margin-bottom: 1.25rem;
    }

    .total-amount {
        font-size: 1.25rem;
        color: var(--amber-700);
    }

    .btn-checkout {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 100%;
        background: linear-gradient(135deg, var(--amber-500), var(--amber-600));
        color: white;
        padding: 0.875rem 1.5rem;
        border-radius: 12px;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(217, 119, 6, 0.3);
    }

    .btn-checkout:hover {
        background: linear-gradient(135deg, var(--amber-600), var(--amber-700));
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(217, 119, 6, 0.4);
    }

    .trust-badges {
        margin-top: 1.25rem;
        padding-top: 1rem;
        border-top: 1px solid #f3f4f6;
    }

    .trust-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.8rem;
        color: #6b7280;
        margin-bottom: 0.5rem;
    }

    .trust-item i {
        color: var(--amber-500);
        width: 16px;
    }

    /* Empty Cart */
    .empty-cart {
        background: white;
        border-radius: 20px;
        padding: 3rem 1.5rem;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
    }

    .empty-cart-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, var(--amber-100), var(--amber-200));
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2.5rem;
        color: var(--amber-600);
    }

    .empty-cart h4 {
        font-weight: 700;
        color: #374151;
        margin-bottom: 0.5rem;
    }

    .empty-cart p {
        color: #9ca3af;
        margin-bottom: 1.5rem;
    }

    @media (max-width: 767px) {
        .cart-item-card {
            flex-wrap: wrap;
        }

        .cart-item-image {
            width: 70px;
            height: 90px;
        }

        .cart-item-actions {
            width: 100%;
            flex-direction: row;
            justify-content: space-between;
            align-items: center;
            margin-top: 0.75rem;
            padding-top: 0.75rem;
            border-top: 1px solid #f3f4f6;
        }

        .cart-item-subtotal {
            flex-direction: row;
            gap: 0.5rem;
            align-items: center;
        }

        .cart-actions {
            flex-direction: column;
        }

        .cart-actions a, .cart-actions button {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush
@endsection
