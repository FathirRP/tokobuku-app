<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Panel') - Litersmedia</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Cdefs%3E%3ClinearGradient id='bg' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' style='stop-color:%23d97706;stop-opacity:1'/%3E%3Cstop offset='100%25' style='stop-color:%2392400e;stop-opacity:1'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='100' height='100' rx='20' fill='url(%23bg)'/%3E%3Ccircle cx='50' cy='28' r='10' fill='white'/%3E%3Cpath d='M 30 45 Q 30 38 35 38 L 65 38 Q 70 38 70 45 L 70 60 Q 70 62 68 64 L 52 64 L 52 68 Q 52 68 50 68 Q 48 68 48 68 L 48 64 L 32 64 Q 30 62 30 60 Z' fill='white'/%3E%3Cpath d='M 35 42 Q 35 40 37 40 L 48 40 L 48 60 L 35 60 Q 33 60 33 58 L 33 44 Q 33 42 35 42 Z' fill='%23d97706'/%3E%3Cpath d='M 52 40 L 63 40 Q 65 40 65 42 L 65 58 Q 65 60 63 60 L 52 60 Z' fill='%23d97706'/%3E%3Ccircle cx='35' cy='78' r='3' fill='white'/%3E%3Ccircle cx='50' cy='78' r='3' fill='white'/%3E%3Ccircle cx='65' cy='78' r='3' fill='white'/%3E%3C/svg%3E">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        .border-left-primary { border-left: 4px solid #4e73df !important; }
        .border-left-success { border-left: 4px solid #1cc88a !important; }
        .border-left-info { border-left: 4px solid #36b9cc !important; }
        .border-left-warning { border-left: 4px solid #f6c23e !important; }
        
        /* Custom Admin Styles */
        .admin-sidebar {
            background: linear-gradient(180deg, #1e1b4b 0%, #312e81 50%, #3730a3 100%);
        }
        
        .sidebar-link {
            position: relative;
            transition: all 0.3s ease;
        }
        
        .sidebar-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, rgba(255,255,255,0.2) 0%, transparent 100%);
            transition: width 0.3s ease;
        }
        
        .sidebar-link:hover::before,
        .sidebar-link.active::before {
            width: 100%;
        }
        
        .sidebar-link.active {
            background: linear-gradient(90deg, rgba(99, 102, 241, 0.5) 0%, transparent 100%);
            border-left: 4px solid #fbbf24;
        }
        
        .sidebar-link:hover {
            transform: translateX(5px);
        }
        
        /* Icon container - force square shape */
        .nav-icon-box {
            width: 48px !important;
            height: 48px !important;
            min-width: 48px !important;
            min-height: 48px !important;
            max-width: 48px !important;
            max-height: 48px !important;
            aspect-ratio: 1/1 !important;
            flex-shrink: 0 !important;
        }
        
        .sidebar-link:hover .nav-icon-box {
            transform: scale(1.1) rotate(3deg);
        }
        
        /* Glassmorphism effect */
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        /* Gradient animations */
        @keyframes gradient-shift {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }
        
        .animate-gradient {
            background-size: 200% 200%;
            animation: gradient-shift 3s ease infinite;
        }
        
        /* Hover card effect */
        .hover-lift {
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }
        
        /* Pulse animation for notifications */
        @keyframes pulse-ring {
            0% { transform: scale(0.8); opacity: 1; }
            100% { transform: scale(2); opacity: 0; }
        }
        
        .pulse-ring::before {
            content: '';
            position: absolute;
            inset: 0;
            border-radius: 9999px;
            background: inherit;
            animation: pulse-ring 1.5s cubic-bezier(0.4, 0, 0.6, 1) infinite;
        }
        
        /* Table row animation */
        .table-row-hover {
            transition: all 0.2s ease;
        }
        
        .table-row-hover:hover {
            background: linear-gradient(90deg, #fef3c7 0%, transparent 100%);
            transform: scale(1.01);
        }
        
        /* Button shine effect */
        .btn-shine {
            position: relative;
            overflow: hidden;
        }
        
        .btn-shine::after {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(
                to right,
                transparent 0%,
                rgba(255,255,255,0.3) 50%,
                transparent 100%
            );
            transform: rotate(45deg) translateX(-100%);
            transition: transform 0.6s;
        }
        
        .btn-shine:hover::after {
            transform: rotate(45deg) translateX(100%);
        }
        
        /* Scrollbar styling */
        .custom-scrollbar::-webkit-scrollbar {
            width: 6px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 3px;
        }
        
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: rgba(255,255,255,0.5);
        }
        
        /* Stats card glow */
        .stats-glow-blue { box-shadow: 0 0 30px rgba(59, 130, 246, 0.3); }
        .stats-glow-green { box-shadow: 0 0 30px rgba(34, 197, 94, 0.3); }
        .stats-glow-purple { box-shadow: 0 0 30px rgba(168, 85, 247, 0.3); }
        .stats-glow-orange { box-shadow: 0 0 30px rgba(249, 115, 22, 0.3); }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-100 via-gray-100 to-slate-200 min-h-screen">
    <div class="min-h-screen flex">
        <!-- Enhanced Sidebar -->
        <aside class="w-72 admin-sidebar text-white flex-shrink-0 shadow-2xl relative overflow-hidden">
            <!-- Background decoration -->
            <div class="absolute inset-0 overflow-hidden">
                <div class="absolute -top-20 -left-20 w-40 h-40 bg-indigo-500/20 rounded-full blur-3xl"></div>
                <div class="absolute top-1/2 -right-20 w-60 h-60 bg-purple-500/20 rounded-full blur-3xl"></div>
                <div class="absolute -bottom-20 left-1/2 w-40 h-40 bg-amber-500/20 rounded-full blur-3xl"></div>
            </div>
            
            <div class="relative z-10 h-full flex flex-col custom-scrollbar overflow-y-auto">
                <!-- Logo Section -->
                <div class="p-6 border-b border-white/10">
                    <div class="flex items-center gap-4">
                        <div class="relative">
                            <div class="w-12 h-12 bg-gradient-to-br from-amber-400 to-amber-600 rounded-xl flex items-center justify-center shadow-lg shadow-amber-500/30">
                                <i class="fas fa-book-open text-white text-xl"></i>
                            </div>
                            <div class="absolute -bottom-1 -right-1 w-4 h-4 bg-green-500 rounded-full border-2 border-indigo-900"></div>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold bg-gradient-to-r from-white to-amber-200 bg-clip-text text-transparent">Admin Panel</h1>
                            <p class="text-xs text-indigo-300 font-medium">Litersmedia</p>
                        </div>
                    </div>
                </div>
                
                <nav class="flex-1 py-6 px-4">
                    <!-- Dashboard -->
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-link group flex items-center gap-4 py-3 px-4 rounded-2xl mb-3 transition-all duration-300 {{ request()->routeIs('admin.dashboard') ? 'active bg-gradient-to-r from-white/15 to-white/5 shadow-lg' : 'hover:bg-white/10' }}">
                        <div class="nav-icon-box rounded-xl bg-gradient-to-br from-blue-400 via-blue-500 to-indigo-600 flex items-center justify-center shadow-xl shadow-blue-500/40 transition-all duration-300">
                            <i class="fas fa-gauge-high text-white text-xl"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <span class="font-semibold text-white block truncate">Dashboard</span>
                            <span class="text-xs text-indigo-300/70 truncate block">Ringkasan Statistik</span>
                        </div>
                        @if(request()->routeIs('admin.dashboard'))
                            <span class="w-3 h-3 bg-gradient-to-r from-amber-400 to-orange-500 rounded-full animate-pulse shadow-lg shadow-amber-500/50 flex-shrink-0"></span>
                        @endif
                    </a>
                    
                    <!-- Katalog Section -->
                    <div class="mt-8 mb-4">
                        <p class="px-4 text-xs font-bold text-indigo-300/80 uppercase tracking-[0.2em] flex items-center gap-3">
                            <span class="w-8 h-[2px] bg-gradient-to-r from-indigo-400 via-purple-400 to-transparent rounded-full"></span>
                            Katalog
                        </p>
                    </div>
                    <a href="{{ route('admin.categories.index') }}" class="sidebar-link group flex items-center gap-4 py-3 px-4 rounded-2xl mb-3 transition-all duration-300 {{ request()->routeIs('admin.categories.*') ? 'active bg-gradient-to-r from-white/15 to-white/5 shadow-lg' : 'hover:bg-white/10' }}">
                        <div class="nav-icon-box rounded-xl bg-gradient-to-br from-emerald-400 via-green-500 to-teal-600 flex items-center justify-center shadow-xl shadow-emerald-500/40 transition-all duration-300">
                            <i class="fas fa-layer-group text-white text-xl"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <span class="font-semibold text-white block truncate">Kategori</span>
                            <span class="text-xs text-indigo-300/70 truncate block">Kelola Kategori Buku</span>
                        </div>
                        @if(request()->routeIs('admin.categories.*'))
                            <span class="w-3 h-3 bg-gradient-to-r from-emerald-400 to-green-500 rounded-full animate-pulse shadow-lg shadow-emerald-500/50 flex-shrink-0"></span>
                        @endif
                    </a>
                    <a href="{{ route('admin.books.index') }}" class="sidebar-link group flex items-center gap-4 py-3 px-4 rounded-2xl mb-3 transition-all duration-300 {{ request()->routeIs('admin.books.*') ? 'active bg-gradient-to-r from-white/15 to-white/5 shadow-lg' : 'hover:bg-white/10' }}">
                        <div class="nav-icon-box rounded-xl bg-gradient-to-br from-violet-400 via-purple-500 to-fuchsia-600 flex items-center justify-center shadow-xl shadow-violet-500/40 transition-all duration-300">
                            <i class="fas fa-book-open text-white text-xl"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <span class="font-semibold text-white block truncate">Buku</span>
                            <span class="text-xs text-indigo-300/70 truncate block">Koleksi Perpustakaan</span>
                        </div>
                        @if(request()->routeIs('admin.books.*'))
                            <span class="w-3 h-3 bg-gradient-to-r from-violet-400 to-purple-500 rounded-full animate-pulse shadow-lg shadow-violet-500/50 flex-shrink-0"></span>
                        @endif
                    </a>
                    
                    <!-- Transaksi Section -->
                    <div class="mt-8 mb-4">
                        <p class="px-4 text-xs font-bold text-indigo-300/80 uppercase tracking-[0.2em] flex items-center gap-3">
                            <span class="w-8 h-[2px] bg-gradient-to-r from-indigo-400 via-purple-400 to-transparent rounded-full"></span>
                            Transaksi
                        </p>
                    </div>
                    <a href="{{ route('admin.orders.index') }}" class="sidebar-link group flex items-center gap-4 py-3 px-4 rounded-2xl mb-3 transition-all duration-300 {{ request()->routeIs('admin.orders.*') ? 'active bg-gradient-to-r from-white/15 to-white/5 shadow-lg' : 'hover:bg-white/10' }}">
                        <div class="nav-icon-box rounded-xl bg-gradient-to-br from-orange-400 via-amber-500 to-yellow-500 flex items-center justify-center shadow-xl shadow-orange-500/40 transition-all duration-300">
                            <i class="fas fa-receipt text-white text-xl"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <span class="font-semibold text-white block truncate">Pesanan</span>
                            <span class="text-xs text-indigo-300/70 truncate block">Manajemen Order</span>
                        </div>
                        @if(request()->routeIs('admin.orders.*'))
                            <span class="w-3 h-3 bg-gradient-to-r from-orange-400 to-amber-500 rounded-full animate-pulse shadow-lg shadow-orange-500/50 flex-shrink-0"></span>
                        @endif
                    </a>
                    
                    <!-- Pengguna Section -->
                    <div class="mt-8 mb-4">
                        <p class="px-4 text-xs font-bold text-indigo-300/80 uppercase tracking-[0.2em] flex items-center gap-3">
                            <span class="w-8 h-[2px] bg-gradient-to-r from-indigo-400 via-purple-400 to-transparent rounded-full"></span>
                            Pengguna
                        </p>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="sidebar-link group flex items-center gap-4 py-3 px-4 rounded-2xl mb-3 transition-all duration-300 {{ request()->routeIs('admin.users.*') ? 'active bg-gradient-to-r from-white/15 to-white/5 shadow-lg' : 'hover:bg-white/10' }}">
                        <div class="nav-icon-box rounded-xl bg-gradient-to-br from-pink-400 via-rose-500 to-red-500 flex items-center justify-center shadow-xl shadow-pink-500/40 transition-all duration-300">
                            <i class="fas fa-user-group text-white text-xl"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <span class="font-semibold text-white block truncate">Kelola User</span>
                            <span class="text-xs text-indigo-300/70 truncate block">Pengguna & Akses</span>
                        </div>
                        @if(request()->routeIs('admin.users.*'))
                            <span class="w-3 h-3 bg-gradient-to-r from-pink-400 to-rose-500 rounded-full animate-pulse shadow-lg shadow-pink-500/50 flex-shrink-0"></span>
                        @endif
                    </a>
                    <a href="{{ route('admin.messages.index') }}" class="sidebar-link group flex items-center gap-4 py-3 px-4 rounded-2xl mb-3 transition-all duration-300 {{ request()->routeIs('admin.messages.*') ? 'active bg-gradient-to-r from-white/15 to-white/5 shadow-lg' : 'hover:bg-white/10' }}">
                        <div class="nav-icon-box rounded-xl bg-gradient-to-br from-cyan-400 via-sky-500 to-blue-600 flex items-center justify-center shadow-xl shadow-cyan-500/40 transition-all duration-300">
                            <i class="fas fa-comments text-white text-xl"></i>
                        </div>
                        <div class="flex-1 min-w-0">
                            <span class="font-semibold text-white block truncate">Pesan</span>
                            <span class="text-xs text-indigo-300/70 truncate block">Inbox & Komunikasi</span>
                        </div>
                        @if(request()->routeIs('admin.messages.*'))
                            <span class="w-3 h-3 bg-gradient-to-r from-cyan-400 to-sky-500 rounded-full animate-pulse shadow-lg shadow-cyan-500/50 flex-shrink-0"></span>
                        @endif
                    </a>
                </nav>
                
                <!-- Bottom Section -->
                <div class="p-4 border-t border-white/10">
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-3 py-3 px-4 rounded-xl hover:bg-red-500/20 transition-all duration-300 group">
                            <span class="w-10 h-10 rounded-lg bg-red-500/20 group-hover:bg-red-500 flex items-center justify-center transition-colors">
                                <i class="fas fa-sign-out-alt text-red-400 group-hover:text-white"></i>
                            </span>
                            <span class="font-medium text-sm text-red-300 group-hover:text-red-200">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-h-screen">
            <!-- Enhanced Top Bar -->
            <header class="glass-card shadow-lg sticky top-0 z-40">
                <div class="px-8 py-4 flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                        <p class="text-sm text-gray-500 mt-1">
                            <i class="fas fa-calendar-alt mr-2"></i>{{ now()->format('l, d F Y') }}
                        </p>
                    </div>
                    <div class="flex items-center space-x-4">
                        <!-- Quick Actions -->
                        <div class="hidden md:flex items-center gap-2">
                            <a href="{{ route('admin.books.create') }}" class="p-2 hover:bg-gray-100 rounded-lg transition-colors" title="Tambah Buku">
                                <i class="fas fa-plus text-gray-600"></i>
                            </a>
                            <a href="{{ route('admin.messages.index') }}" class="p-2 hover:bg-gray-100 rounded-lg transition-colors relative" title="Pesan">
                                <i class="fas fa-bell text-gray-600"></i>
                                <span class="absolute top-0 right-0 w-2 h-2 bg-red-500 rounded-full"></span>
                            </a>
                        </div>
                        
                        <div class="w-px h-8 bg-gray-200"></div>
                        
                        <!-- User Profile Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" @click.outside="open = false" 
                                class="flex items-center gap-3 bg-gradient-to-r from-gray-50 to-gray-100 hover:from-indigo-50 hover:to-purple-50 rounded-2xl px-4 py-2 transition-all duration-300 border border-transparent hover:border-indigo-200 hover:shadow-lg hover:shadow-indigo-500/10 focus:outline-none focus:ring-2 focus:ring-indigo-500/50 group">
                                <div class="text-right hidden sm:block">
                                    <p class="text-sm font-semibold text-gray-800 group-hover:text-indigo-700 transition-colors">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500 group-hover:text-indigo-500 transition-colors">Administrator</p>
                                </div>
                                <div class="relative">
                                    <div class="w-11 h-11 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center text-white font-bold shadow-lg shadow-indigo-500/30 group-hover:scale-105 transition-transform">
                                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                    </div>
                                    <div class="absolute -bottom-0.5 -right-0.5 w-3.5 h-3.5 bg-green-500 rounded-full border-2 border-white"></div>
                                </div>
                                <i class="fas fa-chevron-down text-gray-400 text-xs transition-transform duration-300" :class="{ 'rotate-180': open }"></i>
                            </button>
                            
                            <!-- Dropdown Menu -->
                            <div x-show="open" 
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95 -translate-y-2"
                                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100 scale-100"
                                x-transition:leave-end="opacity-0 scale-95"
                                class="absolute right-0 mt-3 w-72 bg-white rounded-2xl shadow-2xl shadow-gray-200/50 border border-gray-100 overflow-hidden z-50"
                                style="display: none;">
                                
                                <!-- Profile Header in Dropdown -->
                                <div class="bg-gradient-to-br from-indigo-500 via-purple-600 to-indigo-700 px-5 py-4 relative overflow-hidden">
                                    <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\"30\" height=\"30\" viewBox=\"0 0 30 30\" fill=\"none\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cpath d=\"M1.22676 0C1.91374 0 2.45351 0.539773 2.45351 1.22676C2.45351 1.91374 1.91374 2.45351 1.22676 2.45351C0.539773 2.45351 0 1.91374 0 1.22676C0 0.539773 0.539773 0 1.22676 0Z\" fill=\"rgba(255,255,255,0.1)\"%3E%3C/path%3E%3C/svg%3E')] opacity-50"></div>
                                    <div class="relative flex items-center gap-4">
                                        <div class="w-14 h-14 bg-gradient-to-br from-amber-400 to-orange-500 rounded-xl flex items-center justify-center text-2xl font-bold text-white shadow-lg">
                                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="font-bold text-white truncate">{{ auth()->user()->name }}</p>
                                            <p class="text-indigo-200 text-sm truncate">{{ auth()->user()->email }}</p>
                                            <span class="inline-flex items-center gap-1 mt-1 px-2 py-0.5 bg-amber-500/20 border border-amber-400/30 rounded-full text-amber-200 text-xs font-medium">
                                                <i class="fas fa-shield-halved text-[10px]"></i>
                                                Super Admin
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Menu Items -->
                                <div class="py-2">
                                    <a href="{{ route('admin.profile.index') }}" class="flex items-center gap-3 px-5 py-3 hover:bg-gradient-to-r hover:from-indigo-50 hover:to-purple-50 transition-all group">
                                        <div class="w-9 h-9 bg-gradient-to-br from-indigo-100 to-indigo-200 rounded-lg flex items-center justify-center text-indigo-600 group-hover:scale-110 transition-transform">
                                            <i class="fas fa-user"></i>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800 text-sm">Profil Saya</p>
                                            <p class="text-xs text-gray-500">Lihat & edit profil</p>
                                        </div>
                                    </a>
                                    
                                    <a href="{{ route('admin.profile.index') }}#password" class="flex items-center gap-3 px-5 py-3 hover:bg-gradient-to-r hover:from-amber-50 hover:to-orange-50 transition-all group">
                                        <div class="w-9 h-9 bg-gradient-to-br from-amber-100 to-amber-200 rounded-lg flex items-center justify-center text-amber-600 group-hover:scale-110 transition-transform">
                                            <i class="fas fa-lock"></i>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800 text-sm">Keamanan</p>
                                            <p class="text-xs text-gray-500">Ubah password</p>
                                        </div>
                                    </a>
                                    
                                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-5 py-3 hover:bg-gradient-to-r hover:from-emerald-50 hover:to-green-50 transition-all group">
                                        <div class="w-9 h-9 bg-gradient-to-br from-emerald-100 to-emerald-200 rounded-lg flex items-center justify-center text-emerald-600 group-hover:scale-110 transition-transform">
                                            <i class="fas fa-gauge-high"></i>
                                        </div>
                                        <div>
                                            <p class="font-semibold text-gray-800 text-sm">Dashboard</p>
                                            <p class="text-xs text-gray-500">Statistik & laporan</p>
                                        </div>
                                    </a>
                                </div>
                                
                                <!-- Divider -->
                                <div class="border-t border-gray-100 my-1"></div>
                                
                                <!-- Logout -->
                                <div class="py-2 px-3">
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="w-full flex items-center gap-3 px-3 py-3 rounded-xl bg-gradient-to-r from-red-50 to-rose-50 hover:from-red-100 hover:to-rose-100 border border-red-100 transition-all group">
                                            <div class="w-9 h-9 bg-gradient-to-br from-red-500 to-rose-600 rounded-lg flex items-center justify-center text-white group-hover:scale-110 transition-transform shadow-lg shadow-red-500/30">
                                                <i class="fas fa-sign-out-alt"></i>
                                            </div>
                                            <div class="text-left">
                                                <p class="font-semibold text-red-700 text-sm">Logout</p>
                                                <p class="text-xs text-red-500">Keluar dari sistem</p>
                                            </div>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto p-8">
                <!-- Flash Messages with Animation -->
                @if(session('success'))
                    <div class="mb-6 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 text-green-800 px-6 py-4 rounded-2xl relative flex items-center gap-4 shadow-lg shadow-green-500/10 animate-fade-in" role="alert">
                        <div class="w-12 h-12 bg-green-500 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-check text-white text-xl"></i>
                        </div>
                        <div>
                            <p class="font-semibold">Berhasil!</p>
                            <p class="text-sm text-green-600">{{ session('success') }}</p>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 bg-gradient-to-r from-red-50 to-rose-50 border border-red-200 text-red-800 px-6 py-4 rounded-2xl relative flex items-center gap-4 shadow-lg shadow-red-500/10 animate-fade-in" role="alert">
                        <div class="w-12 h-12 bg-red-500 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-times text-white text-xl"></i>
                        </div>
                        <div>
                            <p class="font-semibold">Error!</p>
                            <p class="text-sm text-red-600">{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 bg-gradient-to-r from-red-50 to-rose-50 border border-red-200 text-red-800 px-6 py-4 rounded-2xl relative flex items-start gap-4 shadow-lg shadow-red-500/10 animate-fade-in" role="alert">
                        <div class="w-12 h-12 bg-red-500 rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="fas fa-exclamation-triangle text-white text-xl"></i>
                        </div>
                        <div>
                            <p class="font-semibold mb-2">Terdapat kesalahan:</p>
                            <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>
            
            <!-- Footer -->
            <footer class="glass-card border-t px-8 py-4">
                <div class="flex flex-col sm:flex-row justify-between items-center gap-2">
                    <p class="text-sm text-gray-500">
                        © {{ date('Y') }} <span class="font-semibold text-indigo-600">Litersmedia</span>. All rights reserved.
                    </p>
                    <p class="text-sm text-gray-400">
                        Made with <i class="fas fa-heart text-red-500 mx-1"></i> for Book Lovers
                    </p>
                </div>
            </footer>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
