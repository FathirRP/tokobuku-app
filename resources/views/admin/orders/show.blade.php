@extends('layouts.admin')

@section('title', 'Detail Pesanan')
@section('page-title', 'Detail Pesanan #' . $order->id)

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Order Details -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Order Items -->
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Item Pesanan</h3>
            </div>
            <div class="p-6">
                <div class="space-y-4">
                    @foreach($order->orderItems as $item)
                    <div class="flex items-center space-x-4 p-4 bg-gray-50 rounded-lg">
                        @if($item->book->image)
                            <img src="{{ asset('storage/' . $item->book->image) }}" alt="{{ $item->book->title }}" class="w-16 h-20 object-cover rounded">
                        @else
                            <div class="w-16 h-20 bg-gray-200 rounded flex items-center justify-center">
                                <i class="fas fa-book text-gray-400"></i>
                            </div>
                        @endif
                        <div class="flex-1">
                            <h4 class="font-medium text-gray-900">{{ $item->book->title }}</h4>
                            <p class="text-sm text-gray-600">{{ $item->book->category->name }}</p>
                            <p class="text-sm text-gray-900 mt-1">
                                Rp {{ number_format($item->price, 0, ',', '.') }} × {{ $item->quantity }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="font-semibold text-gray-900">
                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="mt-6 pt-6 border-t">
                    <div class="flex justify-between text-lg font-semibold">
                        <span>Total:</span>
                        <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Proof -->
        @if($order->payment_proof)
        <div class="bg-white rounded-lg shadow">
            <div class="p-6 border-b">
                <h3 class="text-lg font-semibold text-gray-800">Bukti Pembayaran</h3>
            </div>
            <div class="p-6">
                <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Pembayaran" class="w-full max-w-md rounded-lg border">
            </div>
        </div>
        @endif
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <!-- Customer Info -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Pelanggan</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-sm text-gray-600">Nama</p>
                    <p class="font-medium text-gray-900">{{ $order->user->name }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Email</p>
                    <p class="font-medium text-gray-900">{{ $order->user->email }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Telepon</p>
                    <p class="font-medium text-gray-900">{{ $order->user->phone ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Alamat</p>
                    <p class="font-medium text-gray-900">{{ $order->user->address ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- Order Status -->
        <div class="bg-white rounded-lg shadow p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">Status Pesanan</h3>
            
            @php
                $statusColors = [
                    'pending' => 'bg-yellow-100 text-yellow-800',
                    'processing' => 'bg-blue-100 text-blue-800',
                    'shipped' => 'bg-purple-100 text-purple-800',
                    'completed' => 'bg-green-100 text-green-800',
                    'cancelled' => 'bg-red-100 text-red-800',
                ];
                $statusLabels = [
                    'pending' => 'Pending',
                    'processing' => 'Diproses',
                    'shipped' => 'Dikirim',
                    'completed' => 'Selesai',
                    'cancelled' => 'Dibatalkan',
                ];
            @endphp
            
            <div class="mb-4">
                <span class="px-3 py-2 text-sm rounded-full {{ $statusColors[$order->status] ?? 'bg-gray-100 text-gray-800' }}">
                    {{ $statusLabels[$order->status] ?? $order->status }}
                </span>
            </div>

            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST">
                @csrf
                @method('PATCH')
                
                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Update Status</label>
                <select name="status" id="status" class="w-full px-4 py-2 border border-gray-300 rounded-lg mb-3">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Diproses</option>
                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>Dikirim</option>
                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Selesai</option>
                    <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
                
                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg">
                    <i class="fas fa-save mr-2"></i> Update Status
                </button>
            </form>

            <div class="mt-4 pt-4 border-t text-sm text-gray-600">
                <p><strong>Dibuat:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
                <p><strong>Terakhir Update:</strong> {{ $order->updated_at->format('d M Y H:i') }}</p>
            </div>
        </div>

        <a href="{{ route('admin.orders.index') }}" class="block bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-lg text-center">
            <i class="fas fa-arrow-left mr-2"></i> Kembali
        </a>
    </div>
</div>
@endsection
