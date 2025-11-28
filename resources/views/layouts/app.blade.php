<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Litersmedia - Platform Media Literasi')</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Cdefs%3E%3ClinearGradient id='bg' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' style='stop-color:%23d97706;stop-opacity:1'/%3E%3Cstop offset='100%25' style='stop-color:%2392400e;stop-opacity:1'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='100' height='100' rx='20' fill='url(%23bg)'/%3E%3Ccircle cx='50' cy='28' r='10' fill='white'/%3E%3Cpath d='M 30 45 Q 30 38 35 38 L 65 38 Q 70 38 70 45 L 70 60 Q 70 62 68 64 L 52 64 L 52 68 Q 52 68 50 68 Q 48 68 48 68 L 48 64 L 32 64 Q 30 62 30 60 Z' fill='white'/%3E%3Cpath d='M 35 42 Q 35 40 37 40 L 48 40 L 48 60 L 35 60 Q 33 60 33 58 L 33 44 Q 33 42 35 42 Z' fill='%23d97706'/%3E%3Cpath d='M 52 40 L 63 40 Q 65 40 65 42 L 65 58 Q 65 60 63 60 L 52 60 Z' fill='%23d97706'/%3E%3Ccircle cx='35' cy='78' r='3' fill='white'/%3E%3Ccircle cx='50' cy='78' r='3' fill='white'/%3E%3Ccircle cx='65' cy='78' r='3' fill='white'/%3E%3C/svg%3E">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .animate-fade-in {
            animation: fade-in 1s ease-out;
        }
        .line-clamp-2 {
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
    </style>
</head>
<body class="bg-gradient-to-br from-amber-50 via-white to-amber-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-md border-b-2 border-amber-700">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <a href="{{ route('home') }}" class="flex items-center space-x-3 hover:opacity-80 transition">
                    <div class="relative w-12 h-12 bg-gradient-to-br from-amber-500 via-amber-600 to-amber-800 rounded-xl flex items-center justify-center shadow-lg overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-tr from-yellow-300/20 to-transparent"></div>
                        <div class="relative flex flex-col items-center">
                            <i class="fas fa-book-reader text-white text-lg mb-0.5"></i>
                            <div class="flex space-x-0.5">
                                <div class="w-0.5 h-0.5 bg-white rounded-full"></div>
                                <div class="w-0.5 h-0.5 bg-white rounded-full"></div>
                                <div class="w-0.5 h-0.5 bg-white rounded-full"></div>
                            </div>
                        </div>
                    </div>
                    <span class="text-2xl font-bold">
                        <span class="text-amber-700">Liters</span><span class="text-amber-900">media</span>
                    </span>
                </a>
                
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('home') }}" class="text-gray-700 hover:text-amber-800 font-medium transition">Home</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-amber-800 font-medium transition">About Us</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-amber-800 font-medium transition">Contact</a>
                    
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-amber-800 font-medium transition">
                                <i class="fas fa-cog mr-1"></i> Admin Panel
                            </a>
                        @endif
                        <a href="{{ route('orders.index') }}" class="text-gray-700 hover:text-amber-800 font-medium transition">
                            <i class="fas fa-shopping-bag mr-1"></i> Pesanan Saya
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-700 hover:text-amber-800 font-medium transition">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-amber-800 font-medium transition">Login</a>
                        <a href="{{ route('register') }}" class="bg-amber-800 hover:bg-amber-900 text-white px-4 py-2 rounded-lg font-medium transition">Register</a>
                    @endauth
                    
                    <a href="{{ route('cart.index') }}" class="relative text-gray-700 hover:text-amber-800 transition">
                        <i class="fas fa-shopping-cart text-2xl"></i>
                        @php
                            $cartCount = session('cart') ? count(session('cart')) : 0;
                        @endphp
                        @if($cartCount > 0)
                            <span class="absolute -top-2 -right-2 bg-amber-700 text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobileMenuBtn" class="md:hidden text-gray-700">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden md:hidden pb-4">
                <a href="{{ route('home') }}" class="block py-2 text-gray-700 hover:text-amber-800 font-medium">Home</a>
                <a href="{{ route('about') }}" class="block py-2 text-gray-700 hover:text-amber-800 font-medium">About Us</a>
                <a href="{{ route('contact') }}" class="block py-2 text-gray-700 hover:text-amber-800 font-medium">Contact</a>
                <a href="{{ route('cart.index') }}" class="block py-2 text-gray-700 hover:text-amber-800 font-medium">
                    <i class="fas fa-shopping-cart mr-2"></i>Keranjang ({{ $cartCount }})
                </a>
                @auth
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="block py-2 text-gray-700 hover:text-amber-800 font-medium">Admin Panel</a>
                    @endif
                    <a href="{{ route('orders.index') }}" class="block py-2 text-gray-700 hover:text-amber-800 font-medium">Pesanan Saya</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block py-2 text-gray-700 hover:text-amber-800 font-medium w-full text-left">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="block py-2 text-gray-700 hover:text-amber-800 font-medium">Login</a>
                    <a href="{{ route('register') }}" class="block py-2 text-gray-700 hover:text-amber-800 font-medium">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="container mx-auto px-4 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="container mx-auto px-4 mt-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-amber-900 via-amber-800 to-amber-900 text-white mt-12">
        <div class="container mx-auto px-4 py-12">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div>
                    <h3 class="text-2xl font-bold mb-4 flex items-center">
                        <i class="fas fa-book-reader mr-2"></i>
                        <span><span class="text-amber-300">Liters</span>media</span>
                    </h3>
                    <p class="text-amber-100 mb-4">Platform media literasi terpercaya dengan koleksi buku lengkap dan konten edukatif berkualitas.</p>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Link Cepat</h3>
                    <ul class="space-y-2 text-amber-100">
                        <li><a href="{{ route('home') }}" class="hover:text-white transition"><i class="fas fa-angle-right mr-2"></i>Home</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-white transition"><i class="fas fa-angle-right mr-2"></i>About Us</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-white transition"><i class="fas fa-angle-right mr-2"></i>Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h3 class="text-xl font-bold mb-4">Hubungi Kami</h3>
                    <ul class="space-y-2 text-amber-100">
                        <li><i class="fas fa-envelope mr-2"></i>info@litersmedia.com</li>
                        <li><i class="fas fa-phone mr-2"></i>+62 812-3456-7890</li>
                        <li><i class="fas fa-map-marker-alt mr-2"></i>Jakarta, Indonesia</li>
                    </ul>
                </div>
            </div>
            <div class="border-t border-amber-700 mt-8 pt-6 text-center text-amber-100">
                <p>&copy; {{ date('Y') }} Litersmedia. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        document.getElementById('mobileMenuBtn').addEventListener('click', function() {
            document.getElementById('mobileMenu').classList.toggle('hidden');
        });
    </script>
</body>
</html>
