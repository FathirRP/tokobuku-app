@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Books -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Total Buku</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalBooks }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-book text-2xl text-blue-600"></i>
            </div>
        </div>
    </div>

    <!-- Total Categories -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Total Kategori</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalCategories }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-folder text-2xl text-green-600"></i>
            </div>
        </div>
    </div>

    <!-- Total Users -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Total User</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalUsers }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-users text-2xl text-purple-600"></i>
            </div>
        </div>
    </div>

    <!-- Total Orders -->
    <div class="bg-white rounded-lg shadow p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-600">Total Pesanan</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalOrders }}</p>
                <p class="text-xs text-orange-600 mt-1">{{ $pendingOrders }} pending</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                <i class="fas fa-shopping-cart text-2xl text-orange-600"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Quick Actions -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Quick Actions</h3>
        <div class="space-y-3">
            <a href="{{ route('admin.books.create') }}" class="block p-4 bg-blue-50 hover:bg-blue-100 rounded-lg transition">
                <i class="fas fa-plus-circle text-blue-600 mr-2"></i> Tambah Buku Baru
            </a>
            <a href="{{ route('admin.categories.create') }}" class="block p-4 bg-green-50 hover:bg-green-100 rounded-lg transition">
                <i class="fas fa-plus-circle text-green-600 mr-2"></i> Tambah Kategori Baru
            </a>
            <a href="{{ route('admin.orders.index') }}" class="block p-4 bg-orange-50 hover:bg-orange-100 rounded-lg transition">
                <i class="fas fa-eye text-orange-600 mr-2"></i> Lihat Pesanan
            </a>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="bg-white rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi</h3>
        <div class="space-y-4">
            <div class="flex items-start">
                <div class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-info-circle text-indigo-600"></i>
                </div>
                <div>
                    <p class="font-medium text-gray-800">Selamat Datang, Admin!</p>
                    <p class="text-sm text-gray-600">Kelola toko buku Anda dengan mudah melalui panel admin ini.</p>
                </div>
            </div>
            
            @if($pendingOrders > 0)
            <div class="flex items-start">
                <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center mr-3">
                    <i class="fas fa-exclamation-triangle text-orange-600"></i>
                </div>
                <div>
                    <p class="font-medium text-gray-800">Pesanan Pending</p>
                    <p class="text-sm text-gray-600">Ada {{ $pendingOrders }} pesanan yang menunggu konfirmasi.</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
