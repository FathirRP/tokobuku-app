@extends('layouts.user')

@section('title', 'Shopping Cart')

@section('content')
<h1 class="page-title">
    <i class="fas fa-shopping-cart me-2"></i>Shopping Cart
</h1>

@if(session('cart') && count(session('cart')) > 0)
    <div class="row">
        <div class="col-lg-8">
            <!-- Cart Items -->
            <div class="card mb-4">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Book</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $total = 0; @endphp
                                @foreach(session('cart') as $id => $item)
                                    @php $subtotal = $item['price'] * $item['quantity']; $total += $subtotal; @endphp
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if(isset($item['image']))
                                                    <img src="{{ Storage::url($item['image']) }}" 
                                                         alt="{{ $item['title'] }}" 
                                                         class="me-3"
                                                         style="width: 60px; height: 80px; object-fit: cover; border-radius: 4px;">
                                                @else
                                                    <div class="me-3 bg-light d-flex align-items-center justify-content-center" 
                                                         style="width: 60px; height: 80px; border-radius: 4px;">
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
                                        <td>
                                            Rp {{ number_format($item['price'], 0, ',', '.') }}
                                        </td>
                                        <td>
                                            <form action="{{ route('cart.update', $id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('PATCH')
                                                <div class="input-group" style="width: 130px;">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm" 
                                                            onclick="this.nextElementSibling.stepDown(); this.form.submit();">
                                                        <i class="fas fa-minus"></i>
                                                    </button>
                                                    <input type="number" name="quantity" class="form-control form-control-sm text-center" 
                                                           value="{{ $item['quantity'] }}" min="1" max="{{ $item['stock'] ?? 99 }}">
                                                    <button type="button" class="btn btn-outline-secondary btn-sm"
                                                            onclick="this.previousElementSibling.stepUp(); this.form.submit();">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                            </form>
                                        </td>
                                        <td>
                                            <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                                        </td>
                                        <td>
                                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                        onclick="return confirm('Remove this item from cart?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="d-flex justify-content-between">
                <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Continue Shopping
                </a>
                <form action="{{ route('cart.clear') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger" 
                            onclick="return confirm('Clear all items from cart?')">
                        <i class="fas fa-trash me-2"></i>Clear Cart
                    </button>
                </form>
            </div>
        </div>

        <!-- Cart Summary -->
        <div class="col-lg-4">
            <div class="card">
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
                        <span class="text-muted">Calculated at checkout</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total:</strong>
                        <strong class="text-primary fs-4">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                    </div>
                    
                    @auth
                        <a href="{{ route('checkout') }}" class="btn btn-amber w-100 mb-2">
                            <i class="fas fa-credit-card me-2"></i>Proceed to Checkout
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-amber w-100 mb-2">
                            <i class="fas fa-sign-in-alt me-2"></i>Login to Checkout
                        </a>
                    @endauth

                    <div class="text-center text-muted small mt-3">
                        <i class="fas fa-shield-alt me-1"></i>Secure checkout
                    </div>
                </div>
            </div>

            <!-- Trust Badges -->
            <div class="card mt-3">
                <div class="card-body">
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-truck text-primary me-2"></i>
                        <small>Fast & Free Shipping</small>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-undo text-primary me-2"></i>
                        <small>Easy Returns</small>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-lock text-primary me-2"></i>
                        <small>Secure Payment</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
@else
    <!-- Empty Cart -->
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
            <h4 class="text-muted mb-3">Your Cart is Empty</h4>
            <p class="text-muted mb-4">Looks like you haven't added any books to your cart yet.</p>
            <a href="{{ route('home') }}" class="btn btn-amber">
                <i class="fas fa-book me-2"></i>Browse Books
            </a>
        </div>
    </div>
@endif

@endsection
