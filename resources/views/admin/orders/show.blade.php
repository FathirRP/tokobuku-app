@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan #' . $order->id)

@section('content')
<!-- Header with Back Button -->
<div class="flex items-center gap-4 mb-8">
    <a href="{{ route('admin.orders.index') }}" class="group inline-flex items-center gap-2 px-4 py-2 bg-white text-gray-700 rounded-xl shadow-md hover:shadow-lg border border-gray-200 transition-all duration-300">
        <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
        <span class="font-medium">Kembali</span>
    </a>
    <div class="flex-1">
        <div class="flex items-center gap-3">
            <span class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-indigo-50 to-purple-50 text-indigo-700 rounded-xl text-lg font-bold border border-indigo-200">
                <i class="fas fa-hashtag text-indigo-400"></i>
                Order {{ $order->id }}
            </span>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Order Details -->
    <div class="lg:col-span-2 space-y-8">
        <!-- Order Items -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-violet-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-shopping-bag text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Item Pesanan</h3>
                        <p class="text-sm text-gray-500">{{ $order->orderItems->count() }} item</p>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @foreach($order->orderItems as $item)
                    <div class="group flex items-center gap-4 p-4 bg-gradient-to-r from-gray-50 to-slate-50 rounded-2xl border border-gray-100 hover:border-indigo-200 hover:shadow-md transition-all duration-300">
                        @if($item->book->image)
                            <div class="relative">
                                <img src="{{ asset('storage/' . $item->book->image) }}" alt="{{ $item->book->title }}" class="w-16 h-20 object-cover rounded-xl shadow-md">
                                <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-indigo-500 text-white text-xs font-bold rounded-full flex items-center justify-center shadow-lg">
                                    {{ $item->quantity }}
                                </div>
                            </div>
                        @else
                            <div class="relative">
                                <div class="w-16 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-book text-gray-400 text-xl"></i>
                                </div>
                                <div class="absolute -bottom-1 -right-1 w-6 h-6 bg-indigo-500 text-white text-xs font-bold rounded-full flex items-center justify-center shadow-lg">
                                    {{ $item->quantity }}
                                </div>
                            </div>
                        @endif
                        <div class="flex-1">
                            <h4 class="font-bold text-gray-900 group-hover:text-indigo-600 transition-colors">{{ $item->book->title }}</h4>
                            <div class="flex items-center gap-2 mt-1">
                                <span class="inline-flex items-center gap-1 px-2 py-0.5 bg-emerald-100 text-emerald-700 rounded-full text-xs font-medium">
                                    <i class="fas fa-folder text-emerald-500"></i>
                                    {{ $item->book->category->name }}
                                </span>
                            </div>
                            <p class="text-sm text-gray-600 mt-2">
                                <span class="font-medium">Rp {{ number_format($item->price, 0, ',', '.') }}</span>
                                <span class="text-gray-400 mx-1">×</span>
                                <span class="font-medium">{{ $item->quantity }}</span>
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <!-- Total -->
                <div class="mt-6 pt-6 border-t border-gray-200">
                    <div class="flex items-center justify-between p-4 bg-gradient-to-r from-indigo-50 to-purple-50 rounded-2xl border border-indigo-200">
                        <div>
                            <span class="text-gray-600 font-medium">Total Pembayaran</span>
                        </div>
                        <span class="text-2xl font-bold bg-gradient-to-r from-indigo-600 to-purple-600 bg-clip-text text-transparent">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Proof -->
        @if($order->payment_proof)
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-receipt text-white"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-800">Bukti Pembayaran</h3>
                        <p class="text-sm text-gray-500">QRIS Payment Proof</p>
                    </div>
                </div>
            </div>
            <div class="p-6">
                <div class="relative group">
                    <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Pembayaran" class="w-full max-w-md rounded-2xl border-2 border-gray-200 shadow-lg group-hover:shadow-xl transition-shadow">
                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 rounded-2xl flex items-center justify-center transition-opacity">
                        <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-white text-gray-800 rounded-xl font-semibold hover:bg-gray-100 transition-colors">
                            <i class="fas fa-expand"></i>
                            Lihat Full
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="space-y-8">
        <!-- Customer Info -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-pink-500 to-rose-600 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-user text-white"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Informasi Pelanggan</h3>
                </div>
            </div>
            <div class="p-6 space-y-4">
                <div class="flex items-center gap-4 p-4 bg-gradient-to-r from-gray-50 to-slate-50 rounded-xl">
                    <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg">
                        {{ strtoupper(substr($order->user->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="font-bold text-gray-900">{{ $order->user->name }}</p>
                        <p class="text-sm text-gray-500">Customer</p>
                    </div>
                </div>
                
                <div class="space-y-3">
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                        <i class="fas fa-envelope text-gray-400 w-5"></i>
                        <span class="text-sm text-gray-700">{{ $order->user->email }}</span>
                    </div>
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-xl">
                        <i class="fas fa-phone text-gray-400 w-5"></i>
                        <span class="text-sm text-gray-700">{{ $order->user->phone ?? '-' }}</span>
                    </div>
                    <div class="flex items-start gap-3 p-3 bg-gray-50 rounded-xl">
                        <i class="fas fa-map-marker-alt text-gray-400 w-5 mt-0.5"></i>
                        <span class="text-sm text-gray-700">{{ $order->user->address ?? '-' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Status -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-amber-600 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-clipboard-list text-white"></i>
                    </div>
                    <h3 class="text-lg font-bold text-gray-800">Status Pesanan</h3>
                </div>
            </div>
            <div class="p-6">
                @php
                    $statusColors = [
                        'pending' => 'from-yellow-400 to-amber-500 shadow-yellow-500/30',
                        'processing' => 'from-blue-400 to-indigo-500 shadow-blue-500/30',
                        'shipped' => 'from-purple-400 to-violet-500 shadow-purple-500/30',
                        'completed' => 'from-green-400 to-emerald-500 shadow-green-500/30',
                        'cancelled' => 'from-red-400 to-rose-500 shadow-red-500/30',
                    ];
                    $statusLabels = [
                        'pending' => 'Pending',
                        'processing' => 'Diproses',
                        'shipped' => 'Dikirim',
                        'completed' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                    ];
                    $statusIcons = [
                        'pending' => 'fa-clock',
                        'processing' => 'fa-spinner fa-spin',
                        'shipped' => 'fa-truck',
                        'completed' => 'fa-check-circle',
                        'cancelled' => 'fa-times-circle',
                    ];
                @endphp
                
                <div class="mb-6">
                    <div class="inline-flex items-center gap-3 px-5 py-3 bg-gradient-to-r {{ $statusColors[$order->status] ?? 'from-gray-400 to-gray-500' }} text-white rounded-2xl font-bold shadow-lg {{ $statusColors[$order->status] ?? '' }}">
                        <i class="fas {{ $statusIcons[$order->status] ?? 'fa-question' }} text-xl"></i>
                        <span class="text-lg">{{ $statusLabels[$order->status] ?? $order->status }}</span>
                    </div>
                </div>

                <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PATCH')
                    
                    <div>
                        <label for="status" class="block text-sm font-bold text-gray-700 mb-2">
                            <i class="fas fa-edit mr-2"></i>Update Status
                        </label>
                        <select name="status" id="status" class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 transition-all bg-gray-50 font-medium">
                            <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                            <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>🔄 Diproses</option>
                            <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>🚚 Dikirim</option>
                            <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>✅ Selesai</option>
                            <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>❌ Dibatalkan</option>
                        </select>
                    </div>
                    
                    <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white px-6 py-3 rounded-xl font-bold shadow-lg shadow-indigo-500/30 hover:shadow-xl transition-all duration-300 btn-shine">
                        <i class="fas fa-save"></i>
                        <span>Update Status</span>
                    </button>
                </form>

                <div class="mt-6 pt-6 border-t border-gray-200 space-y-2 text-sm">
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-calendar-plus text-gray-400 w-5"></i>
                        <span class="font-medium">Dibuat:</span>
                        <span>{{ $order->created_at->format('d M Y H:i') }}</span>
                    </div>
                    <div class="flex items-center gap-2 text-gray-600">
                        <i class="fas fa-calendar-check text-gray-400 w-5"></i>
                        <span class="font-medium">Update:</span>
                        <span>{{ $order->updated_at->format('d M Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
