@extends('layouts.app')

@section('title', $book->title . ' - Litersmedia')

@push('styles')
<style>
    .book-detail-hero {
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 50%, #fff 100%);
        position: relative;
        overflow: hidden;
    }
    
    .book-detail-hero::before {
        content: '';
        position: absolute;
        top: -100px;
        right: -100px;
        width: 400px;
        height: 400px;
        background: radial-gradient(circle, rgba(251, 191, 36, 0.2) 0%, transparent 70%);
        border-radius: 50%;
    }
    
    .book-detail-hero::after {
        content: '';
        position: absolute;
        bottom: -150px;
        left: -100px;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(217, 119, 6, 0.15) 0%, transparent 70%);
        border-radius: 50%;
    }

    .book-3d-wrapper {
        perspective: 1500px;
        display: flex;
        justify-content: center;
    }

    .book-3d {
        position: relative;
        transform-style: preserve-3d;
        transition: transform 0.8s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
    }

    .book-3d:hover {
        transform: rotateY(-25deg) rotateX(5deg) translateZ(20px);
    }

    .book-3d-cover {
        position: relative;
        width: 280px;
        height: 400px;
        border-radius: 0 12px 12px 0;
        overflow: hidden;
        box-shadow: 
            0 30px 60px -20px rgba(0, 0, 0, 0.4),
            0 0 40px rgba(217, 119, 6, 0.2),
            inset 0 0 0 1px rgba(255, 255, 255, 0.1);
        transform-style: preserve-3d;
    }

    .book-3d-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .book-3d-cover::before {
        content: '';
        position: absolute;
        inset: 0;
        background: linear-gradient(135deg, rgba(255,255,255,0.3) 0%, transparent 50%);
        pointer-events: none;
        z-index: 2;
    }

    .book-3d-spine {
        position: absolute;
        left: 0;
        top: 0;
        width: 40px;
        height: 100%;
        background: linear-gradient(90deg, #92400e 0%, #b45309 30%, #d97706 100%);
        transform: rotateY(-90deg) translateX(-20px);
        transform-origin: left center;
        border-radius: 4px 0 0 4px;
    }

    .book-3d-spine::before {
        content: '';
        position: absolute;
        top: 20%;
        left: 50%;
        transform: translateX(-50%);
        width: 4px;
        height: 60%;
        background: linear-gradient(180deg, #fbbf24 0%, #f59e0b 50%, #fbbf24 100%);
        border-radius: 2px;
    }

    .book-3d-pages {
        position: absolute;
        right: 0;
        top: 5px;
        width: 30px;
        height: calc(100% - 10px);
        background: linear-gradient(90deg, #f5f5f4 0%, #e7e5e4 100%);
        transform: rotateY(90deg) translateX(15px);
        transform-origin: right center;
        border-radius: 0 2px 2px 0;
    }

    .book-3d-pages::before {
        content: '';
        position: absolute;
        inset: 0;
        background: repeating-linear-gradient(
            0deg,
            transparent,
            transparent 2px,
            rgba(0,0,0,0.03) 2px,
            rgba(0,0,0,0.03) 4px
        );
    }

    .floating-badge-3d {
        position: absolute;
        top: -15px;
        right: -15px;
        z-index: 20;
        animation: float-bounce 3s ease-in-out infinite;
    }

    @keyframes float-bounce {
        0%, 100% { transform: translateY(0) rotate(-5deg); }
        50% { transform: translateY(-15px) rotate(5deg); }
    }

    .price-display {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 50%, #b45309 100%);
        position: relative;
        overflow: hidden;
    }

    .price-display::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: linear-gradient(45deg, transparent 30%, rgba(255,255,255,0.1) 50%, transparent 70%);
        animation: shine 3s ease-in-out infinite;
    }

    @keyframes shine {
        0% { transform: translateX(-100%) rotate(45deg); }
        100% { transform: translateX(100%) rotate(45deg); }
    }

    .feature-card {
        background: white;
        border-radius: 20px;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        border: 1px solid rgba(217, 119, 6, 0.1);
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        position: relative;
        overflow: hidden;
    }

    .feature-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 4px;
        background: linear-gradient(90deg, #f59e0b, #d97706);
        transform: scaleX(0);
        transition: transform 0.4s ease;
    }

    .feature-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(217, 119, 6, 0.15);
    }

    .feature-card:hover::before {
        transform: scaleX(1);
    }

    .qty-selector {
        display: flex;
        align-items: center;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 50px;
        padding: 6px;
        box-shadow: inset 0 2px 8px rgba(0, 0, 0, 0.06);
    }

    .qty-btn {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        border: none;
        background: white;
        color: #b45309;
        font-size: 1.2rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
    }

    .qty-btn:hover {
        background: linear-gradient(135deg, #f59e0b, #d97706);
        color: white;
        transform: scale(1.1);
        box-shadow: 0 8px 20px rgba(217, 119, 6, 0.3);
    }

    .qty-input {
        width: 70px;
        text-align: center;
        border: none;
        background: transparent;
        font-size: 1.4rem;
        font-weight: 800;
        color: #92400e;
    }

    .qty-input:focus {
        outline: none;
    }

    .btn-add-cart {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 50%, #b45309 100%);
        background-size: 200% 200%;
        color: white;
        border: none;
        padding: 1rem 2.5rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.1rem;
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        transition: all 0.4s ease;
        box-shadow: 0 10px 30px -10px rgba(217, 119, 6, 0.5);
        position: relative;
        overflow: hidden;
        cursor: pointer;
    }

    .btn-add-cart::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        transition: left 0.6s ease;
    }

    .btn-add-cart:hover {
        background-position: 100% 0;
        transform: translateY(-4px);
        box-shadow: 0 20px 40px -15px rgba(217, 119, 6, 0.6);
    }

    .btn-add-cart:hover::before {
        left: 100%;
    }

    .btn-wishlist-fancy {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        border: 2px solid #fcd34d;
        background: white;
        color: #d97706;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        cursor: pointer;
    }

    .btn-wishlist-fancy:hover {
        background: linear-gradient(135deg, #ef4444, #dc2626);
        border-color: #ef4444;
        color: white;
        transform: scale(1.15) rotate(-10deg);
        box-shadow: 0 10px 30px rgba(239, 68, 68, 0.3);
    }

    .synopsis-card {
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        border-radius: 24px;
        padding: 2.5rem;
        position: relative;
        overflow: hidden;
        border: 1px solid rgba(217, 119, 6, 0.2);
    }

    .synopsis-card::before {
        content: '"';
        position: absolute;
        top: 10px;
        left: 25px;
        font-size: 8rem;
        color: rgba(217, 119, 6, 0.1);
        font-family: Georgia, serif;
        line-height: 1;
    }

    .share-btn {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        font-size: 1.1rem;
    }

    .share-btn:hover {
        transform: translateY(-5px) scale(1.1);
    }

    .share-btn.whatsapp {
        background: linear-gradient(135deg, #25d366, #128c7e);
        color: white;
    }

    .share-btn.facebook {
        background: linear-gradient(135deg, #1877f2, #0d5ecc);
        color: white;
    }

    .share-btn.twitter {
        background: linear-gradient(135deg, #1da1f2, #0c85d0);
        color: white;
    }

    .share-btn.copy {
        background: linear-gradient(135deg, #64748b, #475569);
        color: white;
    }

    .guarantee-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: white;
        border-radius: 50px;
        box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        font-size: 0.85rem;
        color: #64748b;
    }

    .guarantee-badge i {
        color: #f59e0b;
    }

    .stock-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1.25rem;
        border-radius: 50px;
        font-weight: 600;
    }

    .stock-badge.available {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
    }

    .stock-badge.limited {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        color: #92400e;
    }

    .stock-badge.empty {
        background: linear-gradient(135deg, #fee2e2, #fecaca);
        color: #991b1b;
    }

    .stock-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        animation: pulse-dot 2s ease-in-out infinite;
    }

    @keyframes pulse-dot {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(1.3); }
    }

    .back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.875rem 1.5rem;
        background: white;
        color: #b45309;
        border-radius: 50px;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
    }

    .back-btn:hover {
        background: linear-gradient(135deg, #fef3c7, #fde68a);
        transform: translateX(-5px);
        color: #92400e;
    }

    @media (max-width: 768px) {
        .book-3d-cover {
            width: 220px;
            height: 320px;
        }
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="book-detail-hero py-12 relative">
    <div class="container mx-auto px-4">
        <!-- Back Button -->
        <a href="{{ route('home') }}#catalog" class="back-btn mb-8">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Katalog
        </a>

        @if(session('success'))
            <div class="bg-gradient-to-r from-green-50 to-emerald-50 border-l-4 border-green-500 p-5 mb-8 rounded-2xl shadow-lg flex items-center gap-4 animate-fade-in">
                <div class="w-12 h-12 bg-green-500 rounded-full flex items-center justify-center flex-shrink-0">
                    <i class="fas fa-check text-white text-xl"></i>
                </div>
                <div>
                    <p class="font-bold text-green-800">Berhasil!</p>
                    <p class="text-green-600">{{ session('success') }}</p>
                </div>
            </div>
        @endif

        <div class="grid lg:grid-cols-2 gap-12 items-start">
            <!-- Book 3D Display -->
            <div class="flex justify-center lg:sticky lg:top-8">
                <div class="book-3d-wrapper">
                    <div class="book-3d">
                        <div class="book-3d-spine"></div>
                        <div class="book-3d-cover">
                            @if($book->image)
                                <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-amber-300 to-amber-600 flex items-center justify-center">
                                    <i class="fas fa-book-open text-6xl text-white/80"></i>
                                </div>
                            @endif
                        </div>
                        <div class="book-3d-pages"></div>
                        
                        <!-- Stock Badge -->
                        @if($book->stock <= 5 && $book->stock > 0)
                            <div class="floating-badge-3d">
                                <span class="bg-gradient-to-r from-orange-500 to-red-500 text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg flex items-center gap-2">
                                    <i class="fas fa-fire"></i> Stok Terbatas!
                                </span>
                            </div>
                        @elseif($book->stock == 0)
                            <div class="floating-badge-3d">
                                <span class="bg-gradient-to-r from-red-500 to-red-700 text-white px-4 py-2 rounded-full text-sm font-bold shadow-lg flex items-center gap-2">
                                    <i class="fas fa-times-circle"></i> Habis
                                </span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Book Info -->
            <div class="space-y-6">
                <!-- Category -->
                <span class="inline-flex items-center gap-2 px-5 py-2 bg-gradient-to-r from-amber-100 to-amber-200 text-amber-800 rounded-full font-semibold text-sm border border-amber-300">
                    <i class="fas fa-bookmark"></i>
                    {{ $book->category->name ?? 'Uncategorized' }}
                </span>

                <!-- Title -->
                <h1 class="text-4xl lg:text-5xl font-extrabold text-amber-900 leading-tight">
                    {{ $book->title }}
                </h1>

                <!-- Author -->
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-amber-400 to-amber-600 rounded-full flex items-center justify-center text-white font-bold text-lg shadow-lg">
                        {{ strtoupper(substr($book->author, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">Ditulis oleh</p>
                        <p class="font-bold text-amber-800 text-lg">{{ $book->author }}</p>
                    </div>
                </div>

                <!-- Price & Stock -->
                <div class="flex flex-wrap items-center gap-4">
                    <div class="price-display text-white px-6 py-4 rounded-2xl shadow-xl">
                        <p class="text-xs opacity-80 mb-1">Harga</p>
                        <p class="text-3xl font-extrabold">Rp {{ number_format($book->price, 0, ',', '.') }}</p>
                    </div>
                    
                    @if($book->stock > 10)
                        <div class="stock-badge available">
                            <span class="stock-dot bg-emerald-500"></span>
                            <span>Tersedia {{ $book->stock }} buku</span>
                        </div>
                    @elseif($book->stock > 0)
                        <div class="stock-badge limited">
                            <span class="stock-dot bg-amber-500"></span>
                            <span>Sisa {{ $book->stock }} buku</span>
                        </div>
                    @else
                        <div class="stock-badge empty">
                            <span class="stock-dot bg-red-500"></span>
                            <span>Stok Habis</span>
                        </div>
                    @endif
                </div>

                <!-- Add to Cart -->
                @if($book->stock > 0)
                    @auth
                        <form action="{{ route('cart.add', $book) }}" method="POST" class="space-y-4">
                            @csrf
                            <div class="flex flex-wrap items-center gap-4">
                                <div class="qty-selector">
                                    <button type="button" class="qty-btn" onclick="decrementQty()">
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $book->stock }}" class="qty-input" readonly>
                                    <button type="button" class="qty-btn" onclick="incrementQty()">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                
                                <button type="submit" class="btn-add-cart">
                                    <i class="fas fa-shopping-cart"></i>
                                    Tambah ke Keranjang
                                </button>
                                
                                <button type="button" class="btn-wishlist-fancy" title="Simpan ke Wishlist">
                                    <i class="far fa-heart"></i>
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="bg-gradient-to-r from-amber-50 to-amber-100 rounded-2xl p-6 border border-amber-200">
                            <p class="text-amber-800 mb-4 font-medium">
                                <i class="fas fa-info-circle mr-2"></i>
                                Silakan login untuk menambahkan buku ke keranjang
                            </p>
                            <div class="flex flex-wrap gap-3">
                                <a href="{{ route('login') }}" class="btn-add-cart" style="text-decoration: none;">
                                    <i class="fas fa-sign-in-alt"></i>
                                    Login untuk Membeli
                                </a>
                                <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-white text-amber-700 rounded-full font-semibold hover:bg-amber-50 transition shadow-md">
                                    <i class="fas fa-user-plus"></i>
                                    Daftar Akun
                                </a>
                            </div>
                        </div>
                    @endauth
                @else
                    <div class="bg-gradient-to-r from-red-50 to-red-100 rounded-2xl p-6 border border-red-200">
                        <div class="flex items-center gap-4">
                            <div class="w-14 h-14 bg-red-500 rounded-2xl flex items-center justify-center flex-shrink-0">
                                <i class="fas fa-box-open text-white text-2xl"></i>
                            </div>
                            <div>
                                <p class="font-bold text-red-700 text-lg">Stok Tidak Tersedia</p>
                                <p class="text-red-600">Hubungi kami untuk info ketersediaan buku ini</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Guarantees -->
                <div class="flex flex-wrap gap-3 pt-4">
                    <span class="guarantee-badge">
                        <i class="fas fa-truck"></i>
                        Pengiriman Cepat
                    </span>
                    <span class="guarantee-badge">
                        <i class="fas fa-shield-alt"></i>
                        Original 100%
                    </span>
                    <span class="guarantee-badge">
                        <i class="fas fa-undo-alt"></i>
                        Garansi Return
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Synopsis Section -->
<section class="py-12 bg-white">
    <div class="container mx-auto px-4">
        <div class="synopsis-card">
            <div class="flex items-center gap-3 mb-6">
                <div class="w-12 h-12 bg-gradient-to-br from-amber-400 to-amber-600 rounded-xl flex items-center justify-center">
                    <i class="fas fa-align-left text-white text-xl"></i>
                </div>
                <h2 class="text-2xl font-bold text-amber-900">Sinopsis</h2>
            </div>
            <p class="text-gray-700 text-lg leading-relaxed relative z-10">
                {{ $book->description ?: 'Belum ada deskripsi untuk buku ini. Silakan hubungi kami untuk informasi lebih lanjut tentang buku ini.' }}
            </p>
        </div>
    </div>
</section>

<!-- Book Details Grid -->
<section class="py-12 bg-gradient-to-b from-white to-amber-50">
    <div class="container mx-auto px-4">
        <div class="flex items-center gap-3 mb-8">
            <div class="w-12 h-12 bg-gradient-to-br from-amber-400 to-amber-600 rounded-xl flex items-center justify-center">
                <i class="fas fa-info-circle text-white text-xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-amber-900">Informasi Buku</h2>
        </div>
        
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="feature-card">
                <div class="w-14 h-14 bg-gradient-to-br from-blue-100 to-blue-200 rounded-2xl flex items-center justify-center mb-4">
                    <i class="fas fa-building text-blue-600 text-xl"></i>
                </div>
                <p class="text-sm text-gray-500 mb-1">Penerbit</p>
                <p class="font-bold text-gray-800 text-lg">{{ $book->publisher ?? 'Tidak diketahui' }}</p>
            </div>
            
            <div class="feature-card">
                <div class="w-14 h-14 bg-gradient-to-br from-green-100 to-green-200 rounded-2xl flex items-center justify-center mb-4">
                    <i class="fas fa-calendar-alt text-green-600 text-xl"></i>
                </div>
                <p class="text-sm text-gray-500 mb-1">Tahun Terbit</p>
                <p class="font-bold text-gray-800 text-lg">{{ $book->publication_year ?? 'Tidak diketahui' }}</p>
            </div>
            
            <div class="feature-card">
                <div class="w-14 h-14 bg-gradient-to-br from-amber-100 to-amber-200 rounded-2xl flex items-center justify-center mb-4">
                    <i class="fas fa-file-alt text-amber-600 text-xl"></i>
                </div>
                <p class="text-sm text-gray-500 mb-1">Jumlah Halaman</p>
                <p class="font-bold text-gray-800 text-lg">{{ $book->pages ? $book->pages . ' halaman' : 'Tidak diketahui' }}</p>
            </div>
            
            <div class="feature-card">
                <div class="w-14 h-14 bg-gradient-to-br from-purple-100 to-purple-200 rounded-2xl flex items-center justify-center mb-4">
                    <i class="fas fa-barcode text-purple-600 text-xl"></i>
                </div>
                <p class="text-sm text-gray-500 mb-1">ISBN</p>
                <p class="font-bold text-gray-800 text-lg">{{ $book->isbn ?? 'Tidak diketahui' }}</p>
            </div>
        </div>
    </div>
</section>

<!-- Share Section -->
<section class="py-12 bg-amber-50">
    <div class="container mx-auto px-4">
        <div class="bg-white rounded-3xl p-8 shadow-lg border border-amber-100">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-6">
                <div class="flex items-center gap-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-amber-400 to-amber-600 rounded-xl flex items-center justify-center">
                        <i class="fas fa-share-alt text-white text-xl"></i>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800">Bagikan Buku Ini</p>
                        <p class="text-sm text-gray-500">Rekomendasikan ke teman-temanmu!</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-3">
                    <a href="https://wa.me/?text={{ urlencode($book->title . ' - Buku menarik di Litersmedia! ' . url()->current()) }}" target="_blank" class="share-btn whatsapp shadow-lg" title="Share via WhatsApp">
                        <i class="fab fa-whatsapp"></i>
                    </a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="share-btn facebook shadow-lg" title="Share via Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://twitter.com/intent/tweet?text={{ urlencode($book->title . ' - Cek buku ini di Litersmedia!') }}&url={{ urlencode(url()->current()) }}" target="_blank" class="share-btn twitter shadow-lg" title="Share via Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <button onclick="copyLink()" class="share-btn copy shadow-lg" title="Salin Link" id="copyBtn">
                        <i class="fas fa-link"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
    function incrementQty() {
        const input = document.getElementById('quantity');
        if (!input) return;
        const max = parseInt(input.getAttribute('max'));
        const current = parseInt(input.value);
        if (current < max) {
            input.value = current + 1;
        }
    }
    
    function decrementQty() {
        const input = document.getElementById('quantity');
        if (!input) return;
        const current = parseInt(input.value);
        if (current > 1) {
            input.value = current - 1;
        }
    }
    
    function copyLink() {
        navigator.clipboard.writeText('{{ url()->current() }}').then(() => {
            const btn = document.getElementById('copyBtn');
            btn.innerHTML = '<i class="fas fa-check"></i>';
            btn.classList.remove('copy');
            btn.classList.add('bg-green-500');
            
            setTimeout(() => {
                btn.innerHTML = '<i class="fas fa-link"></i>';
                btn.classList.remove('bg-green-500');
                btn.classList.add('copy');
            }, 2000);
        });
    }
</script>
@endpush
