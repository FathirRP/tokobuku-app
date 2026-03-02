<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>@yield('title') - Litersmedia</title>
    
    <!-- Favicon -->
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><path d='M30 20 L30 80 L50 70 L70 80 L70 20 Z' fill='%23d97706'/><circle cx='40' cy='45' r='3' fill='%23fff'/><circle cx='50' cy='45' r='3' fill='%23fff'/><circle cx='60' cy='45' r='3' fill='%23fff'/></svg>">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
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
            --bottom-nav-height: 70px;
            --safe-area-bottom: env(safe-area-inset-bottom, 0px);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #fefce8 0%, #fef3c7 50%, #fff7ed 100%);
            min-height: 100vh;
            padding-bottom: calc(var(--bottom-nav-height) + var(--safe-area-bottom) + 20px);
        }

        /* Top Header */
        .top-header {
            background: linear-gradient(135deg, var(--amber-600) 0%, var(--amber-700) 50%, var(--amber-800) 100%);
            color: white;
            padding: 1rem 1.25rem;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 20px rgba(217, 119, 6, 0.3);
        }

        .top-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            pointer-events: none;
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: relative;
            z-index: 1;
        }

        .brand-section {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .brand-logo {
            width: 42px;
            height: 42px;
            background: rgba(255,255,255,0.2);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            backdrop-filter: blur(10px);
        }

        .brand-name {
            font-size: 1.35rem;
            font-weight: 800;
            letter-spacing: -0.5px;
        }

        .user-section {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-greeting {
            text-align: right;
            display: none;
        }

        @media (min-width: 576px) {
            .user-greeting {
                display: block;
            }
        }

        .user-greeting .greeting-text {
            font-size: 0.75rem;
            opacity: 0.8;
        }

        .user-greeting .user-name {
            font-size: 0.95rem;
            font-weight: 700;
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, #fff 0%, #fef3c7 100%);
            color: var(--amber-700);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 1rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.15);
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
        }

        .user-avatar:hover {
            transform: scale(1.05);
        }

        /* User Dropdown Menu */
        .user-dropdown {
            position: relative;
        }

        .dropdown-menu-user {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            min-width: 220px;
            padding: 0.5rem;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            z-index: 1000;
        }

        .dropdown-menu-user.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-menu-user::before {
            content: '';
            position: absolute;
            top: -8px;
            right: 16px;
            width: 16px;
            height: 16px;
            background: white;
            transform: rotate(45deg);
            border-radius: 3px;
        }

        .dropdown-item-user {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1rem;
            color: #374151;
            text-decoration: none;
            border-radius: 10px;
            transition: all 0.2s ease;
            font-weight: 500;
        }

        .dropdown-item-user:hover {
            background: var(--amber-50);
            color: var(--amber-700);
        }

        .dropdown-item-user i {
            width: 20px;
            text-align: center;
            color: var(--amber-600);
        }

        .dropdown-divider {
            height: 1px;
            background: #e5e7eb;
            margin: 0.5rem 0;
        }

        .dropdown-item-user.logout {
            color: #dc2626;
        }

        .dropdown-item-user.logout i {
            color: #dc2626;
        }

        .dropdown-item-user.logout:hover {
            background: #fef2f2;
        }

        /* Main Content */
        .main-content {
            padding: 1.25rem;
            max-width: 1400px;
            margin: 0 auto;
        }

        @media (min-width: 768px) {
            .main-content {
                padding: 1.5rem 2rem;
            }
        }

        /* Cards */
        .card {
            border: none;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            margin-bottom: 1rem;
            background: white;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .card:hover {
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #f3f4f6;
            padding: 1rem 1.25rem;
            font-weight: 600;
        }

        .stat-card {
            position: relative;
            overflow: hidden;
            border-radius: 20px;
            background: white;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0;
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, var(--amber-100) 0%, transparent 70%);
            border-radius: 0 20px 0 100px;
        }

        .stat-card .stat-icon {
            position: absolute;
            right: 1rem;
            top: 1rem;
            font-size: 2.5rem;
            opacity: 0.15;
            color: var(--amber-600);
        }

        /* Buttons */
        .btn-amber {
            background: linear-gradient(135deg, var(--amber-500), var(--amber-600));
            color: white;
            border: none;
            padding: 0.625rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(217, 119, 6, 0.25);
        }

        .btn-amber:hover {
            background: linear-gradient(135deg, var(--amber-600), var(--amber-700));
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(217, 119, 6, 0.35);
        }

        .badge-status {
            padding: 0.4rem 0.85rem;
            border-radius: 50px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Page Title */
        .page-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--amber-800);
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        @media (min-width: 768px) {
            .page-title {
                font-size: 1.75rem;
            }
        }

        /* Bottom Navigation Bar */
        .bottom-nav {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: var(--bottom-nav-height);
            background: white;
            display: flex;
            justify-content: space-around;
            align-items: center;
            padding: 0 0.5rem;
            padding-bottom: var(--safe-area-bottom);
            box-shadow: 0 -4px 30px rgba(0,0,0,0.1);
            z-index: 1000;
            border-top-left-radius: 24px;
            border-top-right-radius: 24px;
        }

        .bottom-nav::before {
            content: '';
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 40px;
            height: 4px;
            background: #e5e7eb;
            border-radius: 2px;
            margin-top: 8px;
        }

        .nav-item {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 0.5rem 0;
            text-decoration: none;
            color: #9ca3af;
            transition: all 0.3s ease;
            position: relative;
            gap: 0.25rem;
        }

        .nav-item.active {
            color: var(--amber-600);
        }

        .nav-item.active::before {
            content: '';
            position: absolute;
            top: -4px;
            left: 50%;
            transform: translateX(-50%);
            width: 30px;
            height: 3px;
            background: linear-gradient(90deg, var(--amber-500), var(--amber-600));
            border-radius: 0 0 4px 4px;
        }

        .nav-item i {
            font-size: 1.35rem;
            transition: all 0.3s ease;
        }

        .nav-item.active i {
            transform: scale(1.1);
        }

        .nav-item span {
            font-size: 0.65rem;
            font-weight: 600;
            letter-spacing: 0.3px;
        }

        /* Cart Badge */
        .cart-badge {
            position: absolute;
            top: 2px;
            right: 50%;
            transform: translateX(12px);
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            font-size: 0.6rem;
            font-weight: 700;
            min-width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.4);
        }

        /* Message Badge */
        .message-badge {
            position: absolute;
            top: 2px;
            right: 50%;
            transform: translateX(12px);
            background: linear-gradient(135deg, #ef4444, #dc2626);
            color: white;
            font-size: 0.6rem;
            font-weight: 700;
            min-width: 18px;
            height: 18px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.4);
            animation: pulse-badge 2s infinite;
        }

        @keyframes pulse-badge {
            0%, 100% { transform: translateX(12px) scale(1); }
            50% { transform: translateX(12px) scale(1.1); }
        }

        /* Central Action Button (Cart) */
        .nav-item.central {
            position: relative;
            margin-top: -25px;
        }

        .nav-item.central .nav-icon-wrapper {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, var(--amber-500), var(--amber-600));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 20px rgba(217, 119, 6, 0.4);
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-item.central:hover .nav-icon-wrapper {
            transform: scale(1.05);
            box-shadow: 0 6px 25px rgba(217, 119, 6, 0.5);
        }

        .nav-item.central i {
            color: white;
            font-size: 1.4rem;
        }

        .nav-item.central span:not(.cart-badge) {
            margin-top: 0.35rem;
            color: var(--amber-600);
            font-weight: 700;
        }

        .nav-item.central .cart-badge {
            position: absolute;
            top: -4px;
            right: -4px;
            transform: none;
            min-width: 20px;
            height: 20px;
            font-size: 0.7rem;
            z-index: 5;
        }

        /* Responsive Tables */
        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
        }

        .table {
            margin-bottom: 0;
        }

        .table th {
            background: #f9fafb;
            font-weight: 600;
            color: #374151;
            border: none;
            padding: 1rem;
        }

        .table td {
            padding: 1rem;
            vertical-align: middle;
            border-color: #f3f4f6;
        }

        /* Alert Styles */
        .alert {
            border: none;
            border-radius: 12px;
            padding: 1rem 1.25rem;
        }

        /* Form Controls */
        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e5e7eb;
            padding: 0.625rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--amber-500);
            box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(180deg, var(--amber-400), var(--amber-600));
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(180deg, var(--amber-500), var(--amber-700));
        }

        /* Animation Classes */
        @keyframes fadeInUp {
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
            animation: fadeInUp 0.5s ease forwards;
        }

        /* Hover Effects */
        .hover-lift {
            transition: all 0.3s ease;
        }

        .hover-lift:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Top Header -->
    <header class="top-header">
        <div class="header-content">
            <div class="brand-section">
                <div class="brand-logo">
                    <svg width="28" height="28" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
                        <path d="M30 20 L30 80 L50 70 L70 80 L70 20 Z" fill="white"/>
                        <circle cx="40" cy="45" r="3" fill="#d97706"/>
                        <circle cx="50" cy="45" r="3" fill="#d97706"/>
                        <circle cx="60" cy="45" r="3" fill="#d97706"/>
                    </svg>
                </div>
                <span class="brand-name">Litersmedia</span>
            </div>
            
            <div class="user-section">
                <div class="user-greeting">
                    <div class="greeting-text">Selamat datang,</div>
                    <div class="user-name">{{ auth()->user()->name }}</div>
                </div>
                <div class="user-dropdown">
                    <div class="user-avatar" onclick="toggleDropdown()">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="dropdown-menu-user" id="userDropdown">
                        <a href="{{ route('profile.edit') }}" class="dropdown-item-user">
                            <i class="fas fa-user-circle"></i>
                            <span>Profil Saya</span>
                        </a>
                        <a href="{{ route('orders.index') }}" class="dropdown-item-user">
                            <i class="fas fa-box"></i>
                            <span>Pesanan Saya</span>
                        </a>
                        <a href="{{ route('messages.index') }}" class="dropdown-item-user">
                            <i class="fas fa-envelope"></i>
                            <span>Pesan</span>
                            @php
                                $unreadCount = \App\Models\Message::where('user_id', auth()->id())
                                    ->whereNull('parent_id')
                                    ->where('is_read', false)
                                    ->whereHas('replies', function($q) {
                                        $q->where('sender_type', 'admin');
                                    })
                                    ->count();
                            @endphp
                            @if($unreadCount > 0)
                                <span class="badge bg-danger rounded-pill ms-auto">{{ $unreadCount }}</span>
                            @endif
                        </a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}" id="logout-form">
                            @csrf
                            <a href="#" class="dropdown-item-user logout" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                <i class="fas fa-sign-out-alt"></i>
                                <span>Keluar</span>
                            </a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main-content animate-fade-in">
        @yield('content')
    </main>

    <!-- Bottom Navigation Bar -->
    <nav class="bottom-nav">
        <a href="{{ route('user.dashboard') }}" class="nav-item {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
            <i class="fas fa-home"></i>
            <span>Beranda</span>
        </a>
        
        <a href="{{ route('books.index') }}" class="nav-item {{ request()->routeIs('books.*') ? 'active' : '' }}">
            <i class="fas fa-book-open"></i>
            <span>Katalog</span>
        </a>
        
        <a href="{{ route('cart.index') }}" class="nav-item central {{ request()->routeIs('cart.*') || request()->routeIs('checkout') ? 'active' : '' }}">
            <div class="nav-icon-wrapper">
                <i class="fas fa-shopping-cart"></i>
                @if(session('cart') && count(session('cart')) > 0)
                    <span class="cart-badge">{{ count(session('cart')) }}</span>
                @endif
            </div>
            <span>Keranjang</span>
        </a>
        
        <a href="{{ route('orders.index') }}" class="nav-item {{ request()->routeIs('orders.*') ? 'active' : '' }}">
            <i class="fas fa-box"></i>
            <span>Pesanan</span>
        </a>
        
        <a href="{{ route('messages.index') }}" class="nav-item {{ request()->routeIs('messages.*') ? 'active' : '' }}">
            <i class="fas fa-envelope"></i>
            @php
                $unreadMsgCount = \App\Models\Message::where('user_id', auth()->id())
                    ->whereNull('parent_id')
                    ->where('is_read', false)
                    ->whereHas('replies', function($q) {
                        $q->where('sender_type', 'admin');
                    })
                    ->count();
            @endphp
            @if($unreadMsgCount > 0)
                <span class="message-badge">{{ $unreadMsgCount }}</span>
            @endif
            <span>Pesan</span>
        </a>
    </nav>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Toggle user dropdown menu
        function toggleDropdown() {
            const dropdown = document.getElementById('userDropdown');
            dropdown.classList.toggle('show');
        }

        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            const dropdown = document.getElementById('userDropdown');
            const avatar = document.querySelector('.user-avatar');
            
            if (!avatar.contains(event.target) && !dropdown.contains(event.target)) {
                dropdown.classList.remove('show');
            }
        });

        // Add smooth scroll behavior
        document.documentElement.style.scrollBehavior = 'smooth';
    </script>
    
    @stack('scripts')
</body>
</html>
