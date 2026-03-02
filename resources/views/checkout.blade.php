@extends('layouts.user')

@section('title', 'Checkout')

@section('content')
<style>
    .checkout-header {
        display: flex;
        align-items: center;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 1px solid #e5e7eb;
    }
    .checkout-header h1 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }
    .checkout-header .back-btn {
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
    .checkout-header .back-btn:hover {
        background: #e5e7eb;
        color: #374151;
    }
    .checkout-section {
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
        font-size: 1.1rem;
    }
    .form-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
    }
    .form-control, .form-select {
        border-radius: 12px;
        border: 1.5px solid #e5e7eb;
        padding: 0.75rem 1rem;
        font-size: 0.9375rem;
        transition: all 0.2s;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--amber-500);
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
    }
    .form-control.is-invalid {
        border-color: #ef4444;
    }
    textarea.form-control {
        min-height: 100px;
    }
    .shipping-option {
        cursor: pointer;
        transition: all 0.2s ease;
        border: 2px solid #e5e7eb !important;
        border-radius: 12px !important;
        padding: 1rem !important;
    }
    .shipping-option:hover {
        border-color: var(--amber-400) !important;
        background-color: #fffbeb;
    }
    .shipping-option.selected {
        border-color: var(--amber-500) !important;
        background-color: #fffbeb !important;
    }
    .shipping-option .form-check-input {
        width: 1.25rem;
        height: 1.25rem;
        margin-top: 0;
    }
    .shipping-option .form-check-input:checked {
        background-color: var(--amber-500);
        border-color: var(--amber-500);
    }
    .shipping-badge {
        background: linear-gradient(135deg, var(--amber-500), var(--amber-600));
        color: white;
        padding: 0.35rem 0.75rem;
        border-radius: 8px;
        font-size: 0.75rem;
        font-weight: 600;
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
    .order-item-img {
        width: 60px;
        height: 80px;
        object-fit: cover;
        border-radius: 8px;
        flex-shrink: 0;
    }
    .order-item-placeholder {
        width: 60px;
        height: 80px;
        border-radius: 8px;
        background: #f3f4f6;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .order-item-details {
        flex: 1;
        min-width: 0;
    }
    .order-item-title {
        font-weight: 600;
        color: #1f2937;
        font-size: 0.9rem;
        margin-bottom: 0.25rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .order-item-author {
        font-size: 0.8rem;
        color: #6b7280;
        margin-bottom: 0.5rem;
    }
    .order-item-price {
        font-size: 0.85rem;
        color: #374151;
    }
    .order-item-qty {
        font-size: 0.8rem;
        color: #6b7280;
    }
    .order-item-subtotal {
        font-weight: 700;
        color: var(--amber-600);
        font-size: 0.9rem;
    }
    .summary-section {
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        border-radius: 16px;
        padding: 1.25rem;
        margin-bottom: 1rem;
        position: sticky;
        top: 80px;
    }
    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
        font-size: 0.9rem;
    }
    .summary-row.total {
        margin-top: 1rem;
        padding-top: 1rem;
        border-top: 2px dashed var(--amber-300);
        margin-bottom: 0;
    }
    .summary-row.total .label {
        font-size: 1rem;
        font-weight: 700;
        color: #1f2937;
    }
    .summary-row.total .value {
        font-size: 1.35rem;
        font-weight: 800;
        color: var(--amber-600);
    }
    .btn-place-order {
        background: linear-gradient(135deg, var(--amber-500), var(--amber-600));
        color: white;
        border: none;
        border-radius: 14px;
        padding: 1rem 1.5rem;
        font-size: 1rem;
        font-weight: 700;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        margin-top: 1rem;
        transition: all 0.2s;
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
    }
    .btn-place-order:hover {
        background: linear-gradient(135deg, var(--amber-600), var(--amber-700));
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(245, 158, 11, 0.4);
    }
    .info-alert {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 12px;
        padding: 0.875rem;
        margin-top: 1rem;
        font-size: 0.85rem;
        color: #1e40af;
    }
    .info-alert i {
        margin-right: 0.5rem;
    }
    .empty-checkout {
        text-align: center;
        padding: 3rem 1.5rem;
    }
    .empty-checkout-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
    }
    .empty-checkout-icon i {
        font-size: 2.5rem;
        color: #9ca3af;
    }
    .empty-checkout h4 {
        font-size: 1.25rem;
        font-weight: 700;
        color: #374151;
        margin-bottom: 0.5rem;
    }
    .empty-checkout p {
        color: #6b7280;
        margin-bottom: 1.5rem;
    }
    .btn-browse {
        background: linear-gradient(135deg, var(--amber-500), var(--amber-600));
        color: white;
        border: none;
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
    .btn-browse:hover {
        background: linear-gradient(135deg, var(--amber-600), var(--amber-700));
        color: white;
    }
    
    @media (min-width: 992px) {
        .checkout-container {
            display: grid;
            grid-template-columns: 1fr 380px;
            gap: 1.5rem;
            align-items: start;
        }
        .checkout-main {
            order: 1;
        }
        .checkout-sidebar {
            order: 2;
        }
    }
    @media (max-width: 991px) {
        .summary-section {
            position: fixed;
            bottom: 70px;
            left: 0;
            right: 0;
            border-radius: 20px 20px 0 0;
            padding: 1rem;
            z-index: 100;
            box-shadow: 0 -4px 20px rgba(0,0,0,0.1);
        }
        .checkout-main {
            padding-bottom: 200px;
        }
    }
</style>

<div class="checkout-header">
    <a href="{{ route('cart.index') }}" class="back-btn">
        <i class="fas fa-arrow-left"></i>
    </a>
    <h1>Checkout</h1>
</div>

@if(session('cart') && count(session('cart')) > 0)
    <form action="{{ route('orders.store') }}" method="POST">
        @csrf
        <div class="checkout-container">
            <div class="checkout-main">
                <!-- Shipping Information -->
                <div class="checkout-section">
                    <h5 class="section-title">
                        <i class="fas fa-map-marker-alt"></i>
                        Informasi Pengiriman
                    </h5>
                    <div class="mb-3">
                        <label for="customer_name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" 
                               class="form-control @error('customer_name') is-invalid @enderror" 
                               id="customer_name" 
                               name="customer_name" 
                               value="{{ old('customer_name', auth()->user()->name) }}" 
                               placeholder="Masukkan nama lengkap"
                               required>
                        @error('customer_name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="customer_phone" class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                        <input type="tel" 
                               class="form-control @error('customer_phone') is-invalid @enderror" 
                               id="customer_phone" 
                               name="customer_phone" 
                               value="{{ old('customer_phone', auth()->user()->phone) }}" 
                               placeholder="Contoh: 081234567890"
                               required>
                        @error('customer_phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div>
                        <label for="shipping_address" class="form-label">Alamat Pengiriman <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('shipping_address') is-invalid @enderror" 
                                  id="shipping_address" 
                                  name="shipping_address" 
                                  placeholder="Masukkan alamat lengkap (jalan, kelurahan, kecamatan, kota, provinsi, kode pos)"
                                  required>{{ old('shipping_address', auth()->user()->address) }}</textarea>
                        @error('shipping_address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Shipping Method -->
                <div class="checkout-section">
                    <h5 class="section-title">
                        <i class="fas fa-truck"></i>
                        Pilih Ekspedisi
                    </h5>
                    @error('shipping_method')
                        <div class="alert alert-danger mb-3" style="border-radius: 12px; font-size: 0.875rem;">{{ $message }}</div>
                    @enderror
                    <div class="row g-2">
                        @foreach($shippingMethods as $key => $method)
                            <div class="col-12">
                                <div class="form-check shipping-option {{ old('shipping_method') == $key ? 'selected' : '' }}" 
                                     onclick="selectShipping('{{ $key }}', {{ $method['cost'] }})">
                                    <input class="form-check-input" 
                                           type="radio" 
                                           name="shipping_method" 
                                           id="shipping_{{ $key }}" 
                                           value="{{ $key }}"
                                           {{ old('shipping_method') == $key ? 'checked' : '' }}
                                           required>
                                    <label class="form-check-label w-100 ms-2" for="shipping_{{ $key }}" style="cursor: pointer;">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div style="font-weight: 600; color: #1f2937;">{{ $method['name'] }}</div>
                                                <div style="font-size: 0.8rem; color: #6b7280;">
                                                    <i class="fas fa-clock me-1"></i>{{ $method['estimate'] }}
                                                </div>
                                            </div>
                                            <span class="shipping-badge">Rp {{ number_format($method['cost'], 0, ',', '.') }}</span>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Order Items -->
                <div class="checkout-section">
                    <h5 class="section-title">
                        <i class="fas fa-shopping-bag"></i>
                        Pesanan Anda
                    </h5>
                    @php $total = 0; @endphp
                    @foreach(session('cart') as $item)
                        @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
                        <div class="order-item-card">
                            @if(isset($item['image']))
                                <img src="{{ Storage::url($item['image']) }}" alt="{{ $item['title'] }}" class="order-item-img">
                            @else
                                <div class="order-item-placeholder">
                                    <i class="fas fa-book text-muted"></i>
                                </div>
                            @endif
                            <div class="order-item-details">
                                <div class="order-item-title">{{ $item['title'] }}</div>
                                @if(isset($item['author']))
                                    <div class="order-item-author">{{ $item['author'] }}</div>
                                @endif
                                <div class="d-flex justify-content-between align-items-center mt-auto">
                                    <div>
                                        <span class="order-item-price">Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                                        <span class="order-item-qty">× {{ $item['quantity'] }}</span>
                                    </div>
                                    <span class="order-item-subtotal">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="checkout-sidebar">
                <!-- Order Summary -->
                <div class="summary-section">
                    <h5 class="section-title" style="margin-bottom: 0.75rem;">
                        <i class="fas fa-receipt"></i>
                        Ringkasan Pesanan
                    </h5>
                    <div class="summary-row">
                        <span class="text-muted">Subtotal</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="text-muted">Ongkir</span>
                        <span id="shipping-cost-display" style="color: #9ca3af;">Pilih ekspedisi</span>
                    </div>
                    <div class="summary-row total">
                        <span class="label">Total</span>
                        <span class="value" id="total-display">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <input type="hidden" id="subtotal-value" value="{{ $total }}">

                    <button type="submit" class="btn-place-order">
                        <i class="fas fa-check-circle"></i>
                        Buat Pesanan
                    </button>

                    <div class="info-alert">
                        <i class="fas fa-info-circle"></i>
                        Setelah membuat pesanan, Anda akan diarahkan untuk upload bukti pembayaran.
                    </div>
                </div>
            </div>
        </div>
    </form>

<script>
function selectShipping(key, cost) {
    // Update radio button
    document.getElementById('shipping_' + key).checked = true;
    
    // Update visual selection
    document.querySelectorAll('.shipping-option').forEach(el => {
        el.classList.remove('selected');
    });
    document.getElementById('shipping_' + key).closest('.shipping-option').classList.add('selected');
    
    // Update shipping cost display
    document.getElementById('shipping-cost-display').innerHTML = 'Rp ' + formatNumber(cost);
    document.getElementById('shipping-cost-display').style.color = '#1f2937';
    document.getElementById('shipping-cost-display').style.fontWeight = '600';
    
    // Update total
    const subtotal = parseInt(document.getElementById('subtotal-value').value);
    const total = subtotal + cost;
    document.getElementById('total-display').innerHTML = 'Rp ' + formatNumber(total);
}

function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

// Initialize if shipping method was previously selected
document.addEventListener('DOMContentLoaded', function() {
    const checkedRadio = document.querySelector('input[name="shipping_method"]:checked');
    if (checkedRadio) {
        const cost = parseInt(checkedRadio.closest('.shipping-option').querySelector('.shipping-badge').textContent.replace(/\D/g, ''));
        selectShipping(checkedRadio.value, cost);
    }
});
</script>
@else
    <!-- Empty Cart -->
    <div class="checkout-section empty-checkout">
        <div class="empty-checkout-icon">
            <i class="fas fa-shopping-cart"></i>
        </div>
        <h4>Keranjang Kosong</h4>
        <p>Tambahkan beberapa buku ke keranjang sebelum checkout.</p>
        <a href="{{ route('home') }}" class="btn-browse">
            <i class="fas fa-book"></i>
            Jelajahi Buku
        </a>
    </div>
@endif

@endsection
