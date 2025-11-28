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
    </style>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-indigo-800 text-white flex-shrink-0">
            <div class="p-6">
                <h1 class="text-2xl font-bold">Admin Panel</h1>
                <p class="text-sm text-indigo-200">Litersmedia</p>
            </div>
            
            <nav class="mt-6">
                <a href="{{ route('admin.dashboard') }}" class="block py-3 px-6 hover:bg-indigo-700 {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-700 border-l-4 border-white' : '' }}">
                    <i class="fas fa-dashboard mr-2"></i> Dashboard
                </a>
                
                <div class="mt-4">
                    <p class="px-6 text-xs font-semibold text-indigo-300 uppercase tracking-wider">Katalog</p>
                    <a href="{{ route('admin.categories.index') }}" class="block py-3 px-6 hover:bg-indigo-700 {{ request()->routeIs('admin.categories.*') ? 'bg-indigo-700 border-l-4 border-white' : '' }}">
                        <i class="fas fa-folder mr-2"></i> Kategori
                    </a>
                    <a href="{{ route('admin.books.index') }}" class="block py-3 px-6 hover:bg-indigo-700 {{ request()->routeIs('admin.books.*') ? 'bg-indigo-700 border-l-4 border-white' : '' }}">
                        <i class="fas fa-book mr-2"></i> Buku
                    </a>
                </div>
                
                <div class="mt-4">
                    <p class="px-6 text-xs font-semibold text-indigo-300 uppercase tracking-wider">Transaksi</p>
                    <a href="{{ route('admin.orders.index') }}" class="block py-3 px-6 hover:bg-indigo-700 {{ request()->routeIs('admin.orders.*') ? 'bg-indigo-700 border-l-4 border-white' : '' }}">
                        <i class="fas fa-shopping-cart mr-2"></i> Pesanan
                    </a>
                </div>
                
                <div class="mt-4">
                    <p class="px-6 text-xs font-semibold text-indigo-300 uppercase tracking-wider">Pengguna</p>
                    <a href="{{ route('admin.users.index') }}" class="block py-3 px-6 hover:bg-indigo-700 {{ request()->routeIs('admin.users.*') ? 'bg-indigo-700 border-l-4 border-white' : '' }}">
                        <i class="fas fa-users mr-2"></i> Kelola User
                    </a>
                    <a href="{{ route('admin.messages.index') }}" class="block py-3 px-6 hover:bg-indigo-700 {{ request()->routeIs('admin.messages.*') ? 'bg-indigo-700 border-l-4 border-white' : '' }}">
                        <i class="fas fa-envelope mr-2"></i> Pesan
                    </a>
                </div>
                
                <div class="mt-4 border-t border-indigo-700 pt-4">
                    <form method="POST" action="{{ route('logout') }}" class="block">
                        @csrf
                        <button type="submit" class="w-full text-left py-3 px-6 hover:bg-indigo-700">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm">
                <div class="px-8 py-4 flex justify-between items-center">
                    <h2 class="text-2xl font-semibold text-gray-800">@yield('page-title', 'Dashboard')</h2>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm text-gray-600">{{ auth()->user()->name }}</span>
                        <div class="w-10 h-10 bg-indigo-600 rounded-full flex items-center justify-center text-white font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-8">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                        <ul class="list-disc list-inside">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
