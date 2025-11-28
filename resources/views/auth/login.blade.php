<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - {{ config('app.name', 'Litersmedia') }}</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Cdefs%3E%3ClinearGradient id='bg' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' style='stop-color:%23d97706;stop-opacity:1'/%3E%3Cstop offset='100%25' style='stop-color:%2392400e;stop-opacity:1'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='100' height='100' rx='20' fill='url(%23bg)'/%3E%3Ccircle cx='50' cy='28' r='10' fill='white'/%3E%3Cpath d='M 30 45 Q 30 38 35 38 L 65 38 Q 70 38 70 45 L 70 60 Q 70 62 68 64 L 52 64 L 52 68 Q 52 68 50 68 Q 48 68 48 68 L 48 64 L 32 64 Q 30 62 30 60 Z' fill='white'/%3E%3Cpath d='M 35 42 Q 35 40 37 40 L 48 40 L 48 60 L 35 60 Q 33 60 33 58 L 33 44 Q 33 42 35 42 Z' fill='%23d97706'/%3E%3Cpath d='M 52 40 L 63 40 Q 65 40 65 42 L 65 58 Q 65 60 63 60 L 52 60 Z' fill='%23d97706'/%3E%3Ccircle cx='35' cy='78' r='3' fill='white'/%3E%3Ccircle cx='50' cy='78' r='3' fill='white'/%3E%3Ccircle cx='65' cy='78' r='3' fill='white'/%3E%3C/svg%3E">
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 50%, #fbbf24 100%);
        }
        
        .role-card {
            transition: all 0.3s ease;
        }
        
        .role-card:hover {
            transform: translateY(-5px);
        }
        
        .role-card.selected {
            border-color: #b45309;
            box-shadow: 0 10px 30px rgba(180, 83, 9, 0.3);
        }
        
        .login-form {
            max-height: 0;
            opacity: 0;
            overflow: hidden;
            transition: all 0.5s ease;
        }
        
        .login-form.active {
            max-height: 600px;
            opacity: 1;
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen gradient-bg flex items-center justify-center p-4">
        <div class="w-full max-w-6xl">
            <!-- Header -->
            <div class="text-center mb-8">
                <a href="/" class="inline-flex items-center space-x-3 mb-4 hover:opacity-80 transition">
                    <div class="relative w-16 h-16 bg-gradient-to-br from-amber-500 via-amber-600 to-amber-800 rounded-2xl flex items-center justify-center shadow-lg overflow-hidden">
                        <div class="absolute inset-0 bg-gradient-to-tr from-yellow-300/20 to-transparent"></div>
                        <div class="relative flex flex-col items-center">
                            <i class="fas fa-book-reader text-white text-2xl mb-0.5"></i>
                            <div class="flex space-x-0.5">
                                <div class="w-1 h-1 bg-white rounded-full"></div>
                                <div class="w-1 h-1 bg-white rounded-full"></div>
                                <div class="w-1 h-1 bg-white rounded-full"></div>
                            </div>
                        </div>
                    </div>
                    <span class="text-4xl font-bold text-amber-900">
                        <span class="text-amber-700">Liters</span><span class="text-amber-900">media</span>
                    </span>
                </a>
                <h1 class="text-3xl font-bold text-amber-900 mb-2">Welcome Back!</h1>
                <p class="text-amber-700">Select your role to continue</p>
            </div>

            <!-- Role Selection Cards -->
            <div id="role-selection" class="grid md:grid-cols-2 gap-6 mb-6">
                <!-- Admin Card -->
                <div class="role-card bg-white rounded-2xl shadow-lg p-8 cursor-pointer border-4 border-transparent" 
                     onclick="selectRole('admin')">
                    <div class="text-center">
                        <div class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-indigo-500 to-indigo-700 rounded-2xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-user-shield text-white text-4xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-3">Admin Panel</h2>
                        <p class="text-gray-600 mb-6">Manage books, categories, orders, and customers</p>
                        <ul class="text-left space-y-2 text-gray-700">
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-indigo-600 mr-2"></i>
                                Full control dashboard
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-indigo-600 mr-2"></i>
                                Inventory management
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-indigo-600 mr-2"></i>
                                Order processing
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-indigo-600 mr-2"></i>
                                Customer support
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Customer Card -->
                <div class="role-card bg-white rounded-2xl shadow-lg p-8 cursor-pointer border-4 border-transparent" 
                     onclick="selectRole('customer')">
                    <div class="text-center">
                        <div class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-amber-500 to-amber-700 rounded-2xl flex items-center justify-center shadow-lg">
                            <i class="fas fa-shopping-bag text-white text-4xl"></i>
                        </div>
                        <h2 class="text-2xl font-bold text-gray-800 mb-3">Customer Panel</h2>
                        <p class="text-gray-600 mb-6">Browse books, place orders, and track shipments</p>
                        <ul class="text-left space-y-2 text-gray-700">
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-amber-600 mr-2"></i>
                                Browse book catalog
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-amber-600 mr-2"></i>
                                Shopping cart
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-amber-600 mr-2"></i>
                                Order tracking
                            </li>
                            <li class="flex items-center">
                                <i class="fas fa-check-circle text-amber-600 mr-2"></i>
                                Secure checkout
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Login Forms -->
            <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md mx-auto">
                <!-- Session Status -->
                <x-auth-session-status class="mb-4" :status="session('status')" />

                <!-- Admin Login Form -->
                <div id="admin-form" class="login-form">
                    <div class="flex items-center justify-center mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-indigo-500 to-indigo-700 rounded-xl flex items-center justify-center">
                            <i class="fas fa-user-shield text-white text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-2xl font-bold text-gray-800">Admin Login</h3>
                            <p class="text-gray-600 text-sm">Access admin dashboard</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="admin-email" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-envelope mr-2 text-indigo-600"></i>Email Address
                            </label>
                            <input id="admin-email" type="email" name="email" value="{{ old('email') }}" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" 
                                   placeholder="admin@tokobuku.com" required autofocus>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <label for="admin-password" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-lock mr-2 text-indigo-600"></i>Password
                            </label>
                            <input id="admin-password" type="password" name="password" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-transparent" 
                                   placeholder="••••••••" required>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-between mb-6">
                            <label class="flex items-center">
                                <input type="checkbox" name="remember" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                <span class="ml-2 text-sm text-gray-600">Remember me</span>
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm text-indigo-600 hover:text-indigo-800">
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-indigo-600 to-indigo-700 text-white font-semibold py-3 rounded-lg hover:from-indigo-700 hover:to-indigo-800 transition shadow-lg">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login as Admin
                        </button>
                    </form>

                    <button onclick="resetSelection()" class="w-full mt-4 text-gray-600 hover:text-gray-800 font-medium py-2">
                        <i class="fas fa-arrow-left mr-2"></i>Back to role selection
                    </button>
                </div>

                <!-- Customer Login Form -->
                <div id="customer-form" class="login-form">
                    <div class="flex items-center justify-center mb-6">
                        <div class="w-16 h-16 bg-gradient-to-br from-amber-500 to-amber-700 rounded-xl flex items-center justify-center">
                            <i class="fas fa-shopping-bag text-white text-2xl"></i>
                        </div>
                        <div class="ml-4">
                            <h3 class="text-2xl font-bold text-gray-800">Customer Login</h3>
                            <p class="text-gray-600 text-sm">Access your account</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('login') }}">
                        @csrf
                        
                        <div class="mb-4">
                            <label for="customer-email" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-envelope mr-2 text-amber-600"></i>Email Address
                            </label>
                            <input id="customer-email" type="email" name="email" value="{{ old('email') }}" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent" 
                                   placeholder="your@email.com" required autofocus>
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <label for="customer-password" class="block text-sm font-medium text-gray-700 mb-2">
                                <i class="fas fa-lock mr-2 text-amber-600"></i>Password
                            </label>
                            <input id="customer-password" type="password" name="password" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent" 
                                   placeholder="••••••••" required>
                            <x-input-error :messages="$errors->get('password')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-between mb-6">
                            <label class="flex items-center">
                                <input type="checkbox" name="remember" class="rounded border-gray-300 text-amber-600 shadow-sm focus:ring-amber-500">
                                <span class="ml-2 text-sm text-gray-600">Remember me</span>
                            </label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-sm text-amber-600 hover:text-amber-800">
                                    Forgot password?
                                </a>
                            @endif
                        </div>

                        <button type="submit" class="w-full bg-gradient-to-r from-amber-600 to-amber-700 text-white font-semibold py-3 rounded-lg hover:from-amber-700 hover:to-amber-800 transition shadow-lg">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login as Customer
                        </button>
                    </form>

                    <div class="mt-6 text-center">
                        <p class="text-gray-600 text-sm">Don't have an account?</p>
                        <a href="{{ route('register') }}" class="text-amber-600 hover:text-amber-800 font-semibold">
                            Register now <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>

                    <button onclick="resetSelection()" class="w-full mt-4 text-gray-600 hover:text-gray-800 font-medium py-2">
                        <i class="fas fa-arrow-left mr-2"></i>Back to role selection
                    </button>
                </div>

                <!-- Initial Message -->
                <div id="select-message" class="text-center py-8">
                    <i class="fas fa-hand-pointer text-6xl text-amber-600 mb-4"></i>
                    <p class="text-gray-600 text-lg">Please select your role above to continue</p>
                </div>
            </div>

            <!-- Footer Info -->
            <div class="text-center mt-8">
                <p class="text-amber-800 text-sm">
                    <i class="fas fa-info-circle mr-1"></i>
                    Demo Credentials: Admin (admin@tokobuku.com / admin123) | User (user@tokobuku.com / user123)
                </p>
            </div>
        </div>
    </div>

    <script>
        let selectedRole = null;

        function selectRole(role) {
            selectedRole = role;
            
            // Hide role selection cards
            document.getElementById('role-selection').style.display = 'none';
            
            // Hide select message
            document.getElementById('select-message').style.display = 'none';
            
            // Remove active class from all forms
            document.getElementById('admin-form').classList.remove('active');
            document.getElementById('customer-form').classList.remove('active');
            
            // Show selected form
            if (role === 'admin') {
                document.getElementById('admin-form').classList.add('active');
            } else {
                document.getElementById('customer-form').classList.add('active');
            }
        }

        function resetSelection() {
            selectedRole = null;
            
            // Show role selection cards
            document.getElementById('role-selection').style.display = 'grid';
            
            // Show select message
            document.getElementById('select-message').style.display = 'block';
            
            // Hide forms
            document.getElementById('admin-form').classList.remove('active');
            document.getElementById('customer-form').classList.remove('active');
        }
    </script>
</body>
</html>
