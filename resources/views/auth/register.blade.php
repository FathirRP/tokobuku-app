<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Register - {{ config('app.name', 'Litersmedia') }}</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'%3E%3Cdefs%3E%3ClinearGradient id='bg' x1='0%25' y1='0%25' x2='100%25' y2='100%25'%3E%3Cstop offset='0%25' style='stop-color:%23d97706;stop-opacity:1'/%3E%3Cstop offset='100%25' style='stop-color:%2392400e;stop-opacity:1'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='100' height='100' rx='20' fill='url(%23bg)'/%3E%3Ccircle cx='50' cy='28' r='10' fill='white'/%3E%3Cpath d='M 30 45 Q 30 38 35 38 L 65 38 Q 70 38 70 45 L 70 60 Q 70 62 68 64 L 52 64 L 52 68 Q 52 68 50 68 Q 48 68 48 68 L 48 64 L 32 64 Q 30 62 30 60 Z' fill='white'/%3E%3Cpath d='M 35 42 Q 35 40 37 40 L 48 40 L 48 60 L 35 60 Q 33 60 33 58 L 33 44 Q 33 42 35 42 Z' fill='%23d97706'/%3E%3Cpath d='M 52 40 L 63 40 Q 65 40 65 42 L 65 58 Q 65 60 63 60 L 52 60 Z' fill='%23d97706'/%3E%3Ccircle cx='35' cy='78' r='3' fill='white'/%3E%3Ccircle cx='50' cy='78' r='3' fill='white'/%3E%3Ccircle cx='65' cy='78' r='3' fill='white'/%3E%3C/svg%3E">
    
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        .gradient-bg {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 50%, #fbbf24 100%);
        }
        
        .floating {
            animation: floating 3s ease-in-out infinite;
        }
        
        @keyframes floating {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-20px); }
        }
        
        .slide-in {
            animation: slideIn 0.6s ease-out;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-50px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .benefit-card {
            transition: all 0.3s ease;
        }

        .benefit-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(180, 83, 9, 0.2);
        }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen gradient-bg">
        <div class="flex flex-col lg:flex-row min-h-screen">
            <!-- Left Side - Benefits & Branding -->
            <div class="lg:w-1/2 p-8 lg:p-12 flex flex-col justify-center">
                <div class="max-w-xl mx-auto">
                    <!-- Logo & Brand -->
                    <a href="/" class="inline-flex items-center space-x-3 mb-8 hover:opacity-80 transition">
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

                    <div class="slide-in">
                        <h1 class="text-4xl lg:text-5xl font-bold text-amber-900 mb-4">
                            Join Our Book Community
                        </h1>
                        <p class="text-lg text-amber-800 mb-8">
                            Create an account and discover thousands of books waiting for you
                        </p>

                        <!-- Benefits List -->
                        <div class="space-y-4">
                            <div class="benefit-card bg-white/80 backdrop-blur rounded-xl p-4 flex items-start">
                                <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-amber-600 rounded-lg flex items-center justify-center flex-shrink-0 mr-4">
                                    <i class="fas fa-book text-white text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800 mb-1">Vast Collection</h3>
                                    <p class="text-gray-600 text-sm">Access thousands of books across all genres</p>
                                </div>
                            </div>

                            <div class="benefit-card bg-white/80 backdrop-blur rounded-xl p-4 flex items-start">
                                <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-amber-600 rounded-lg flex items-center justify-center flex-shrink-0 mr-4">
                                    <i class="fas fa-shopping-cart text-white text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800 mb-1">Easy Shopping</h3>
                                    <p class="text-gray-600 text-sm">Simple checkout process with secure payment</p>
                                </div>
                            </div>

                            <div class="benefit-card bg-white/80 backdrop-blur rounded-xl p-4 flex items-start">
                                <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-amber-600 rounded-lg flex items-center justify-center flex-shrink-0 mr-4">
                                    <i class="fas fa-truck text-white text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800 mb-1">Fast Delivery</h3>
                                    <p class="text-gray-600 text-sm">Quick shipping with real-time order tracking</p>
                                </div>
                            </div>

                            <div class="benefit-card bg-white/80 backdrop-blur rounded-xl p-4 flex items-start">
                                <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-amber-600 rounded-lg flex items-center justify-center flex-shrink-0 mr-4">
                                    <i class="fas fa-star text-white text-xl"></i>
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800 mb-1">Best Prices</h3>
                                    <p class="text-gray-600 text-sm">Competitive prices with regular special offers</p>
                                </div>
                            </div>
                        </div>

                        <!-- Decorative Books -->
                        <div class="mt-12 flex justify-center space-x-4">
                            <div class="floating w-16 h-20 bg-amber-600 rounded shadow-lg transform -rotate-6"></div>
                            <div class="floating w-16 h-20 bg-amber-700 rounded shadow-lg" style="animation-delay: 0.5s;"></div>
                            <div class="floating w-16 h-20 bg-amber-800 rounded shadow-lg transform rotate-6" style="animation-delay: 1s;"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Side - Registration Form -->
            <div class="lg:w-1/2 p-8 lg:p-12 flex items-center justify-center">
                <div class="w-full max-w-md">
                    <div class="bg-white rounded-3xl shadow-2xl p-8 lg:p-10">
                        <!-- Form Header -->
                        <div class="text-center mb-8">
                            <div class="w-20 h-20 bg-gradient-to-br from-amber-500 to-amber-700 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
                                <i class="fas fa-user-plus text-white text-3xl"></i>
                            </div>
                            <h2 class="text-3xl font-bold text-gray-800 mb-2">Create Account</h2>
                            <p class="text-gray-600">Fill in your details to get started</p>
                        </div>

                        <!-- Registration Form -->
                        <form method="POST" action="{{ route('register') }}" class="space-y-5">
                            @csrf

                            <!-- Name -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-user mr-2 text-amber-600"></i>Full Name
                                </label>
                                <input id="name" type="text" name="name" value="{{ old('name') }}" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition @error('name') border-red-500 @enderror" 
                                       placeholder="John Doe" required autofocus>
                                @error('name')
                                    <p class="mt-1 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Email -->
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-envelope mr-2 text-amber-600"></i>Email Address
                                </label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}" 
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition @error('email') border-red-500 @enderror" 
                                       placeholder="john@example.com" required>
                                @error('email')
                                    <p class="mt-1 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Password -->
                            <div>
                                <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-lock mr-2 text-amber-600"></i>Password
                                </label>
                                <div class="relative">
                                    <input id="password" type="password" name="password" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition @error('password') border-red-500 @enderror" 
                                           placeholder="••••••••" required>
                                    <button type="button" onclick="togglePassword('password')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700">
                                        <i class="fas fa-eye" id="password-eye"></i>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="mt-1 text-sm text-red-600"><i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">Minimum 8 characters</p>
                            </div>

                            <!-- Confirm Password -->
                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                                    <i class="fas fa-lock mr-2 text-amber-600"></i>Confirm Password
                                </label>
                                <div class="relative">
                                    <input id="password_confirmation" type="password" name="password_confirmation" 
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition" 
                                           placeholder="••••••••" required>
                                    <button type="button" onclick="togglePassword('password_confirmation')" class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-500 hover:text-gray-700">
                                        <i class="fas fa-eye" id="password_confirmation-eye"></i>
                                    </button>
                                </div>
                            </div>

                            <!-- Terms & Conditions -->
                            <div class="flex items-start">
                                <input type="checkbox" id="terms" required class="mt-1 rounded border-gray-300 text-amber-600 shadow-sm focus:ring-amber-500">
                                <label for="terms" class="ml-2 text-sm text-gray-600">
                                    I agree to the <a href="#" class="text-amber-600 hover:text-amber-800 font-medium">Terms of Service</a> and <a href="#" class="text-amber-600 hover:text-amber-800 font-medium">Privacy Policy</a>
                                </label>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" class="w-full bg-gradient-to-r from-amber-600 to-amber-700 text-white font-semibold py-3 rounded-lg hover:from-amber-700 hover:to-amber-800 transition shadow-lg transform hover:scale-[1.02]">
                                <i class="fas fa-user-plus mr-2"></i>Create Account
                            </button>
                        </form>

                        <!-- Login Link -->
                        <div class="mt-6 text-center">
                            <p class="text-gray-600 text-sm">Already have an account?</p>
                            <a href="{{ route('login') }}" class="text-amber-600 hover:text-amber-800 font-semibold text-lg">
                                Login here <i class="fas fa-arrow-right ml-1"></i>
                            </a>
                        </div>

                        <!-- Social Proof -->
                        <div class="mt-8 pt-6 border-t border-gray-200">
                            <div class="flex items-center justify-center space-x-2 text-sm text-gray-600">
                                <i class="fas fa-users text-amber-600"></i>
                                <span>Join <strong class="text-amber-700">10,000+</strong> happy readers</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const eye = document.getElementById(fieldId + '-eye');
            
            if (field.type === 'password') {
                field.type = 'text';
                eye.classList.remove('fa-eye');
                eye.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                eye.classList.remove('fa-eye-slash');
                eye.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
