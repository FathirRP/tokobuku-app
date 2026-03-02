@extends('layouts.admin')

@section('title', 'Kelola Pesanan')
@section('page-title', 'Kelola Pesanan')

@section('content')
<!-- Header Section -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <div>
        <p class="text-gray-500 mt-1">Kelola dan pantau semua pesanan pelanggan</p>
    </div>
    <div class="flex items-center gap-3">
        <span class="inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-orange-50 to-amber-50 text-orange-700 rounded-xl text-sm font-semibold border border-orange-200">
            <span class="w-2 h-2 bg-orange-500 rounded-full animate-pulse"></span>
            {{ $orders->where('status', 'pending')->count() }} Pesanan Pending
        </span>
    </div>
</div>

<!-- Orders Table Card -->
<div class="bg-white rounded-2xl shadow-lg overflow-hidden">
    <!-- Card Header -->
    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-orange-500 to-amber-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-shopping-cart text-white"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Daftar Pesanan</h3>
                    <p class="text-sm text-gray-500">{{ $orders->total() }} pesanan total</p>
                </div>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">No Order</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Pelanggan</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Total</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($orders as $order)
                <tr class="table-row-hover group">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-gradient-to-r from-indigo-50 to-purple-50 text-indigo-700 rounded-lg text-sm font-bold border border-indigo-200">
                            <i class="fas fa-hashtag text-indigo-400"></i>
                            {{ $order->id }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center text-white font-bold shadow-lg">
                                {{ strtoupper(substr($order->user->name, 0, 1)) }}
                            </div>
                            <div>
                                <div class="text-sm font-bold text-gray-900">{{ $order->user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $order->user->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-bold text-gray-900">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @php
                            $statusStyles = [
                                'pending' => 'from-yellow-50 to-amber-50 text-yellow-700 border-yellow-200 bg-yellow-500',
                                'processing' => 'from-blue-50 to-indigo-50 text-blue-700 border-blue-200 bg-blue-500',
                                'shipped' => 'from-purple-50 to-violet-50 text-purple-700 border-purple-200 bg-purple-500',
                                'completed' => 'from-green-50 to-emerald-50 text-green-700 border-green-200 bg-green-500',
                                'cancelled' => 'from-red-50 to-rose-50 text-red-700 border-red-200 bg-red-500',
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
                                'processing' => 'fa-spinner',
                                'shipped' => 'fa-truck',
                                'completed' => 'fa-check-circle',
                                'cancelled' => 'fa-times-circle',
                            ];
                            $style = $statusStyles[$order->status] ?? 'from-gray-50 to-slate-50 text-gray-700 border-gray-200 bg-gray-500';
                            $parts = explode(' ', $style);
                            $dotColor = end($parts);
                        @endphp
                        <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-gradient-to-r {{ implode(' ', array_slice(explode(' ', $style), 0, -1)) }} rounded-full text-xs font-bold border">
                            <span class="w-2 h-2 {{ $dotColor }} rounded-full {{ $order->status === 'pending' ? 'animate-pulse' : '' }}"></span>
                            <i class="fas {{ $statusIcons[$order->status] ?? 'fa-question' }} text-current"></i>
                            {{ $statusLabels[$order->status] ?? $order->status }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fas fa-calendar text-gray-400"></i>
                            <div>
                                <div class="font-medium">{{ $order->created_at->format('d M Y') }}</div>
                                <div class="text-xs text-gray-400">{{ $order->created_at->format('H:i') }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <a href="{{ route('admin.orders.show', $order) }}" class="group/btn inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-700 rounded-xl text-sm font-semibold hover:from-blue-100 hover:to-indigo-100 border border-blue-200 transition-all duration-300 hover:shadow-md">
                            <i class="fas fa-eye group-hover/btn:scale-110 transition-transform"></i>
                            <span>Detail</span>
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-shopping-bag text-4xl text-gray-400"></i>
                            </div>
                            <p class="text-gray-500 font-medium">Belum ada pesanan</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection
