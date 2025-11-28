@extends('layouts.user')

@section('title', 'Order Details')

@section('content')
<!-- Success/Error Messages -->
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="page-title mb-0">
        <i class="fas fa-receipt me-2"></i>Order Details #{{ str_pad($order->id, 5, '0', STR_PAD_LEFT) }}
    </h1>
    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left"></i> Back to Orders
    </a>
</div>

<div class="row">
    <!-- Order Information -->
    <div class="col-lg-8">
        <!-- Order Status -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Order Status</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Order Status</label>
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
                        <div>
                            <span class="badge badge-status bg-{{ $color }} fs-6">
                                {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="text-muted small">Order Date</label>
                        <div class="fw-bold">{{ $order->created_at->format('d F Y, H:i') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Order Items</h5>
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
                            @foreach($order->orderItems as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($item->book->image)
                                            <img src="{{ Storage::url($item->book->image) }}" 
                                                 alt="{{ $item->book->title }}" 
                                                 class="me-3"
                                                 style="width: 50px; height: 70px; object-fit: cover; border-radius: 4px;">
                                        @else
                                            <div class="me-3 bg-light d-flex align-items-center justify-content-center" 
                                                 style="width: 50px; height: 70px; border-radius: 4px;">
                                                <i class="fas fa-book text-muted"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <strong>{{ $item->book->title }}</strong>
                                            @if($item->book->author)
                                                <div class="text-muted small">by {{ $item->book->author }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>
                                    <strong>Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}</strong>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            @php
                                $subtotal = $order->total_amount - ($order->shipping_cost ?? 0);
                            @endphp
                            <tr>
                                <td colspan="3" class="text-end">Subtotal:</td>
                                <td>
                                    <strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3" class="text-end">Ongkos Kirim:</td>
                                <td>
                                    <strong>Rp {{ number_format($order->shipping_cost ?? 0, 0, ',', '.') }}</strong>
                                </td>
                            </tr>
                            <tr class="table-primary">
                                <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                <td>
                                    <strong class="text-primary fs-5">
                                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                    </strong>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="col-lg-4">
        <!-- Shipping Information -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Shipping Information</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted small">Customer Name</label>
                    <div class="fw-bold">{{ $order->customer_name }}</div>
                </div>
                <div class="mb-3">
                    <label class="text-muted small">Phone Number</label>
                    <div>{{ $order->customer_phone }}</div>
                </div>
                <div class="mb-3">
                    <label class="text-muted small">Shipping Address</label>
                    <div>{{ $order->shipping_address }}</div>
                </div>
                @if($order->shipping_method)
                    @php
                        $shippingDetails = $order->getShippingMethodDetails();
                    @endphp
                    <div class="mb-0 p-3 bg-light rounded">
                        <label class="text-muted small">Ekspedisi</label>
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <strong class="text-primary">{{ $shippingDetails['name'] ?? $order->shipping_method }}</strong>
                                @if($shippingDetails)
                                    <div class="text-muted small">
                                        <i class="fas fa-clock me-1"></i>Estimasi {{ $shippingDetails['estimate'] }}
                                    </div>
                                @endif
                            </div>
                            <span class="badge bg-info fs-6">
                                Rp {{ number_format($order->shipping_cost, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Payment Method -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-credit-card me-2"></i>Payment Method
                </h5>
            </div>
            <div class="card-body">
                <div class="text-center p-4 bg-light rounded">
                    <h6 class="fw-bold mb-3">Scan QRIS untuk Pembayaran</h6>
                    <div class="qris-container mb-3">
                        <img src="{{ asset('images/qris.jpg') }}" 
                             alt="QRIS Payment" 
                             class="img-fluid rounded shadow-sm"
                             style="max-width: 300px;">
                    </div>
                    <div class="alert alert-info mb-0">
                        <i class="fas fa-mobile-alt me-2"></i>
                        <small>Scan menggunakan aplikasi GoPay, OVO, Dana, atau aplikasi e-wallet lainnya</small>
                    </div>
                    <div class="mt-3 p-3 bg-white rounded border">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Merchant:</span>
                            <strong>Fathir gaksuka duren</strong>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-muted small">Phone:</span>
                            <strong>+62 858 **** 7561</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Proof -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="fas fa-receipt me-2"></i>Upload Payment Proof
                </h5>
            </div>
            <div class="card-body">
                @if($order->payment_proof)
                    <div class="mb-3">
                        <img src="{{ Storage::url($order->payment_proof) }}" 
                             alt="Payment Proof" 
                             class="img-fluid rounded"
                             style="cursor: pointer;"
                             onclick="window.open(this.src, '_blank')">
                    </div>
                    <div class="alert alert-success mb-0">
                        <i class="fas fa-check-circle"></i> Payment proof has been uploaded
                    </div>
                @else
                    <div class="alert alert-warning mb-3">
                        <i class="fas fa-exclamation-triangle"></i> Payment proof not uploaded yet
                    </div>
                    
                    @if($order->status === 'pending')
                        <div class="mb-3 p-3 bg-light rounded">
                            <h6 class="fw-bold mb-2">Payment Instructions:</h6>
                            <ol class="mb-0 small">
                                <li>Scan the QRIS code above using your e-wallet app</li>
                                <li>Complete the payment for <strong class="text-primary">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></li>
                                <li>Take a screenshot of your payment confirmation</li>
                                <li>Upload the screenshot below</li>
                            </ol>
                        </div>
                        
                        <form action="{{ route('orders.payment', $order) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">Upload Payment Screenshot</label>
                                <input type="file" name="payment_proof" class="form-control" accept="image/*" required>
                                <small class="text-muted">Accepted formats: JPG, PNG, JPEG (Max: 2MB)</small>
                            </div>
                            <button type="submit" class="btn btn-amber w-100">
                                <i class="fas fa-upload me-2"></i>Upload Payment Proof
                            </button>
                        </form>
                    @endif
                @endif
            </div>
        </div>

        <!-- Rating & Review -->
        @if($order->status === 'completed')
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">
                        <i class="fas fa-star me-2"></i>Rating & Review
                    </h5>
                </div>
                <div class="card-body">
                    @if($order->rating)
                        <!-- Display existing rating -->
                        <div class="alert alert-success mb-3">
                            <i class="fas fa-check-circle"></i> You rated this order
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Your Rating</label>
                            <div class="rating-stars fs-4">
                                @for($i = 1; $i <= 5; $i++)
                                    <i class="fas fa-star {{ $i <= $order->rating ? 'text-warning' : 'text-muted' }}"></i>
                                @endfor
                            </div>
                        </div>
                        @if($order->review)
                            <div class="mb-3">
                                <label class="form-label fw-bold">Your Review</label>
                                <p class="text-muted">{{ $order->review }}</p>
                            </div>
                        @endif
                        <small class="text-muted">
                            <i class="fas fa-clock me-1"></i>Rated on {{ $order->rated_at->format('d M Y, H:i') }}
                        </small>
                    @else
                        <!-- Rating form -->
                        <form action="{{ route('orders.rate', $order) }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label fw-bold">Rate Your Experience</label>
                                <div class="rating-input">
                                    @for($i = 5; $i >= 1; $i--)
                                        <input type="radio" name="rating" id="star{{ $i }}" value="{{ $i }}" required>
                                        <label for="star{{ $i }}">
                                            <i class="fas fa-star"></i>
                                        </label>
                                    @endfor
                                </div>
                                @error('rating')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="mb-3">
                                <label for="review" class="form-label fw-bold">Write a Review (Optional)</label>
                                <textarea class="form-control @error('review') is-invalid @enderror" 
                                          id="review" 
                                          name="review" 
                                          rows="4" 
                                          placeholder="Share your experience with this order...">{{ old('review') }}</textarea>
                                @error('review')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <button type="submit" class="btn btn-amber w-100">
                                <i class="fas fa-paper-plane me-2"></i>Submit Rating
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        @endif
    </div>
</div>

@push('styles')
<style>
    .badge-status.fs-6 {
        padding: 0.5rem 1rem;
    }
    
    .qris-container {
        display: inline-block;
        padding: 1rem;
        background: white;
        border-radius: 10px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    
    /* Rating Input Stars */
    .rating-input {
        display: flex;
        flex-direction: row-reverse;
        justify-content: flex-end;
        gap: 0.25rem;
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
</style>
@endpush
@endsection

