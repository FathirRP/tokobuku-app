@extends('layouts.user')

@section('title', 'Checkout')

@section('content')
<h1 class="page-title">
    <i class="fas fa-credit-card me-2"></i>Checkout
</h1>

@if(session('cart') && count(session('cart')) > 0)
    <form action="{{ route('orders.store') }}" method="POST">
        @csrf
        <div class="row">
            <!-- Shipping Information -->
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">
                            <i class="fas fa-shipping-fast me-2"></i>Shipping Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="customer_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" 
                                       class="form-control @error('customer_name') is-invalid @enderror" 
                                       id="customer_name" 
                                       name="customer_name" 
                                       value="{{ old('customer_name', auth()->user()->name) }}" 
                                       required>
                                @error('customer_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="customer_phone" class="form-label">Phone Number <span class="text-danger">*</span></label>
                                <input type="tel" 
                                       class="form-control @error('customer_phone') is-invalid @enderror" 
                                       id="customer_phone" 
                                       name="customer_phone" 
                                       value="{{ old('customer_phone', auth()->user()->phone) }}" 
                                       required>
                                @error('customer_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12 mb-3">
                                <label for="shipping_address" class="form-label">Shipping Address <span class="text-danger">*</span></label>
                                <textarea class="form-control @error('shipping_address') is-invalid @enderror" 
                                          id="shipping_address" 
                                          name="shipping_address" 
                                          rows="4" 
                                          required>{{ old('shipping_address', auth()->user()->address) }}</textarea>
                                @error('shipping_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Please provide complete address including street, city, province, and postal code</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Shipping Method -->
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">
                            <i class="fas fa-truck me-2"></i>Pilih Ekspedisi
                        </h5>
                    </div>
                    <div class="card-body">
                        @error('shipping_method')
                            <div class="alert alert-danger">{{ $message }}</div>
                        @enderror
                        <div class="row">
                            @foreach($shippingMethods as $key => $method)
                                <div class="col-md-6 mb-3">
                                    <div class="form-check shipping-option p-3 border rounded {{ old('shipping_method') == $key ? 'border-primary bg-light' : '' }}" 
                                         onclick="selectShipping('{{ $key }}', {{ $method['cost'] }})">
                                        <input class="form-check-input" 
                                               type="radio" 
                                               name="shipping_method" 
                                               id="shipping_{{ $key }}" 
                                               value="{{ $key }}"
                                               {{ old('shipping_method') == $key ? 'checked' : '' }}
                                               required>
                                        <label class="form-check-label w-100 cursor-pointer" for="shipping_{{ $key }}">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <strong>{{ $method['name'] }}</strong>
                                                    <div class="text-muted small">
                                                        <i class="fas fa-clock me-1"></i>{{ $method['estimate'] }}
                                                    </div>
                                                </div>
                                                <span class="badge bg-primary">Rp {{ number_format($method['cost'], 0, ',', '.') }}</span>
                                            </div>
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Order Items -->
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">
                            <i class="fas fa-shopping-bag me-2"></i>Order Items
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Book</th>
                                        <th>Price</th>
                                        <th>Quantity</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $total = 0; @endphp
                                    @foreach(session('cart') as $item)
                                        @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if(isset($item['image']))
                                                        <img src="{{ Storage::url($item['image']) }}" 
                                                             alt="{{ $item['title'] }}" 
                                                             class="me-3"
                                                             style="width: 50px; height: 70px; object-fit: cover; border-radius: 4px;">
                                                    @else
                                                        <div class="me-3 bg-light d-flex align-items-center justify-content-center" 
                                                             style="width: 50px; height: 70px; border-radius: 4px;">
                                                            <i class="fas fa-book text-muted"></i>
                                                        </div>
                                                    @endif
                                                    <div>
                                                        <strong>{{ $item['title'] }}</strong>
                                                        @if(isset($item['author']))
                                                            <div class="text-muted small">by {{ $item['author'] }}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                            <td>{{ $item['quantity'] }}</td>
                                            <td>
                                                <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 20px;">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Shipping:</span>
                            <span id="shipping-cost-display" class="text-muted">Pilih ekspedisi</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <strong>Total:</strong>
                            <strong class="text-primary fs-4" id="total-display">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                        </div>

                        <input type="hidden" id="subtotal-value" value="{{ $total }}">

                        <button type="submit" class="btn btn-amber w-100 mb-3">
                            <i class="fas fa-check me-2"></i>Place Order
                        </button>

                        <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary w-100">
                            <i class="fas fa-arrow-left me-2"></i>Back to Cart
                        </a>

                        <div class="alert alert-info mt-3 mb-0">
                            <small>
                                <i class="fas fa-info-circle me-1"></i>
                                After placing your order, you'll be redirected to upload payment proof.
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>

<style>
.shipping-option {
    cursor: pointer;
    transition: all 0.2s ease;
}
.shipping-option:hover {
    border-color: #0d6efd !important;
    background-color: #f8f9fa;
}
.shipping-option.selected {
    border-color: #0d6efd !important;
    background-color: #e7f1ff !important;
}
.cursor-pointer {
    cursor: pointer;
}
</style>

<script>
function selectShipping(key, cost) {
    // Update radio button
    document.getElementById('shipping_' + key).checked = true;
    
    // Update visual selection
    document.querySelectorAll('.shipping-option').forEach(el => {
        el.classList.remove('selected', 'border-primary', 'bg-light');
    });
    document.getElementById('shipping_' + key).closest('.shipping-option').classList.add('selected', 'border-primary', 'bg-light');
    
    // Update shipping cost display
    document.getElementById('shipping-cost-display').innerHTML = 'Rp ' + formatNumber(cost);
    document.getElementById('shipping-cost-display').classList.remove('text-muted');
    document.getElementById('shipping-cost-display').classList.add('fw-bold');
    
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
        const cost = parseInt(checkedRadio.closest('.shipping-option').querySelector('.badge').textContent.replace(/\D/g, ''));
        selectShipping(checkedRadio.value, cost);
    }
});
</script>
@else
    <!-- Empty Cart -->
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
            <h4 class="text-muted mb-3">Your Cart is Empty</h4>
            <p class="text-muted mb-4">Add some books to your cart before checking out.</p>
            <a href="{{ route('home') }}" class="btn btn-amber">
                <i class="fas fa-book me-2"></i>Browse Books
            </a>
        </div>
    </div>
@endif

@endsection
