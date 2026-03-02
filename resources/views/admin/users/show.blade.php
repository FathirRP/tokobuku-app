@extends('layouts.admin')

@section('title', 'Profil User')

@section('content')
<style>
    .profile-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    .profile-header {
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a855f7 100%);
        padding: 40px 30px;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .profile-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: pulse 3s ease-in-out infinite;
    }
    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.1); opacity: 0.8; }
    }
    .avatar-xl {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        background: linear-gradient(135deg, #ffffff 0%, #f0f0f0 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 48px;
        font-weight: bold;
        color: #6366f1;
        margin: 0 auto 16px;
        border: 4px solid rgba(255,255,255,0.3);
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
        position: relative;
        z-index: 10;
    }
    .info-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: none;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }
    .info-card-header {
        padding: 16px 20px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .stat-box {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 12px;
        padding: 20px;
        text-align: center;
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
    }
    .stat-box:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }
    .order-item {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 12px;
        transition: all 0.3s ease;
    }
    .order-item:hover {
        border-color: #6366f1;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.1);
    }
    .btn-action {
        border-radius: 10px;
        padding: 12px 20px;
        font-weight: 600;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
    .btn-edit {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: white;
        border: none;
    }
    .btn-edit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(245, 158, 11, 0.3);
        color: white;
    }
    .btn-toggle-active {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        border: none;
    }
    .btn-toggle-inactive {
        background: linear-gradient(135deg, #6b7280 0%, #4b5563 100%);
        color: white;
        border: none;
    }
    .btn-toggle-active:hover, .btn-toggle-inactive:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.2);
        color: white;
    }
    .btn-delete {
        background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
        color: white;
        border: none;
    }
    .btn-delete:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(239, 68, 68, 0.3);
        color: white;
    }
    .status-badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 12px;
    }
</style>

<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-user-circle text-white text-lg"></i>
                </div>
                Profil User
            </h1>
            <p class="text-gray-500 mt-2 ml-15">Detail informasi dan riwayat aktivitas user</p>
        </div>
        <a href="{{ route('admin.users.index') }}" 
           class="inline-flex items-center gap-2 px-5 py-3 bg-white border-2 border-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-50 hover:border-gray-300 transition-all duration-300 shadow-sm">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- User Profile Card -->
        <div class="lg:col-span-1">
            <div class="profile-card">
                <div class="profile-header">
                    <div class="avatar-xl">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h3 class="text-white font-bold text-xl mb-2 relative z-10">{{ $user->name }}</h3>
                    
                    <!-- Role Badge -->
                    @if($user->role === 'admin')
                        <span class="status-badge bg-red-500 text-white">
                            <i class="fas fa-user-shield"></i> Administrator
                        </span>
                    @else
                        <span class="status-badge bg-blue-500 text-white">
                            <i class="fas fa-user"></i> Customer
                        </span>
                    @endif
                    
                    <!-- Status Badge -->
                    <div class="mt-3 relative z-10">
                        @if($user->is_active)
                            <span class="status-badge bg-green-100 text-green-700">
                                <i class="fas fa-check-circle"></i> Akun Aktif
                            </span>
                        @else
                            <span class="status-badge bg-red-100 text-red-700">
                                <i class="fas fa-times-circle"></i> Akun Nonaktif
                            </span>
                        @endif
                    </div>
                </div>
                
                <div class="p-6">
                    <!-- Quick Stats -->
                    <div class="grid grid-cols-2 gap-4 mb-6">
                        <div class="stat-box">
                            <div class="stat-icon bg-gradient-to-br from-indigo-400 to-indigo-600">
                                <i class="fas fa-shopping-cart text-white"></i>
                            </div>
                            <div class="text-2xl font-bold text-gray-800">{{ $user->orders->count() }}</div>
                            <div class="text-sm text-gray-500">Total Order</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-icon bg-gradient-to-br from-green-400 to-green-600">
                                <i class="fas fa-money-bill-wave text-white"></i>
                            </div>
                            <div class="text-lg font-bold text-gray-800">Rp {{ number_format($user->orders->sum('total_amount'), 0, ',', '.') }}</div>
                            <div class="text-sm text-gray-500">Total Belanja</div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="space-y-3">
                        <a href="{{ route('admin.users.edit', $user) }}" class="btn-action btn-edit w-full">
                            <i class="fas fa-edit"></i>
                            Edit Profil
                        </a>
                        
                        <form action="{{ route('admin.users.toggleStatus', $user) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn-action {{ $user->is_active ? 'btn-toggle-inactive' : 'btn-toggle-active' }} w-full">
                                <i class="fas {{ $user->is_active ? 'fa-ban' : 'fa-check' }}"></i>
                                {{ $user->is_active ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}
                            </button>
                        </form>

                        @if($user->id !== auth()->id())
                            <form action="{{ route('admin.users.destroy', $user) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Yakin ingin menghapus user {{ $user->name }}? Semua data terkait akan dihapus!')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-delete w-full">
                                    <i class="fas fa-trash"></i>
                                    Hapus Akun
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- User Details & Activity -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Contact Information -->
            <div class="info-card">
                <div class="info-card-header bg-gradient-to-r from-indigo-500 to-purple-600 text-white">
                    <i class="fas fa-address-card"></i>
                    Informasi Kontak
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-100 to-blue-200 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-envelope text-blue-600"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Email</p>
                                <p class="font-semibold text-gray-800">{{ $user->email }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-green-100 to-green-200 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-phone text-green-600"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Nomor Telepon</p>
                                <p class="font-semibold text-gray-800">{{ $user->phone ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4 md:col-span-2">
                            <div class="w-10 h-10 bg-gradient-to-br from-orange-100 to-orange-200 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-map-marker-alt text-orange-600"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Alamat</p>
                                <p class="font-semibold text-gray-800">{{ $user->address ?? '-' }}</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-100 to-purple-200 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-calendar text-purple-600"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Terdaftar</p>
                                <p class="font-semibold text-gray-800">{{ $user->created_at->format('d F Y, H:i') }} WIB</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 bg-gradient-to-br from-indigo-100 to-indigo-200 rounded-lg flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-clock text-indigo-600"></i>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Terakhir Update</p>
                                <p class="font-semibold text-gray-800">{{ $user->updated_at->format('d F Y, H:i') }} WIB</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Account Statistics -->
            <div class="info-card">
                <div class="info-card-header bg-gradient-to-r from-cyan-500 to-blue-600 text-white">
                    <i class="fas fa-chart-bar"></i>
                    Statistik Akun
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="stat-box border-l-4 border-l-green-500">
                            <div class="text-3xl font-bold text-green-600 mb-1">{{ $user->orders->where('status', 'completed')->count() }}</div>
                            <div class="text-sm text-gray-500">Pesanan Selesai</div>
                        </div>
                        <div class="stat-box border-l-4 border-l-amber-500">
                            <div class="text-3xl font-bold text-amber-600 mb-1">{{ $user->orders->where('status', 'pending')->count() }}</div>
                            <div class="text-sm text-gray-500">Pesanan Pending</div>
                        </div>
                        <div class="stat-box border-l-4 border-l-blue-500">
                            <div class="text-3xl font-bold text-blue-600 mb-1">{{ $user->orders->sum(function($order) { return $order->orderItems->sum('quantity'); }) }}</div>
                            <div class="text-sm text-gray-500">Total Item Dibeli</div>
                        </div>
                        <div class="stat-box border-l-4 border-l-red-500">
                            <div class="text-3xl font-bold text-red-600 mb-1">{{ $user->orders->where('status', 'cancelled')->count() }}</div>
                            <div class="text-sm text-gray-500">Pesanan Dibatalkan</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order History -->
            <div class="info-card">
                <div class="info-card-header bg-gradient-to-r from-emerald-500 to-green-600 text-white">
                    <i class="fas fa-shopping-cart"></i>
                    Riwayat Pesanan ({{ $user->orders->count() }} Order)
                </div>
                <div class="p-6 max-h-96 overflow-y-auto">
                    @forelse($user->orders as $order)
                        <div class="order-item">
                            <div class="flex flex-col sm:flex-row justify-between items-start gap-3 mb-3">
                                <div>
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-indigo-600 hover:text-indigo-800 font-semibold text-lg transition-colors">
                                        Order #{{ $order->order_number }}
                                    </a>
                                    <p class="text-sm text-gray-500 flex items-center gap-2 mt-1">
                                        <i class="fas fa-calendar"></i>
                                        {{ $order->created_at->format('d M Y, H:i') }}
                                    </p>
                                </div>
                                <div class="text-right">
                                    @if($order->status === 'pending')
                                        <span class="status-badge bg-amber-100 text-amber-700">
                                            <i class="fas fa-clock"></i> Pending
                                        </span>
                                    @elseif($order->status === 'processing')
                                        <span class="status-badge bg-blue-100 text-blue-700">
                                            <i class="fas fa-cog fa-spin"></i> Processing
                                        </span>
                                    @elseif($order->status === 'shipped')
                                        <span class="status-badge bg-purple-100 text-purple-700">
                                            <i class="fas fa-truck"></i> Shipped
                                        </span>
                                    @elseif($order->status === 'completed')
                                        <span class="status-badge bg-green-100 text-green-700">
                                            <i class="fas fa-check-circle"></i> Completed
                                        </span>
                                    @else
                                        <span class="status-badge bg-red-100 text-red-700">
                                            <i class="fas fa-times-circle"></i> Cancelled
                                        </span>
                                    @endif
                                    <div class="mt-2 font-bold text-green-600">
                                        Rp {{ number_format($order->total_amount, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>

                            <!-- Order Items -->
                            <div class="bg-gray-50 rounded-lg p-3">
                                <p class="text-xs text-gray-500 mb-2 font-semibold">Items:</p>
                                @foreach($order->orderItems as $item)
                                    <div class="flex items-center gap-2 text-sm text-gray-700 mb-1">
                                        <i class="fas fa-book text-indigo-400"></i>
                                        <span>{{ $item->book->title ?? 'Book Deleted' }}</span>
                                        <span class="text-gray-400">({{ $item->quantity }}x)</span>
                                    </div>
                                @endforeach
                            </div>

                            @if($order->shipping_address)
                                <div class="mt-3 flex items-center gap-2 text-sm text-gray-500">
                                    <i class="fas fa-map-marker-alt text-orange-400"></i>
                                    {{ Str::limit($order->shipping_address, 60) }}
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="text-center py-12">
                            <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mx-auto mb-4">
                                <i class="fas fa-shopping-cart text-gray-400 text-3xl"></i>
                            </div>
                            <h4 class="text-lg font-semibold text-gray-600 mb-2">Belum Ada Pesanan</h4>
                            <p class="text-gray-500">User ini belum pernah melakukan pemesanan</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
