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
        
        /* CSS Variables for book-detail */
        :root {
            --amber-50: #fffbeb;
            --amber-100: #fef3c7;
            --amber-200: #fde68a;
            --amber-300: #fcd34d;
            --amber-400: #fbbf24;
            --amber-500: #f59e0b;
            --amber-600: #d97706;
            --amber-700: #b45309;
            --amber-800: #92400e;
            --amber-900: #78350f;
        }
    </style>
    @stack('styles')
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
                
                <div class="hidden md:flex items-center space-x-2">
                    <!-- Navigation Links -->
                    <a href="{{ route('home') }}" class="relative px-4 py-2 text-gray-700 font-medium transition-all duration-300 rounded-xl hover:text-amber-800 hover:bg-amber-50 group">
                        <span class="relative z-10">Home</span>
                        <span class="absolute bottom-1 left-1/2 w-0 h-0.5 bg-amber-600 transition-all duration-300 group-hover:w-3/4 group-hover:left-[12.5%] rounded-full"></span>
                    </a>
                    <a href="{{ route('about') }}" class="relative px-4 py-2 text-gray-700 font-medium transition-all duration-300 rounded-xl hover:text-amber-800 hover:bg-amber-50 group">
                        <span class="relative z-10">About Us</span>
                        <span class="absolute bottom-1 left-1/2 w-0 h-0.5 bg-amber-600 transition-all duration-300 group-hover:w-3/4 group-hover:left-[12.5%] rounded-full"></span>
                    </a>
                    <a href="{{ route('contact') }}" class="relative px-4 py-2 text-gray-700 font-medium transition-all duration-300 rounded-xl hover:text-amber-800 hover:bg-amber-50 group">
                        <span class="relative z-10">Contact</span>
                        <span class="absolute bottom-1 left-1/2 w-0 h-0.5 bg-amber-600 transition-all duration-300 group-hover:w-3/4 group-hover:left-[12.5%] rounded-full"></span>
                    </a>
                    
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="relative px-4 py-2 text-gray-700 font-medium transition-all duration-300 rounded-xl hover:text-amber-800 hover:bg-amber-50 group flex items-center gap-2">
                                <i class="fas fa-cog text-amber-600 group-hover:rotate-90 transition-transform duration-300"></i>
                                <span>Admin Panel</span>
                            </a>
                        @endif
                        <a href="{{ route('orders.index') }}" class="relative px-4 py-2 text-gray-700 font-medium transition-all duration-300 rounded-xl hover:text-amber-800 hover:bg-amber-50 group flex items-center gap-2">
                            <i class="fas fa-shopping-bag text-amber-600 group-hover:scale-110 transition-transform duration-300"></i>
                            <span>Pesanan Saya</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="relative px-4 py-2 text-gray-700 font-medium transition-all duration-300 rounded-xl hover:text-red-600 hover:bg-red-50 group flex items-center gap-2">
                                <i class="fas fa-sign-out-alt text-gray-400 group-hover:text-red-500 group-hover:translate-x-1 transition-all duration-300"></i>
                                <span>Logout</span>
                            </button>
                        </form>
                    @else
                        <!-- Divider -->
                        <div class="w-px h-6 bg-gray-200 mx-2"></div>
                        
                        <!-- Login Button -->
                        <a href="{{ route('login') }}" class="group relative px-5 py-2.5 text-amber-800 font-semibold transition-all duration-300 rounded-xl border-2 border-amber-200 hover:border-amber-400 hover:bg-amber-50 flex items-center gap-2 overflow-hidden">
                            <span class="absolute inset-0 bg-gradient-to-r from-amber-100 to-amber-50 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                            <i class="fas fa-sign-in-alt relative z-10 group-hover:translate-x-0.5 transition-transform duration-300"></i>
                            <span class="relative z-10">Login</span>
                        </a>
                        
                        <!-- Register Button -->
                        <a href="{{ route('register') }}" class="group relative px-6 py-2.5 bg-gradient-to-r from-amber-600 via-amber-700 to-amber-800 text-white font-semibold rounded-xl transition-all duration-300 shadow-lg hover:shadow-xl hover:shadow-amber-300/30 transform hover:-translate-y-0.5 flex items-center gap-2 overflow-hidden">
                            <span class="absolute inset-0 bg-gradient-to-r from-amber-700 via-amber-800 to-amber-900 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></span>
                            <i class="fas fa-user-plus relative z-10 group-hover:scale-110 transition-transform duration-300"></i>
                            <span class="relative z-10">Register</span>
                            <span class="absolute -top-1 -right-1 w-3 h-3 bg-green-400 rounded-full animate-pulse border-2 border-white"></span>
                        </a>
                    @endauth
                </div>

                <!-- Mobile Menu Button -->
                <button id="mobileMenuBtn" class="md:hidden text-gray-700">
                    <i class="fas fa-bars text-2xl"></i>
                </button>
            </div>

            <!-- Mobile Menu -->
            <div id="mobileMenu" class="hidden md:hidden pb-6 pt-2 border-t border-amber-100 mt-2">
                <div class="space-y-1">
                    <a href="{{ route('home') }}" class="flex items-center gap-3 py-3 px-4 text-gray-700 hover:text-amber-800 hover:bg-amber-50 font-medium rounded-xl transition-all duration-300">
                        <i class="fas fa-home text-amber-600 w-5"></i>
                        <span>Home</span>
                    </a>
                    <a href="{{ route('about') }}" class="flex items-center gap-3 py-3 px-4 text-gray-700 hover:text-amber-800 hover:bg-amber-50 font-medium rounded-xl transition-all duration-300">
                        <i class="fas fa-info-circle text-amber-600 w-5"></i>
                        <span>About Us</span>
                    </a>
                    <a href="{{ route('contact') }}" class="flex items-center gap-3 py-3 px-4 text-gray-700 hover:text-amber-800 hover:bg-amber-50 font-medium rounded-xl transition-all duration-300">
                        <i class="fas fa-envelope text-amber-600 w-5"></i>
                        <span>Contact</span>
                    </a>
                </div>
                
                @auth
                    <div class="border-t border-amber-100 my-3"></div>
                    <div class="space-y-1">
                        <a href="{{ route('cart.index') }}" class="flex items-center gap-3 py-3 px-4 text-gray-700 hover:text-amber-800 hover:bg-amber-50 font-medium rounded-xl transition-all duration-300">
                            <i class="fas fa-shopping-cart text-amber-600 w-5"></i>
                            <span>Keranjang</span>
                        </a>
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 py-3 px-4 text-gray-700 hover:text-amber-800 hover:bg-amber-50 font-medium rounded-xl transition-all duration-300">
                                <i class="fas fa-cog text-amber-600 w-5"></i>
                                <span>Admin Panel</span>
                            </a>
                        @endif
                        <a href="{{ route('orders.index') }}" class="flex items-center gap-3 py-3 px-4 text-gray-700 hover:text-amber-800 hover:bg-amber-50 font-medium rounded-xl transition-all duration-300">
                            <i class="fas fa-shopping-bag text-amber-600 w-5"></i>
                            <span>Pesanan Saya</span>
                        </a>
                    </div>
                    <div class="border-t border-amber-100 my-3"></div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="flex items-center gap-3 py-3 px-4 text-red-600 hover:bg-red-50 font-medium rounded-xl transition-all duration-300 w-full">
                            <i class="fas fa-sign-out-alt w-5"></i>
                            <span>Logout</span>
                        </button>
                    </form>
                @else
                    <div class="border-t border-amber-100 my-3"></div>
                    <div class="flex gap-3 px-4">
                        <a href="{{ route('login') }}" class="flex-1 flex items-center justify-center gap-2 py-3 text-amber-800 font-semibold border-2 border-amber-200 hover:border-amber-400 hover:bg-amber-50 rounded-xl transition-all duration-300">
                            <i class="fas fa-sign-in-alt"></i>
                            <span>Login</span>
                        </a>
                        <a href="{{ route('register') }}" class="flex-1 flex items-center justify-center gap-2 py-3 bg-gradient-to-r from-amber-600 to-amber-800 text-white font-semibold rounded-xl shadow-lg hover:shadow-xl transition-all duration-300">
                            <i class="fas fa-user-plus"></i>
                            <span>Register</span>
                        </a>
                    </div>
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
    @stack('scripts')
</body>
</html>
