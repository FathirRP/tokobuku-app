@extends('layouts.admin')

@section('title', 'Profil User')

@section('content')
<div class="container-fluid px-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800">Profil User</h1>
            <p class="text-muted">Detail informasi dan riwayat aktivitas user</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row">
        <!-- User Profile Card -->
        <div class="col-lg-4 mb-4">
            <div class="card shadow">
                <div class="card-body text-center">
                    <!-- Avatar -->
                    <div class="avatar rounded-circle bg-gradient-primary text-white d-flex align-items-center justify-content-center mx-auto mb-3" 
                         style="width: 100px; height: 100px; font-size: 42px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <!-- Name & Role -->
                    <h4 class="mb-2">{{ $user->name }}</h4>
                    @if($user->role === 'admin')
                        <span class="badge bg-danger mb-3">
                            <i class="fas fa-user-shield me-1"></i>Administrator
                        </span>
                    @else
                        <span class="badge bg-info mb-3">
                            <i class="fas fa-user me-1"></i>Customer
                        </span>
                    @endif

                    <!-- Status -->
                    <div class="mb-3">
                        @if($user->is_active)
                            <span class="badge bg-success">
                                <i class="fas fa-check-circle me-1"></i>Akun Aktif
                            </span>
                        @else
                            <span class="badge bg-danger">
                                <i class="fas fa-times-circle me-1"></i>Akun Nonaktif
                            </span>
                        @endif
                    </div>

                    <hr>

                    <!-- Quick Stats -->
                    <div class="row text-center">
                        <div class="col-6 border-end">
                            <div class="h4 mb-0 text-primary">{{ $user->orders->count() }}</div>
                            <small class="text-muted">Total Order</small>
                        </div>
                        <div class="col-6">
                            <div class="h4 mb-0 text-success">Rp {{ number_format($user->orders->sum('total_amount'), 0, ',', '.') }}</div>
                            <small class="text-muted">Total Belanja</small>
                        </div>
                    </div>

                    <hr>

                    <!-- Action Buttons -->
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit Profil
                        </a>
                        
                        <form action="{{ route('admin.users.toggleStatus', $user) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-{{ $user->is_active ? 'secondary' : 'success' }} w-100">
                                <i class="fas {{ $user->is_active ? 'fa-ban' : 'fa-check' }} me-2"></i>
                                {{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                            </button>
                        </form>

                        @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Yakin ingin menghapus user {{ $user->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">
                                    <i class="fas fa-trash me-2"></i>Hapus Akun
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- User Details & Activity -->
        <div class="col-lg-8">
            <!-- Contact Information -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-address-card me-2"></i>Informasi Kontak
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">
                            <i class="fas fa-envelope text-primary me-2"></i>Email:
                        </div>
                        <div class="col-md-8">{{ $user->email }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">
                            <i class="fas fa-phone text-primary me-2"></i>Nomor Telepon:
                        </div>
                        <div class="col-md-8">{{ $user->phone ?? '-' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">
                            <i class="fas fa-map-marker-alt text-primary me-2"></i>Alamat:
                        </div>
                        <div class="col-md-8">{{ $user->address ?? '-' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4 fw-bold">
                            <i class="fas fa-calendar text-primary me-2"></i>Terdaftar:
                        </div>
                        <div class="col-md-8">{{ $user->created_at->format('d F Y, H:i') }} WIB</div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 fw-bold">
                            <i class="fas fa-clock text-primary me-2"></i>Terakhir Update:
                        </div>
                        <div class="col-md-8">{{ $user->updated_at->format('d F Y, H:i') }} WIB</div>
                    </div>
                </div>
            </div>

            <!-- Order History -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-success text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-shopping-cart me-2"></i>Riwayat Pesanan ({{ $user->orders->count() }} Order)
                    </h6>
                </div>
                <div class="card-body">
                    @forelse($user->orders as $order)
                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <h6 class="mb-1">
                                        <a href="{{ route('admin.orders.show', $order) }}" class="text-decoration-none">
                                            Order #{{ $order->order_number }}
                                        </a>
                                    </h6>
                                    <small class="text-muted">
                                        <i class="fas fa-calendar me-1"></i>{{ $order->created_at->format('d M Y, H:i') }}
                                    </small>
                                </div>
                                <div class="text-end">
                                    @if($order->status === 'pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif($order->status === 'processing')
                                        <span class="badge bg-info">Processing</span>
                                    @elseif($order->status === 'shipped')
                                        <span class="badge bg-primary">Shipped</span>
                                    @elseif($order->status === 'completed')
                                        <span class="badge bg-success">Completed</span>
                                    @else
                                        <span class="badge bg-danger">Cancelled</span>
                                    @endif
                                    <div class="mt-1 fw-bold text-success">
                                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>

                            <!-- Order Items -->
                            <div class="mt-2">
                                <small class="text-muted d-block mb-1">Items:</small>
                                @foreach($order->orderItems as $item)
                                    <div class="d-flex align-items-center mb-1">
                                        <i class="fas fa-book text-muted me-2" style="font-size: 12px;"></i>
                                        <small>{{ $item->book->title ?? 'Book Deleted' }} ({{ $item->quantity }}x)</small>
                                    </div>
                                @endforeach
                            </div>

                            @if($order->shipping_address)
                                <div class="mt-2">
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i>
                                        {{ Str::limit($order->shipping_address, 50) }}
                                    </small>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">
                            <i class="fas fa-shopping-cart fa-3x mb-3 d-block"></i>
                            <p>User belum pernah melakukan pemesanan</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Account Statistics -->
            <div class="card shadow">
                <div class="card-header py-3 bg-info text-white">
                    <h6 class="m-0 font-weight-bold">
                        <i class="fas fa-chart-bar me-2"></i>Statistik Akun
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="border-start border-primary border-4 ps-3">
                                <div class="text-muted small">Pesanan Selesai</div>
                                <div class="h4 mb-0">{{ $user->orders->where('status', 'completed')->count() }}</div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="border-start border-warning border-4 ps-3">
                                <div class="text-muted small">Pesanan Pending</div>
                                <div class="h4 mb-0">{{ $user->orders->where('status', 'pending')->count() }}</div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="border-start border-success border-4 ps-3">
                                <div class="text-muted small">Total Item Dibeli</div>
                                <div class="h4 mb-0">{{ $user->orders->sum(function($order) { return $order->orderItems->sum('quantity'); }) }}</div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="border-start border-danger border-4 ps-3">
                                <div class="text-muted small">Pesanan Dibatalkan</div>
                                <div class="h4 mb-0">{{ $user->orders->where('status', 'cancelled')->count() }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
