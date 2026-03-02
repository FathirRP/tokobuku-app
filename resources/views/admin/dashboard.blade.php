@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
<!-- Welcome Banner -->
<div class="relative overflow-hidden bg-gradient-to-r from-indigo-600 via-purple-600 to-indigo-800 rounded-3xl shadow-2xl mb-8 p-8">
    <div class="absolute inset-0 overflow-hidden">
        <div class="absolute -top-20 -right-20 w-60 h-60 bg-white/10 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-20 -left-20 w-60 h-60 bg-amber-500/20 rounded-full blur-3xl"></div>
        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-96 h-96 bg-white/5 rounded-full blur-3xl"></div>
    </div>
    <div class="relative z-10 flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-bold text-white mb-2">Selamat Datang, {{ auth()->user()->name }}! 👋</h1>
            <p class="text-indigo-200 text-lg">Kelola toko buku Litersmedia Anda dengan mudah melalui panel admin ini.</p>
        </div>
        <div class="hidden lg:block">
            <div class="relative">
                <div class="w-32 h-32 bg-white/10 rounded-3xl flex items-center justify-center backdrop-blur-sm border border-white/20">
                    <i class="fas fa-chart-line text-5xl text-white/80"></i>
                </div>
                <div class="absolute -bottom-2 -right-2 w-10 h-10 bg-amber-400 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-arrow-up text-white"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Books -->
    <div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden hover-lift">
        <div class="absolute inset-0 bg-gradient-to-br from-blue-500/10 to-blue-600/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        <div class="relative p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-14 h-14 bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-blue-500/30 group-hover:scale-110 transition-transform duration-500">
                    <i class="fas fa-book text-2xl text-white"></i>
                </div>
                <div class="flex items-center text-sm text-green-600 font-medium">
                    <i class="fas fa-arrow-up mr-1"></i>
                    <span>12%</span>
                </div>
            </div>
            <p class="text-sm font-medium text-gray-500 mb-1">Total Buku</p>
            <p class="text-4xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">{{ $totalBooks }}</p>
            <div class="mt-4 h-1 w-full bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-blue-500 to-blue-600 rounded-full" style="width: 75%"></div>
            </div>
        </div>
    </div>

    <!-- Total Categories -->
    <div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden hover-lift">
        <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 to-emerald-600/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        <div class="relative p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl flex items-center justify-center shadow-lg shadow-emerald-500/30 group-hover:scale-110 transition-transform duration-500">
                    <i class="fas fa-folder text-2xl text-white"></i>
                </div>
                <div class="flex items-center text-sm text-green-600 font-medium">
                    <i class="fas fa-check mr-1"></i>
                    <span>Aktif</span>
                </div>
            </div>
            <p class="text-sm font-medium text-gray-500 mb-1">Total Kategori</p>
            <p class="text-4xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">{{ $totalCategories }}</p>
            <div class="mt-4 h-1 w-full bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-full" style="width: 100%"></div>
            </div>
        </div>
    </div>

    <!-- Total Users -->
    <div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden hover-lift">
        <div class="absolute inset-0 bg-gradient-to-br from-purple-500/10 to-purple-600/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        <div class="relative p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-14 h-14 bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl flex items-center justify-center shadow-lg shadow-purple-500/30 group-hover:scale-110 transition-transform duration-500">
                    <i class="fas fa-users text-2xl text-white"></i>
                </div>
                <div class="flex items-center text-sm text-green-600 font-medium">
                    <i class="fas fa-arrow-up mr-1"></i>
                    <span>8%</span>
                </div>
            </div>
            <p class="text-sm font-medium text-gray-500 mb-1">Total User</p>
            <p class="text-4xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">{{ $totalUsers }}</p>
            <div class="mt-4 h-1 w-full bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-purple-500 to-purple-600 rounded-full" style="width: 60%"></div>
            </div>
        </div>
    </div>

    <!-- Total Orders -->
    <div class="group relative bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden hover-lift">
        <div class="absolute inset-0 bg-gradient-to-br from-orange-500/10 to-orange-600/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
        <div class="relative p-6">
            <div class="flex items-center justify-between mb-4">
                <div class="w-14 h-14 bg-gradient-to-br from-orange-500 to-orange-600 rounded-2xl flex items-center justify-center shadow-lg shadow-orange-500/30 group-hover:scale-110 transition-transform duration-500">
                    <i class="fas fa-shopping-cart text-2xl text-white"></i>
                </div>
                @if($pendingOrders > 0)
                <div class="flex items-center text-sm text-orange-600 font-medium bg-orange-100 px-2 py-1 rounded-full">
                    <span class="w-2 h-2 bg-orange-500 rounded-full mr-2 animate-pulse"></span>
                    {{ $pendingOrders }} pending
                </div>
                @endif
            </div>
            <p class="text-sm font-medium text-gray-500 mb-1">Total Pesanan</p>
            <p class="text-4xl font-bold bg-gradient-to-r from-gray-800 to-gray-600 bg-clip-text text-transparent">{{ $totalOrders }}</p>
            <div class="mt-4 h-1 w-full bg-gray-100 rounded-full overflow-hidden">
                <div class="h-full bg-gradient-to-r from-orange-500 to-orange-600 rounded-full" style="width: 85%"></div>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Quick Actions -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-bolt text-white"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Quick Actions</h3>
                    <p class="text-sm text-gray-500">Akses cepat ke fitur utama</p>
                </div>
            </div>
        </div>
        <div class="p-6 space-y-4">
            <a href="{{ route('admin.books.create') }}" class="group flex items-center gap-4 p-4 bg-gradient-to-r from-blue-50 to-indigo-50 hover:from-blue-100 hover:to-indigo-100 rounded-2xl transition-all duration-300 border border-blue-100 hover:border-blue-200 hover:shadow-lg">
                <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/30 group-hover:scale-110 transition-transform">
                    <i class="fas fa-plus text-white text-lg"></i>
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-gray-800 group-hover:text-blue-700 transition-colors">Tambah Buku Baru</p>
                    <p class="text-sm text-gray-500">Masukkan koleksi buku baru ke katalog</p>
                </div>
                <i class="fas fa-chevron-right text-gray-400 group-hover:text-blue-500 group-hover:translate-x-1 transition-all"></i>
            </a>
            
            <a href="{{ route('admin.categories.create') }}" class="group flex items-center gap-4 p-4 bg-gradient-to-r from-emerald-50 to-green-50 hover:from-emerald-100 hover:to-green-100 rounded-2xl transition-all duration-300 border border-emerald-100 hover:border-emerald-200 hover:shadow-lg">
                <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-500/30 group-hover:scale-110 transition-transform">
                    <i class="fas fa-folder-plus text-white text-lg"></i>
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-gray-800 group-hover:text-emerald-700 transition-colors">Tambah Kategori</p>
                    <p class="text-sm text-gray-500">Buat kategori baru untuk organisasi</p>
                </div>
                <i class="fas fa-chevron-right text-gray-400 group-hover:text-emerald-500 group-hover:translate-x-1 transition-all"></i>
            </a>
            
            <a href="{{ route('admin.orders.index') }}" class="group flex items-center gap-4 p-4 bg-gradient-to-r from-orange-50 to-amber-50 hover:from-orange-100 hover:to-amber-100 rounded-2xl transition-all duration-300 border border-orange-100 hover:border-orange-200 hover:shadow-lg relative">
                @if($pendingOrders > 0)
                <span class="absolute -top-2 -right-2 w-6 h-6 bg-red-500 text-white text-xs font-bold rounded-full flex items-center justify-center shadow-lg animate-bounce">
                    {{ $pendingOrders }}
                </span>
                @endif
                <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-amber-600 rounded-xl flex items-center justify-center shadow-lg shadow-orange-500/30 group-hover:scale-110 transition-transform">
                    <i class="fas fa-eye text-white text-lg"></i>
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-gray-800 group-hover:text-orange-700 transition-colors">Lihat Pesanan</p>
                    <p class="text-sm text-gray-500">Kelola semua pesanan pelanggan</p>
                </div>
                <i class="fas fa-chevron-right text-gray-400 group-hover:text-orange-500 group-hover:translate-x-1 transition-all"></i>
            </a>
            
            <a href="{{ route('admin.users.index') }}" class="group flex items-center gap-4 p-4 bg-gradient-to-r from-purple-50 to-pink-50 hover:from-purple-100 hover:to-pink-100 rounded-2xl transition-all duration-300 border border-purple-100 hover:border-purple-200 hover:shadow-lg">
                <div class="w-12 h-12 bg-gradient-to-br from-purple-500 to-pink-600 rounded-xl flex items-center justify-center shadow-lg shadow-purple-500/30 group-hover:scale-110 transition-transform">
                    <i class="fas fa-users-cog text-white text-lg"></i>
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-gray-800 group-hover:text-purple-700 transition-colors">Kelola User</p>
                    <p class="text-sm text-gray-500">Manajemen akun pengguna sistem</p>
                </div>
                <i class="fas fa-chevron-right text-gray-400 group-hover:text-purple-500 group-hover:translate-x-1 transition-all"></i>
            </a>
        </div>
    </div>

    <!-- Information & Alerts -->
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-cyan-500 to-blue-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-info-circle text-white"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Informasi & Notifikasi</h3>
                    <p class="text-sm text-gray-500">Update terbaru sistem Anda</p>
                </div>
            </div>
        </div>
        <div class="p-6 space-y-4">
            <!-- Welcome Info -->
            <div class="flex items-start gap-4 p-4 bg-gradient-to-r from-indigo-50 to-blue-50 rounded-2xl border border-indigo-100">
                <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-blue-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg">
                    <i class="fas fa-hand-sparkles text-white text-lg"></i>
                </div>
                <div>
                    <p class="font-semibold text-gray-800 mb-1">Selamat Datang, Admin!</p>
                    <p class="text-sm text-gray-600 leading-relaxed">Kelola toko buku Anda dengan mudah melalui panel admin ini. Pantau penjualan, kelola produk, dan tingkatkan bisnis Anda.</p>
                </div>
            </div>
            
            @if($pendingOrders > 0)
            <!-- Pending Orders Alert -->
            <div class="flex items-start gap-4 p-4 bg-gradient-to-r from-orange-50 to-amber-50 rounded-2xl border border-orange-200 animate-pulse-slow">
                <div class="w-12 h-12 bg-gradient-to-br from-orange-500 to-amber-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg relative">
                    <i class="fas fa-exclamation-triangle text-white text-lg"></i>
                    <span class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 rounded-full animate-ping"></span>
                </div>
                <div>
                    <p class="font-semibold text-orange-800 mb-1">⚠️ Pesanan Pending</p>
                    <p class="text-sm text-orange-700 leading-relaxed">Ada <span class="font-bold text-orange-900">{{ $pendingOrders }} pesanan</span> yang menunggu konfirmasi. Segera proses untuk kepuasan pelanggan!</p>
                    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center gap-2 mt-3 text-sm font-semibold text-orange-700 hover:text-orange-900 transition-colors">
                        Lihat Pesanan <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            @else
            <!-- All Clear -->
            <div class="flex items-start gap-4 p-4 bg-gradient-to-r from-green-50 to-emerald-50 rounded-2xl border border-green-200">
                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-emerald-600 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg">
                    <i class="fas fa-check-circle text-white text-lg"></i>
                </div>
                <div>
                    <p class="font-semibold text-green-800 mb-1">✅ Semua Beres!</p>
                    <p class="text-sm text-green-700 leading-relaxed">Tidak ada pesanan pending. Semua pesanan sudah diproses dengan baik.</p>
                </div>
            </div>
            @endif
            
            <!-- System Status -->
            <div class="flex items-start gap-4 p-4 bg-gradient-to-r from-gray-50 to-slate-50 rounded-2xl border border-gray-200">
                <div class="w-12 h-12 bg-gradient-to-br from-gray-600 to-slate-700 rounded-xl flex items-center justify-center flex-shrink-0 shadow-lg">
                    <i class="fas fa-server text-white text-lg"></i>
                </div>
                <div class="flex-1">
                    <p class="font-semibold text-gray-800 mb-2">Status Sistem</p>
                    <div class="flex flex-wrap gap-2">
                        <span class="inline-flex items-center px-3 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">
                            <span class="w-2 h-2 bg-green-500 rounded-full mr-2"></span>
                            Server Online
                        </span>
                        <span class="inline-flex items-center px-3 py-1 text-xs font-medium bg-blue-100 text-blue-800 rounded-full">
                            <span class="w-2 h-2 bg-blue-500 rounded-full mr-2"></span>
                            Database OK
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
