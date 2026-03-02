@extends('layouts.app')

@section('title', 'Home - Litersmedia')

@section('content')
<!-- Hero Section - Enhanced -->
<div class="relative bg-gradient-to-br from-amber-900 via-amber-800 to-amber-900 text-white overflow-hidden min-h-[90vh] flex items-center">
    <!-- Animated Background Elements -->
    <div class="absolute inset-0 bg-black opacity-20"></div>
    <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <!-- Floating Book Elements -->
    <div class="absolute top-20 left-10 opacity-10 animate-float-slow">
        <i class="fas fa-book text-8xl text-white"></i>
    </div>
    <div class="absolute top-40 right-20 opacity-10 animate-float-medium">
        <i class="fas fa-book-open text-7xl text-white"></i>
    </div>
    <div class="absolute bottom-32 left-1/4 opacity-10 animate-float-fast">
        <i class="fas fa-bookmark text-6xl text-white"></i>
    </div>
    <div class="absolute bottom-20 right-1/3 opacity-10 animate-float-slow">
        <i class="fas fa-feather-alt text-5xl text-white"></i>
    </div>
    
    <div class="container mx-auto px-4 py-24 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="text-center lg:text-left">
                <!-- Badge -->
                <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full mb-6 border border-white/20 animate-fade-in-down">
                    <span class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></span>
                    <span class="text-amber-100 text-sm font-medium">Platform Literasi #1 di Indonesia</span>
                </div>
                
                <h1 class="text-5xl lg:text-7xl font-bold mb-6 leading-tight animate-fade-in">
                    Jelajahi Dunia <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-200 via-amber-300 to-amber-200 animate-gradient">Literasi</span> 
                    <br>Tanpa Batas
                </h1>
                <p class="text-xl lg:text-2xl mb-8 text-amber-100 leading-relaxed animate-fade-in-up max-w-xl">
                    Platform media literasi terlengkap. Temukan buku, artikel, dan konten edukatif untuk memperkaya pengetahuan Anda.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start animate-fade-in-up">
                    <a href="#catalog" class="group bg-white text-amber-900 px-8 py-4 rounded-2xl font-bold text-lg hover:bg-amber-50 transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-2 flex items-center justify-center gap-2">
                        <i class="fas fa-book group-hover:rotate-12 transition-transform"></i>
                        <span>Lihat Katalog</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="{{ route('about') }}" class="group bg-transparent border-2 border-white/50 text-white px-8 py-4 rounded-2xl font-bold text-lg hover:bg-white hover:text-amber-900 transition-all duration-300 shadow-lg backdrop-blur-sm flex items-center justify-center gap-2">
                        <i class="fas fa-info-circle"></i>
                        <span>Tentang Kami</span>
                    </a>
                </div>
                
                <!-- Trust Badges -->
                <div class="mt-10 flex flex-wrap items-center justify-center lg:justify-start gap-6 animate-fade-in-up">
                    <div class="flex items-center gap-2 text-amber-200">
                        <i class="fas fa-shield-alt text-xl"></i>
                        <span class="text-sm">100% Aman</span>
                    </div>
                    <div class="flex items-center gap-2 text-amber-200">
                        <i class="fas fa-truck text-xl"></i>
                        <span class="text-sm">Gratis Ongkir</span>
                    </div>
                    <div class="flex items-center gap-2 text-amber-200">
                        <i class="fas fa-undo text-xl"></i>
                        <span class="text-sm">Garansi 7 Hari</span>
                    </div>
                </div>
            </div>
            
            <!-- Hero Image/Animation -->
            <div class="hidden lg:flex justify-center items-center">
                <div class="relative">
                    <!-- Glowing Background -->
                    <div class="absolute inset-0 bg-gradient-to-r from-amber-400 to-amber-600 rounded-full blur-[100px] opacity-30 animate-pulse-slow"></div>
                    
                    <!-- Main Card -->
                    <div class="relative bg-gradient-to-br from-white/20 to-white/5 backdrop-blur-xl rounded-3xl p-10 border border-white/30 shadow-2xl transform hover:scale-105 transition-all duration-500">
                        <!-- Decorative circles -->
                        <div class="absolute -top-4 -right-4 w-20 h-20 bg-amber-400/20 rounded-full blur-xl"></div>
                        <div class="absolute -bottom-4 -left-4 w-16 h-16 bg-amber-300/20 rounded-full blur-xl"></div>
                        
                        <!-- Book Stack Visual -->
                        <div class="relative w-64 h-72 mx-auto">
                            <!-- Book 3 (back) -->
                            <div class="absolute bottom-0 left-4 w-48 h-60 bg-gradient-to-br from-amber-200 to-amber-300 rounded-lg shadow-lg transform -rotate-6 animate-book-float-1">
                                <div class="absolute top-4 left-4 right-4 h-2 bg-amber-400/50 rounded"></div>
                                <div class="absolute top-8 left-4 right-8 h-1 bg-amber-400/30 rounded"></div>
                                <div class="absolute top-11 left-4 right-6 h-1 bg-amber-400/30 rounded"></div>
                            </div>
                            <!-- Book 2 (middle) -->
                            <div class="absolute bottom-2 left-8 w-48 h-60 bg-gradient-to-br from-amber-100 to-amber-200 rounded-lg shadow-lg transform rotate-3 animate-book-float-2">
                                <div class="absolute top-4 left-4 right-4 h-2 bg-amber-300/50 rounded"></div>
                                <div class="absolute top-8 left-4 right-8 h-1 bg-amber-300/30 rounded"></div>
                                <div class="absolute top-11 left-4 right-6 h-1 bg-amber-300/30 rounded"></div>
                            </div>
                            <!-- Book 1 (front) -->
                            <div class="absolute bottom-4 left-12 w-48 h-60 bg-gradient-to-br from-white to-amber-50 rounded-lg shadow-2xl transform rotate-0 animate-book-float-3">
                                <div class="p-4">
                                    <div class="w-full h-32 bg-gradient-to-br from-amber-100 to-amber-200 rounded-lg mb-3 flex items-center justify-center">
                                        <i class="fas fa-book-reader text-4xl text-amber-600"></i>
                                    </div>
                                    <div class="h-2 bg-amber-200 rounded w-3/4 mb-2"></div>
                                    <div class="h-2 bg-amber-100 rounded w-1/2 mb-4"></div>
                                    <div class="h-1 bg-gray-200 rounded w-full mb-1"></div>
                                    <div class="h-1 bg-gray-200 rounded w-5/6 mb-1"></div>
                                    <div class="h-1 bg-gray-200 rounded w-4/6"></div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Stats Floating Card -->
                        <div class="absolute -bottom-6 -right-6 bg-white rounded-2xl shadow-xl p-4 animate-bounce-slow">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 bg-gradient-to-br from-amber-400 to-amber-600 rounded-xl flex items-center justify-center">
                                    <i class="fas fa-star text-white text-xl"></i>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-gray-800">4.8</div>
                                    <div class="text-xs text-gray-500">Rating Pengguna</div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Users Floating Card -->
                        <div class="absolute -top-6 -left-6 bg-white rounded-2xl shadow-xl p-4 animate-bounce-slow-reverse">
                            <div class="flex items-center gap-2">
                                <div class="flex -space-x-2">
                                    <div class="w-8 h-8 bg-amber-200 rounded-full border-2 border-white flex items-center justify-center text-xs font-bold text-amber-800">A</div>
                                    <div class="w-8 h-8 bg-amber-300 rounded-full border-2 border-white flex items-center justify-center text-xs font-bold text-amber-800">B</div>
                                    <div class="w-8 h-8 bg-amber-400 rounded-full border-2 border-white flex items-center justify-center text-xs font-bold text-white">C</div>
                                </div>
                                <div class="text-xs">
                                    <div class="font-bold text-gray-800">1000+</div>
                                    <div class="text-gray-500">Pembaca</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scroll Indicator -->
    <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 animate-bounce">
        <a href="#stats" class="text-white/70 hover:text-white transition">
            <i class="fas fa-chevron-down text-2xl"></i>
        </a>
    </div>
</div>

<!-- Stats Section - Enhanced -->
<div id="stats" class="bg-white py-16 shadow-xl relative overflow-hidden">
    <!-- Background Pattern -->
    <div class="absolute inset-0 opacity-5">
        <div class="absolute top-0 left-0 w-40 h-40 bg-amber-500 rounded-full -translate-x-1/2 -translate-y-1/2"></div>
        <div class="absolute bottom-0 right-0 w-60 h-60 bg-amber-500 rounded-full translate-x-1/2 translate-y-1/2"></div>
    </div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center group">
                <div class="relative inline-block mb-4">
                    <div class="absolute inset-0 bg-amber-200 rounded-2xl blur-xl opacity-0 group-hover:opacity-50 transition-all duration-300"></div>
                    <div class="relative w-20 h-20 bg-gradient-to-br from-amber-100 to-amber-200 rounded-2xl flex items-center justify-center mx-auto transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                        <i class="fas fa-book text-3xl text-amber-700"></i>
                    </div>
                </div>
                <div class="text-4xl lg:text-5xl font-bold text-amber-800 mb-2 counter" data-target="{{ \App\Models\Book::count() }}">
                    {{ \App\Models\Book::count() }}+
                </div>
                <div class="text-gray-600 font-medium">Koleksi Buku</div>
            </div>
            <div class="text-center group">
                <div class="relative inline-block mb-4">
                    <div class="absolute inset-0 bg-amber-200 rounded-2xl blur-xl opacity-0 group-hover:opacity-50 transition-all duration-300"></div>
                    <div class="relative w-20 h-20 bg-gradient-to-br from-amber-100 to-amber-200 rounded-2xl flex items-center justify-center mx-auto transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                        <i class="fas fa-users text-3xl text-amber-700"></i>
                    </div>
                </div>
                <div class="text-4xl lg:text-5xl font-bold text-amber-800 mb-2">1000+</div>
                <div class="text-gray-600 font-medium">Pelanggan Puas</div>
            </div>
            <div class="text-center group">
                <div class="relative inline-block mb-4">
                    <div class="absolute inset-0 bg-amber-200 rounded-2xl blur-xl opacity-0 group-hover:opacity-50 transition-all duration-300"></div>
                    <div class="relative w-20 h-20 bg-gradient-to-br from-amber-100 to-amber-200 rounded-2xl flex items-center justify-center mx-auto transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                        <i class="fas fa-star text-3xl text-amber-700"></i>
                    </div>
                </div>
                <div class="text-4xl lg:text-5xl font-bold text-amber-800 mb-2">4.8</div>
                <div class="text-gray-600 font-medium">Rating</div>
            </div>
            <div class="text-center group">
                <div class="relative inline-block mb-4">
                    <div class="absolute inset-0 bg-amber-200 rounded-2xl blur-xl opacity-0 group-hover:opacity-50 transition-all duration-300"></div>
                    <div class="relative w-20 h-20 bg-gradient-to-br from-amber-100 to-amber-200 rounded-2xl flex items-center justify-center mx-auto transform group-hover:scale-110 group-hover:rotate-6 transition-all duration-300">
                        <i class="fas fa-headset text-3xl text-amber-700"></i>
                    </div>
                </div>
                <div class="text-4xl lg:text-5xl font-bold text-amber-800 mb-2">24/7</div>
                <div class="text-gray-600 font-medium">Layanan</div>
            </div>
        </div>
    </div>
</div>

<!-- About Section - Enhanced -->
<div class="py-20 bg-gradient-to-br from-amber-50 via-white to-amber-50 relative overflow-hidden">
    <!-- Decorative Elements -->
    <div class="absolute top-20 right-10 w-72 h-72 bg-amber-200/30 rounded-full blur-3xl"></div>
    <div class="absolute bottom-20 left-10 w-96 h-96 bg-amber-100/40 rounded-full blur-3xl"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
            <div class="order-2 lg:order-1">
                <div class="grid grid-cols-2 gap-6">
                    <div class="group bg-gradient-to-br from-amber-100 to-amber-200 rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 hover:rotate-1">
                        <div class="w-16 h-16 bg-white/50 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <i class="fas fa-book-reader text-3xl text-amber-800"></i>
                        </div>
                        <h4 class="font-bold text-amber-900 text-lg">Mudah Diakses</h4>
                        <p class="text-amber-700 text-sm mt-2">Akses kapan saja, di mana saja</p>
                    </div>
                    <div class="group bg-gradient-to-br from-amber-200 to-amber-300 rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 hover:-rotate-1 mt-12">
                        <div class="w-16 h-16 bg-white/50 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <i class="fas fa-shield-alt text-3xl text-amber-900"></i>
                        </div>
                        <h4 class="font-bold text-amber-900 text-lg">Aman & Terpercaya</h4>
                        <p class="text-amber-800 text-sm mt-2">Transaksi dijamin keamanannya</p>
                    </div>
                    <div class="group bg-gradient-to-br from-amber-300 to-amber-400 rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 hover:-rotate-1 -mt-6">
                        <div class="w-16 h-16 bg-white/50 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <i class="fas fa-truck text-3xl text-amber-900"></i>
                        </div>
                        <h4 class="font-bold text-amber-900 text-lg">Pengiriman Cepat</h4>
                        <p class="text-amber-800 text-sm mt-2">Sampai dalam 2-3 hari kerja</p>
                    </div>
                    <div class="group bg-gradient-to-br from-amber-200 to-amber-300 rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 transform hover:-translate-y-2 hover:rotate-1 mt-6">
                        <div class="w-16 h-16 bg-white/50 rounded-2xl flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                            <i class="fas fa-tags text-3xl text-amber-900"></i>
                        </div>
                        <h4 class="font-bold text-amber-900 text-lg">Harga Terjangkau</h4>
                        <p class="text-amber-800 text-sm mt-2">Diskon hingga 50% setiap hari</p>
                    </div>
                </div>
            </div>
            <div class="order-1 lg:order-2">
                <span class="inline-block px-4 py-2 bg-amber-100 text-amber-800 rounded-full text-sm font-bold mb-4">
                    <i class="fas fa-question-circle mr-2"></i>Kenapa Harus Kami?
                </span>
                <h2 class="text-4xl lg:text-5xl font-bold text-amber-900 mb-6 leading-tight">
                    Mengapa Memilih <br><span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-600 to-amber-800">Litersmedia</span>?
                </h2>
                <p class="text-gray-700 text-lg mb-6 leading-relaxed">
                    Kami adalah toko buku online terpercaya yang telah melayani ribuan pelanggan di seluruh Indonesia. 
                    Dengan komitmen untuk memberikan pelayanan terbaik, kami hadir untuk memenuhi kebutuhan literasi Anda.
                </p>
                <ul class="space-y-4 mb-8">
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-amber-700 text-2xl mr-4 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-gray-800 mb-1">Koleksi Lengkap & Berkualitas</h4>
                            <p class="text-gray-600">Berbagai kategori buku dari fiksi hingga non-fiksi</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-amber-700 text-2xl mr-4 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-gray-800 mb-1">Harga Kompetitif</h4>
                            <p class="text-gray-600">Dapatkan buku favorit dengan harga terbaik</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <i class="fas fa-check-circle text-amber-700 text-2xl mr-4 mt-1"></i>
                        <div>
                            <h4 class="font-bold text-gray-800 mb-1">Pengiriman Cepat & Aman</h4>
                            <p class="text-gray-600">Buku sampai dengan kondisi sempurna ke tangan Anda</p>
                        </div>
                    </li>
                </ul>
                <a href="{{ route('about') }}" class="inline-block bg-amber-800 hover:bg-amber-900 text-white px-8 py-4 rounded-lg font-bold text-lg transition shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <i class="fas fa-arrow-right mr-2"></i>Pelajari Lebih Lanjut
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Featured Books Section -->
<div class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <span class="inline-block px-4 py-2 bg-amber-100 text-amber-800 rounded-full text-sm font-bold mb-4">
                <i class="fas fa-fire mr-2"></i>Trending Sekarang
            </span>
            <h2 class="text-4xl lg:text-5xl font-bold text-amber-900 mb-4">
                <i class="fas fa-star text-amber-600"></i> Buku Pilihan
            </h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">Koleksi buku terbaik dan terpopuler bulan ini yang wajib Anda miliki</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-12">
            @foreach($featuredBooks->take(4) as $index => $book)
            <div class="group relative" style="animation: fadeInUp 0.5s ease-out {{ $index * 0.15 }}s both;">
                <!-- Card -->
                <div class="bg-white rounded-3xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden border-2 border-transparent hover:border-amber-300 transform hover:-translate-y-3">
                    <!-- Rank Badge -->
                    @if($index < 3)
                    <div class="absolute top-4 left-4 z-20">
                        <div class="w-10 h-10 bg-gradient-to-br {{ $index == 0 ? 'from-yellow-400 to-amber-500' : ($index == 1 ? 'from-gray-300 to-gray-400' : 'from-amber-600 to-amber-700') }} rounded-full flex items-center justify-center shadow-lg">
                            <span class="text-white font-bold text-sm">#{{ $index + 1 }}</span>
                        </div>
                    </div>
                    @endif
                    
                    <!-- Image -->
                    <a href="{{ route('books.show', $book->slug) }}" class="block relative overflow-hidden">
                        @if($book->image)
                            <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" 
                                class="w-full h-72 object-cover transition-all duration-700 group-hover:scale-110">
                        @else
                            <div class="w-full h-72 bg-gradient-to-br from-amber-50 via-amber-100 to-amber-50 flex items-center justify-center">
                                <i class="fas fa-book text-7xl text-amber-200 group-hover:text-amber-300 transition"></i>
                            </div>
                        @endif
                        <!-- Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end">
                            <div class="p-4 text-white">
                                <span class="flex items-center gap-2 text-sm font-medium">
                                    <i class="fas fa-eye"></i> Lihat Detail
                                </span>
                            </div>
                        </div>
                    </a>
                    
                    <div class="p-6">
                        <span class="inline-flex items-center gap-1 text-xs px-3 py-1 bg-gradient-to-r from-amber-100 to-amber-200 text-amber-800 rounded-full font-semibold">
                            <i class="fas fa-bookmark text-amber-600"></i>
                            {{ $book->category->name }}
                        </span>
                        <a href="{{ route('books.show', $book->slug) }}">
                            <h3 class="text-lg font-bold text-gray-800 mt-3 mb-2 hover:text-amber-700 transition line-clamp-2 min-h-[3.5rem]">
                                {{ $book->title }}
                            </h3>
                        </a>
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-2xl font-bold bg-gradient-to-r from-amber-600 to-amber-800 bg-clip-text text-transparent">
                                Rp {{ number_format($book->price, 0, ',', '.') }}
                            </span>
                            <span class="text-xs px-2 py-1 bg-green-100 text-green-700 rounded-full font-medium">
                                <i class="fas fa-check-circle mr-1"></i>Stok: {{ $book->stock }}
                            </span>
                        </div>
                        <form action="{{ route('cart.add', $book) }}" method="POST">
                            @csrf
                            @if($book->stock > 0)
                                <button type="submit" class="w-full bg-gradient-to-r from-amber-600 to-amber-800 hover:from-amber-700 hover:to-amber-900 text-white py-3 rounded-xl transition-all duration-300 font-bold shadow-md hover:shadow-lg transform hover:scale-[1.02] flex items-center justify-center gap-2">
                                    <i class="fas fa-cart-plus"></i>
                                    <span>Tambah ke Keranjang</span>
                                </button>
                            @else
                                <button disabled class="w-full bg-gray-300 text-gray-500 py-3 rounded-xl cursor-not-allowed font-semibold">
                                    <i class="fas fa-times-circle mr-2"></i>Stok Habis
                                </button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center">
            <a href="#catalog" class="group inline-flex items-center gap-3 bg-gradient-to-r from-amber-700 to-amber-900 text-white px-10 py-4 rounded-2xl font-bold text-lg transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-1">
                <i class="fas fa-book-open text-xl"></i>
                <span>Lihat Semua Buku</span>
                <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
            </a>
        </div>
    </div>
</div>

<!-- Categories Section - Enhanced -->
<div class="py-20 bg-gradient-to-br from-amber-50 via-white to-amber-50 relative overflow-hidden">
    <!-- Background Decorations -->
    <div class="absolute top-0 left-0 w-96 h-96 bg-amber-200/20 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2"></div>
    <div class="absolute bottom-0 right-0 w-80 h-80 bg-amber-300/20 rounded-full blur-3xl translate-x-1/2 translate-y-1/2"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="text-center mb-12">
            <span class="inline-block px-4 py-2 bg-amber-100 text-amber-800 rounded-full text-sm font-bold mb-4">
                <i class="fas fa-compass mr-2"></i>Eksplorasi
            </span>
            <h2 class="text-4xl lg:text-5xl font-bold text-amber-900 mb-4">
                <i class="fas fa-th-large text-amber-600"></i> Kategori Buku
            </h2>
            <p class="text-gray-600 text-lg max-w-2xl mx-auto">Jelajahi buku berdasarkan kategori favorit Anda dan temukan bacaan yang sempurna</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
            @foreach($categories as $index => $category)
            <a href="{{ route('home', ['category' => $category->id]) }}" class="group" style="animation: fadeInUp 0.5s ease-out {{ $index * 0.1 }}s both;">
                <div class="relative bg-white rounded-3xl p-8 shadow-lg hover:shadow-2xl transition-all duration-500 border-2 {{ request('category') == $category->id ? 'border-amber-500 ring-4 ring-amber-200' : 'border-amber-100 hover:border-amber-400' }} text-center transform hover:-translate-y-3 hover:rotate-1 overflow-hidden">
                    <!-- Background Gradient on Hover -->
                    <div class="absolute inset-0 bg-gradient-to-br from-amber-100 to-amber-200 opacity-0 group-hover:opacity-100 transition-all duration-500"></div>
                    
                    <div class="relative z-10">
                        <div class="w-20 h-20 bg-gradient-to-br {{ request('category') == $category->id ? 'from-amber-400 to-amber-500' : 'from-amber-100 to-amber-200' }} rounded-2xl flex items-center justify-center mx-auto mb-4 group-hover:from-amber-300 group-hover:to-amber-400 transition-all duration-300 shadow-lg group-hover:shadow-xl transform group-hover:scale-110 group-hover:rotate-6">
                            @php
                                $icons = ['fas fa-book', 'fas fa-book-open', 'fas fa-bookmark', 'fas fa-feather-alt', 'fas fa-scroll', 'fas fa-atlas', 'fas fa-journal-whills'];
                                $icon = $icons[$index % count($icons)];
                            @endphp
                            <i class="{{ $icon }} text-3xl text-amber-800"></i>
                        </div>
                        <h3 class="font-bold {{ request('category') == $category->id ? 'text-amber-800' : 'text-gray-800' }} text-lg mb-2 group-hover:text-amber-900 transition">
                            {{ $category->name }}
                        </h3>
                        <p class="text-sm text-gray-500 group-hover:text-amber-700 transition">
                            <span class="font-bold">{{ $category->books_count }}</span> buku
                        </p>
                    </div>
                    
                    <!-- Arrow indicator -->
                    <div class="absolute bottom-4 right-4 opacity-0 group-hover:opacity-100 transition-all duration-300 transform translate-x-2 group-hover:translate-x-0">
                        <i class="fas fa-arrow-right text-amber-600"></i>
                    </div>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>

<!-- Category Books Section - Shows when category is selected -->
@if($selectedCategory)
<div id="category-books" class="py-16 bg-gradient-to-br from-amber-100 via-amber-50 to-white">
    <div class="container mx-auto px-4">
        <!-- Header dengan animasi -->
        <div class="text-center mb-12 relative">
            <div class="absolute inset-0 flex items-center justify-center opacity-10">
                <i class="fas fa-book-open text-[200px] text-amber-600"></i>
            </div>
            <div class="relative z-10">
                <span class="inline-block px-6 py-2 bg-amber-600 text-white rounded-full text-sm font-bold mb-4 shadow-lg animate-bounce">
                    <i class="fas fa-bookmark mr-2"></i>Kategori Terpilih
                </span>
                <h2 class="text-4xl lg:text-6xl font-bold text-amber-900 mb-4">
                    {{ $selectedCategory->name }}
                </h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">
                    Menampilkan <span class="font-bold text-amber-700">{{ $featuredBooks->count() }}</span> buku dalam kategori ini
                </p>
                <a href="{{ route('home') }}" class="inline-flex items-center mt-6 text-amber-700 hover:text-amber-900 font-semibold transition group">
                    <i class="fas fa-arrow-left mr-2 transform group-hover:-translate-x-1 transition"></i>
                    Lihat Semua Kategori
                </a>
            </div>
        </div>

        @if($featuredBooks->count() > 0)
        <!-- Books Grid dengan efek hover keren -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            @foreach($featuredBooks as $book)
            <div class="group relative">
                <!-- Card dengan efek 3D -->
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden border-2 border-transparent hover:border-amber-300 transform hover:-translate-y-3 hover:rotate-1">
                    <!-- Badge Kategori -->
                    <div class="absolute top-4 left-4 z-20">
                        <span class="px-3 py-1 bg-gradient-to-r from-amber-500 to-amber-600 text-white text-xs font-bold rounded-full shadow-lg">
                            {{ $book->category->name }}
                        </span>
                    </div>
                    
                    <!-- Stock Badge -->
                    <div class="absolute top-4 right-4 z-20">
                        @if($book->stock > 5)
                            <span class="px-3 py-1 bg-green-500 text-white text-xs font-bold rounded-full shadow-lg">
                                <i class="fas fa-check-circle mr-1"></i>Tersedia
                            </span>
                        @elseif($book->stock > 0)
                            <span class="px-3 py-1 bg-yellow-500 text-white text-xs font-bold rounded-full shadow-lg">
                                <i class="fas fa-exclamation-circle mr-1"></i>Sisa {{ $book->stock }}
                            </span>
                        @else
                            <span class="px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-full shadow-lg">
                                <i class="fas fa-times-circle mr-1"></i>Habis
                            </span>
                        @endif
                    </div>

                    <!-- Image dengan overlay gradient -->
                    <a href="{{ route('books.show', $book->slug) }}" class="block relative overflow-hidden">
                        @if($book->image)
                            <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" 
                                class="w-full h-72 object-cover transition-all duration-700 group-hover:scale-110">
                        @else
                            <div class="w-full h-72 bg-gradient-to-br from-amber-100 via-amber-50 to-white flex items-center justify-center">
                                <i class="fas fa-book text-8xl text-amber-200 group-hover:text-amber-300 transition"></i>
                            </div>
                        @endif
                        <!-- Overlay gradient on hover -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end">
                            <div class="p-4 text-white transform translate-y-4 group-hover:translate-y-0 transition-all duration-300">
                                <p class="text-sm font-medium"><i class="fas fa-eye mr-2"></i>Lihat Detail</p>
                            </div>
                        </div>
                    </a>

                    <!-- Content -->
                    <div class="p-6">
                        <!-- Author -->
                        <div class="flex items-center text-gray-500 text-sm mb-2">
                            <i class="fas fa-user-edit mr-2 text-amber-500"></i>
                            <span>{{ $book->author ?? 'Unknown Author' }}</span>
                        </div>

                        <!-- Title -->
                        <a href="{{ route('books.show', $book->slug) }}">
                            <h3 class="text-xl font-bold text-gray-800 mb-3 line-clamp-2 min-h-[3.5rem] group-hover:text-amber-700 transition">
                                {{ $book->title }}
                            </h3>
                        </a>

                        <!-- Description -->
                        <p class="text-gray-500 text-sm mb-4 line-clamp-2">
                            {{ Str::limit($book->description, 80) }}
                        </p>

                        <!-- Book Details -->
                        <div class="flex items-center gap-4 text-xs text-gray-400 mb-4">
                            @if($book->pages)
                            <span><i class="fas fa-file-alt mr-1"></i>{{ $book->pages }} hal</span>
                            @endif
                            @if($book->publication_year)
                            <span><i class="fas fa-calendar mr-1"></i>{{ $book->publication_year }}</span>
                            @endif
                        </div>

                        <!-- Price dengan efek -->
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <span class="text-3xl font-bold bg-gradient-to-r from-amber-600 to-amber-800 bg-clip-text text-transparent">
                                    Rp {{ number_format($book->price, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <!-- Add to Cart Button -->
                        <form action="{{ route('cart.add', $book) }}" method="POST">
                            @csrf
                            @if($book->stock > 0)
                                <button type="submit" class="w-full bg-gradient-to-r from-amber-600 to-amber-800 hover:from-amber-700 hover:to-amber-900 text-white py-4 rounded-xl transition-all duration-300 font-bold shadow-lg hover:shadow-xl transform hover:scale-[1.02] flex items-center justify-center gap-2">
                                    <i class="fas fa-cart-plus text-lg"></i>
                                    <span>Tambah ke Keranjang</span>
                                </button>
                            @else
                                <button disabled class="w-full bg-gray-300 text-gray-500 py-4 rounded-xl cursor-not-allowed font-bold">
                                    <i class="fas fa-times-circle mr-2"></i>Stok Habis
                                </button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- View All Button -->
        <div class="text-center mt-12">
            <a href="{{ route('home') }}#catalog" class="inline-flex items-center gap-3 bg-gradient-to-r from-amber-700 to-amber-900 text-white px-10 py-4 rounded-xl font-bold text-lg transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-1 hover:scale-105">
                <i class="fas fa-book-open text-xl"></i>
                <span>Lihat Koleksi Lainnya</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        @else
        <!-- Empty State -->
        <div class="bg-white rounded-3xl shadow-xl p-12 text-center max-w-lg mx-auto border-2 border-amber-100">
            <div class="w-32 h-32 bg-gradient-to-br from-amber-100 to-amber-200 rounded-full flex items-center justify-center mx-auto mb-6">
                <i class="fas fa-book-open text-5xl text-amber-400"></i>
            </div>
            <h3 class="text-2xl font-bold text-gray-800 mb-3">Belum Ada Buku</h3>
            <p class="text-gray-500 mb-6">Maaf, belum ada buku dalam kategori <span class="font-bold text-amber-700">{{ $selectedCategory->name }}</span>.</p>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2 bg-gradient-to-r from-amber-600 to-amber-800 text-white px-8 py-3 rounded-xl font-bold transition-all hover:shadow-lg">
                <i class="fas fa-arrow-left"></i>
                <span>Kembali ke Beranda</span>
            </a>
        </div>
        @endif
    </div>
</div>
@endif

<!-- CTA Section - Enhanced -->
<div class="py-24 bg-gradient-to-br from-amber-900 via-amber-800 to-amber-900 text-white relative overflow-hidden">
    <!-- Animated Background -->
    <div class="absolute inset-0 bg-black opacity-20"></div>
    <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <!-- Floating Elements -->
    <div class="absolute top-10 left-10 opacity-10 animate-float-slow">
        <i class="fas fa-book text-6xl text-white"></i>
    </div>
    <div class="absolute bottom-10 right-10 opacity-10 animate-float-medium">
        <i class="fas fa-book-open text-7xl text-white"></i>
    </div>
    <div class="absolute top-1/2 left-20 opacity-10 animate-float-fast">
        <i class="fas fa-star text-4xl text-white"></i>
    </div>
    <div class="absolute top-20 right-1/4 opacity-10 animate-float-slow">
        <i class="fas fa-bookmark text-5xl text-white"></i>
    </div>
    
    <!-- Glowing Orbs -->
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-amber-500/20 rounded-full blur-3xl"></div>
    <div class="absolute bottom-0 right-1/4 w-72 h-72 bg-amber-400/20 rounded-full blur-3xl"></div>
    
    <div class="container mx-auto px-4 relative z-10">
        <div class="max-w-4xl mx-auto text-center">
            <!-- Badge -->
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full mb-8 border border-white/20">
                <i class="fas fa-rocket text-amber-300"></i>
                <span class="text-amber-100 text-sm font-medium">Bergabung Sekarang</span>
            </div>
            
            <h2 class="text-4xl lg:text-6xl font-bold mb-6 leading-tight">
                Siap Memulai <br>
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-200 via-amber-300 to-amber-200">Petualangan Membaca?</span>
            </h2>
            <p class="text-xl mb-10 text-amber-100 max-w-2xl mx-auto leading-relaxed">
                Daftar sekarang dan dapatkan akses ke ribuan koleksi buku terbaik dengan penawaran eksklusif khusus untuk member baru.
            </p>
            
            <!-- Features -->
            <div class="flex flex-wrap justify-center gap-6 mb-10">
                <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full">
                    <i class="fas fa-check-circle text-green-400"></i>
                    <span class="text-sm">Gratis Ongkir</span>
                </div>
                <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full">
                    <i class="fas fa-check-circle text-green-400"></i>
                    <span class="text-sm">Diskon 20% Member</span>
                </div>
                <div class="flex items-center gap-2 bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full">
                    <i class="fas fa-check-circle text-green-400"></i>
                    <span class="text-sm">Akses Eksklusif</span>
                </div>
            </div>
            
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                @guest
                    <a href="{{ route('register') }}" class="group bg-white text-amber-900 px-10 py-5 rounded-2xl font-bold text-lg hover:bg-amber-50 transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-2 flex items-center justify-center gap-3">
                        <i class="fas fa-user-plus group-hover:rotate-12 transition-transform"></i>
                        <span>Daftar Sekarang</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                    <a href="{{ route('login') }}" class="group bg-transparent border-2 border-white/50 backdrop-blur-sm text-white px-10 py-5 rounded-2xl font-bold text-lg hover:bg-white hover:text-amber-900 transition-all duration-300 shadow-lg flex items-center justify-center gap-3">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Login</span>
                    </a>
                @else
                    <a href="#catalog" class="group bg-white text-amber-900 px-10 py-5 rounded-2xl font-bold text-lg hover:bg-amber-50 transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-2 flex items-center justify-center gap-3">
                        <i class="fas fa-shopping-cart group-hover:scale-110 transition-transform"></i>
                        <span>Mulai Belanja</span>
                        <i class="fas fa-arrow-right group-hover:translate-x-1 transition-transform"></i>
                    </a>
                @endguest
            </div>
        </div>
    </div>
</div>
    </div>
</div>

<!-- Full Catalog Section -->
<div id="catalog" class="py-16 bg-gradient-to-b from-white via-amber-50/30 to-white">
    <div class="container mx-auto px-4">
        <!-- Header dengan animasi -->
        <div class="text-center mb-12 relative">
            <div class="absolute inset-0 flex items-center justify-center opacity-5">
                <i class="fas fa-search text-[150px] text-amber-600"></i>
            </div>
            <div class="relative z-10">
                <span class="inline-block px-4 py-2 bg-amber-100 text-amber-800 rounded-full text-sm font-bold mb-4">
                    <i class="fas fa-compass mr-2"></i>Jelajahi Koleksi
                </span>
                <h2 class="text-4xl lg:text-5xl font-bold text-amber-900 mb-4">
                    <i class="fas fa-book-open text-amber-600"></i> Semua Koleksi Buku
                </h2>
                <p class="text-gray-600 text-lg max-w-2xl mx-auto">Temukan buku yang Anda cari dari koleksi lengkap kami dengan fitur pencarian canggih</p>
            </div>
        </div>

        <!-- Search and Filter - Redesigned -->
        <div class="bg-white rounded-2xl shadow-xl p-8 mb-10 border-2 border-amber-100 relative overflow-hidden">
            <!-- Background decoration -->
            <div class="absolute top-0 right-0 w-64 h-64 bg-gradient-to-br from-amber-100/50 to-transparent rounded-full -mr-32 -mt-32"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-gradient-to-tr from-amber-100/50 to-transparent rounded-full -ml-24 -mb-24"></div>
            
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-6">
                    <div class="w-12 h-12 bg-gradient-to-br from-amber-500 to-amber-700 rounded-xl flex items-center justify-center shadow-lg">
                        <i class="fas fa-search text-white text-lg"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 text-lg">Cari Buku</h3>
                        <p class="text-sm text-gray-500">Temukan buku berdasarkan judul, penulis, atau kategori</p>
                    </div>
                </div>

                <form method="GET" action="{{ route('home') }}#catalog" class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-12 gap-4">
                        <!-- Search Input -->
                        <div class="md:col-span-5 relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-book text-amber-400"></i>
                            </div>
                            <input type="text" name="search" value="{{ request('search') }}" 
                                placeholder="Ketik judul buku atau nama penulis..." 
                                class="w-full pl-12 pr-4 py-4 border-2 border-amber-200 rounded-xl focus:ring-4 focus:ring-amber-100 focus:border-amber-500 transition-all duration-300 text-gray-700 placeholder-gray-400 bg-amber-50/50">
                        </div>
                        
                        <!-- Category Select -->
                        <div class="md:col-span-4 relative">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                                <i class="fas fa-th-large text-amber-400"></i>
                            </div>
                            <select name="category" class="w-full pl-12 pr-4 py-4 border-2 border-amber-200 rounded-xl focus:ring-4 focus:ring-amber-100 focus:border-amber-500 transition-all duration-300 text-gray-700 bg-amber-50/50 appearance-none cursor-pointer">
                                <option value="">🏷️ Semua Kategori</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }} ({{ $category->books_count }} buku)
                                    </option>
                                @endforeach
                            </select>
                            <div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
                                <i class="fas fa-chevron-down text-amber-400"></i>
                            </div>
                        </div>
                        
                        <!-- Search Button -->
                        <div class="md:col-span-3 flex gap-2">
                            <button type="submit" class="flex-1 bg-gradient-to-r from-amber-600 to-amber-800 hover:from-amber-700 hover:to-amber-900 text-white py-4 px-6 rounded-xl transition-all duration-300 font-bold shadow-lg hover:shadow-xl transform hover:scale-[1.02] flex items-center justify-center gap-2">
                                <i class="fas fa-search"></i>
                                <span>Cari</span>
                            </button>
                            @if(request('search') || request('category'))
                            <a href="{{ route('home') }}#catalog" class="bg-gray-100 hover:bg-gray-200 text-gray-600 py-4 px-4 rounded-xl transition-all duration-300 flex items-center justify-center" title="Reset Pencarian">
                                <i class="fas fa-times"></i>
                            </a>
                            @endif
                        </div>
                    </div>

                    <!-- Quick Category Tags -->
                    <div class="flex flex-wrap gap-2 pt-4 border-t border-amber-100">
                        <span class="text-sm text-gray-500 mr-2 flex items-center"><i class="fas fa-tags mr-1"></i>Kategori Populer:</span>
                        @foreach($categories->take(5) as $cat)
                        <a href="{{ route('home', ['category' => $cat->id]) }}#catalog" 
                           class="px-4 py-2 rounded-full text-sm font-medium transition-all duration-300 {{ request('category') == $cat->id ? 'bg-amber-600 text-white shadow-md' : 'bg-amber-100 text-amber-800 hover:bg-amber-200' }}">
                            {{ $cat->name }}
                        </a>
                        @endforeach
                    </div>
                </form>
            </div>
        </div>

        <!-- Search Results Info -->
        @if(request('search') || request('category'))
        <div class="bg-gradient-to-r from-amber-100 to-amber-50 rounded-xl p-6 mb-8 border border-amber-200">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="w-14 h-14 bg-white rounded-xl shadow-md flex items-center justify-center">
                        <i class="fas fa-filter text-2xl text-amber-600"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-amber-900 text-lg">Hasil Pencarian</h3>
                        <p class="text-amber-700">
                            Ditemukan <span class="font-bold text-amber-900">{{ $featuredBooks->count() }}</span> buku
                            @if(request('search'))
                                untuk "<span class="font-bold">{{ request('search') }}</span>"
                            @endif
                            @if(request('category'))
                                dalam kategori <span class="font-bold">{{ $categories->firstWhere('id', request('category'))->name ?? '' }}</span>
                            @endif
                        </p>
                    </div>
                </div>
                <a href="{{ route('home') }}#catalog" class="inline-flex items-center gap-2 px-5 py-3 bg-white hover:bg-amber-50 text-amber-800 rounded-xl font-semibold transition shadow-md hover:shadow-lg">
                    <i class="fas fa-redo"></i>
                    <span>Reset Filter</span>
                </a>
            </div>
        </div>
        @else
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-bold text-amber-900">
                        <i class="fas fa-fire text-orange-500 mr-2"></i>Koleksi Terbaru
                    </h3>
                    <p class="text-gray-500 mt-1">Menampilkan {{ $featuredBooks->count() }} buku terbaru</p>
                </div>
            </div>
        </div>
        @endif

        <!-- Books Grid - Enhanced Design -->
        @if($featuredBooks->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8 mb-10">
            @foreach($featuredBooks as $index => $book)
            <div class="group relative" style="animation: fadeInUp 0.5s ease-out {{ $index * 0.1 }}s both;">
                <div class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition-all duration-500 overflow-hidden border-2 border-transparent hover:border-amber-300 transform hover:-translate-y-2">
                    <!-- Badge -->
                    <div class="absolute top-4 left-4 z-20 flex flex-col gap-2">
                        <span class="px-3 py-1 bg-gradient-to-r from-amber-500 to-amber-600 text-white text-xs font-bold rounded-full shadow-lg">
                            {{ $book->category->name }}
                        </span>
                        @if($index < 3 && !request('search') && !request('category'))
                        <span class="px-3 py-1 bg-gradient-to-r from-red-500 to-pink-500 text-white text-xs font-bold rounded-full shadow-lg animate-pulse">
                            <i class="fas fa-fire mr-1"></i>HOT
                        </span>
                        @endif
                    </div>
                    
                    <!-- Stock Badge -->
                    <div class="absolute top-4 right-4 z-20">
                        @if($book->stock > 10)
                            <span class="px-3 py-1 bg-green-500 text-white text-xs font-bold rounded-full shadow-lg">
                                <i class="fas fa-check mr-1"></i>Tersedia
                            </span>
                        @elseif($book->stock > 0)
                            <span class="px-3 py-1 bg-yellow-500 text-white text-xs font-bold rounded-full shadow-lg">
                                <i class="fas fa-clock mr-1"></i>Sisa {{ $book->stock }}
                            </span>
                        @else
                            <span class="px-3 py-1 bg-red-500 text-white text-xs font-bold rounded-full shadow-lg">
                                <i class="fas fa-times mr-1"></i>Habis
                            </span>
                        @endif
                    </div>

                    <!-- Image -->
                    <a href="{{ route('books.show', $book->slug) }}" class="block relative overflow-hidden">
                        @if($book->image)
                            <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" 
                                class="w-full h-72 object-cover transition-all duration-700 group-hover:scale-110">
                        @else
                            <div class="w-full h-72 bg-gradient-to-br from-amber-100 via-amber-50 to-white flex items-center justify-center">
                                <i class="fas fa-book text-7xl text-amber-200 group-hover:text-amber-300 transition"></i>
                            </div>
                        @endif
                        <!-- Hover Overlay -->
                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/40 to-transparent opacity-0 group-hover:opacity-100 transition-all duration-300 flex items-end">
                            <div class="p-5 text-white w-full">
                                <p class="text-sm mb-2 line-clamp-2">{{ Str::limit($book->description, 100) }}</p>
                                <span class="inline-flex items-center text-amber-300 font-semibold">
                                    <i class="fas fa-eye mr-2"></i>Lihat Detail
                                </span>
                            </div>
                        </div>
                    </a>

                    <!-- Content -->
                    <div class="p-5">
                        <!-- Author -->
                        <div class="flex items-center text-gray-500 text-sm mb-2">
                            <i class="fas fa-user-edit mr-2 text-amber-500"></i>
                            <span class="truncate">{{ $book->author ?? 'Unknown Author' }}</span>
                        </div>

                        <!-- Title -->
                        <a href="{{ route('books.show', $book->slug) }}">
                            <h3 class="text-lg font-bold text-gray-800 mb-3 line-clamp-2 min-h-[3.5rem] group-hover:text-amber-700 transition">
                                {{ $book->title }}
                            </h3>
                        </a>

                        <!-- Book Info -->
                        <div class="flex items-center gap-3 text-xs text-gray-400 mb-4">
                            @if($book->pages)
                            <span class="flex items-center"><i class="fas fa-file-alt mr-1"></i>{{ $book->pages }} hal</span>
                            @endif
                            @if($book->publication_year)
                            <span class="flex items-center"><i class="fas fa-calendar mr-1"></i>{{ $book->publication_year }}</span>
                            @endif
                        </div>

                        <!-- Price -->
                        <div class="flex items-center justify-between mb-4">
                            <span class="text-2xl font-bold bg-gradient-to-r from-amber-600 to-amber-800 bg-clip-text text-transparent">
                                Rp {{ number_format($book->price, 0, ',', '.') }}
                            </span>
                        </div>

                        <!-- Action Button -->
                        @auth
                            <form action="{{ route('cart.add', $book) }}" method="POST">
                                @csrf
                                @if($book->stock > 0)
                                    <button type="submit" class="w-full bg-gradient-to-r from-amber-600 to-amber-800 hover:from-amber-700 hover:to-amber-900 text-white py-3 rounded-xl transition-all duration-300 font-bold shadow-lg hover:shadow-xl transform hover:scale-[1.02] flex items-center justify-center gap-2">
                                        <i class="fas fa-cart-plus"></i>
                                        <span>Tambah ke Keranjang</span>
                                    </button>
                                @else
                                    <button disabled class="w-full bg-gray-300 text-gray-500 py-3 rounded-xl cursor-not-allowed font-bold">
                                        <i class="fas fa-times-circle mr-2"></i>Stok Habis
                                    </button>
                                @endif
                            </form>
                        @else
                            @if($book->stock > 0)
                                <a href="{{ route('login') }}" class="w-full bg-gradient-to-r from-amber-600 to-amber-800 hover:from-amber-700 hover:to-amber-900 text-white py-3 rounded-xl transition-all duration-300 font-bold shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                                    <i class="fas fa-sign-in-alt"></i>
                                    <span>Login untuk Membeli</span>
                                </a>
                            @else
                                <button disabled class="w-full bg-gray-300 text-gray-500 py-3 rounded-xl cursor-not-allowed font-bold">
                                    <i class="fas fa-times-circle mr-2"></i>Stok Habis
                                </button>
                            @endif
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- View All Button -->
        <div class="text-center">
            <a href="{{ route('books.index') }}" class="inline-flex items-center gap-3 bg-gradient-to-r from-amber-700 to-amber-900 text-white px-10 py-4 rounded-xl font-bold text-lg transition-all duration-300 shadow-lg hover:shadow-2xl transform hover:-translate-y-1 hover:scale-105">
                <i class="fas fa-th-large text-xl"></i>
                <span>Lihat Semua Koleksi</span>
                <i class="fas fa-arrow-right"></i>
            </a>
        </div>
        @else
        <!-- Empty State - Enhanced -->
        <div class="bg-gradient-to-br from-amber-50 to-white rounded-3xl shadow-xl p-12 text-center border-2 border-amber-100 max-w-lg mx-auto">
            <div class="w-32 h-32 bg-gradient-to-br from-amber-100 to-amber-200 rounded-full flex items-center justify-center mx-auto mb-6 animate-bounce">
                <i class="fas fa-search text-5xl text-amber-400"></i>
            </div>
            <h3 class="text-2xl font-bold text-amber-900 mb-3">Buku Tidak Ditemukan</h3>
            <p class="text-gray-600 mb-6">
                Maaf, tidak ada buku yang sesuai dengan pencarian 
                @if(request('search'))
                "<span class="font-bold text-amber-700">{{ request('search') }}</span>"
                @endif
            </p>
            <div class="flex flex-col sm:flex-row gap-3 justify-center">
                <a href="{{ route('home') }}#catalog" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-amber-600 to-amber-800 text-white px-6 py-3 rounded-xl font-bold transition-all hover:shadow-lg">
                    <i class="fas fa-redo"></i>
                    <span>Reset Pencarian</span>
                </a>
                <a href="{{ route('home') }}" class="inline-flex items-center justify-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-6 py-3 rounded-xl font-bold transition-all">
                    <i class="fas fa-home"></i>
                    <span>Kembali ke Beranda</span>
                </a>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    /* Hero Animations */
    @keyframes float-slow {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(5deg); }
    }
    
    @keyframes float-medium {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-15px) rotate(-5deg); }
    }
    
    @keyframes float-fast {
        0%, 100% { transform: translateY(0) rotate(0deg); }
        50% { transform: translateY(-10px) rotate(3deg); }
    }
    
    @keyframes gradient {
        0%, 100% { background-position: 0% 50%; }
        50% { background-position: 100% 50%; }
    }
    
    @keyframes book-float-1 {
        0%, 100% { transform: rotate(-6deg) translateY(0); }
        50% { transform: rotate(-8deg) translateY(-5px); }
    }
    
    @keyframes book-float-2 {
        0%, 100% { transform: rotate(3deg) translateY(0); }
        50% { transform: rotate(5deg) translateY(-8px); }
    }
    
    @keyframes book-float-3 {
        0%, 100% { transform: rotate(0deg) translateY(0); }
        50% { transform: rotate(-2deg) translateY(-10px); }
    }
    
    @keyframes bounce-slow {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    @keyframes bounce-slow-reverse {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(10px); }
    }
    
    @keyframes pulse-slow {
        0%, 100% { opacity: 0.3; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(1.1); }
    }
    
    @keyframes fade-in-down {
        from { opacity: 0; transform: translateY(-20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    @keyframes fade-in-up {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
    
    .animate-float-slow { animation: float-slow 6s ease-in-out infinite; }
    .animate-float-medium { animation: float-medium 5s ease-in-out infinite; }
    .animate-float-fast { animation: float-fast 4s ease-in-out infinite; }
    .animate-gradient { 
        background-size: 200% auto;
        animation: gradient 3s ease infinite; 
    }
    .animate-book-float-1 { animation: book-float-1 4s ease-in-out infinite; }
    .animate-book-float-2 { animation: book-float-2 5s ease-in-out infinite; }
    .animate-book-float-3 { animation: book-float-3 6s ease-in-out infinite; }
    .animate-bounce-slow { animation: bounce-slow 3s ease-in-out infinite; }
    .animate-bounce-slow-reverse { animation: bounce-slow-reverse 3s ease-in-out infinite; }
    .animate-pulse-slow { animation: pulse-slow 4s ease-in-out infinite; }
    .animate-fade-in-down { animation: fade-in-down 1s ease-out; }
    .animate-fade-in-up { animation: fade-in-up 1s ease-out 0.3s both; }
    
    /* Scroll animations */
    .scroll-animate {
        opacity: 0;
        transform: translateY(30px);
        transition: all 0.6s ease-out;
    }
    
    .scroll-animate.visible {
        opacity: 1;
        transform: translateY(0);
    }
</style>
@endpush

@push('scripts')
<script>
    // Smooth scroll to category section when category is selected
    document.addEventListener('DOMContentLoaded', function() {
        @if($selectedCategory)
        const categorySection = document.getElementById('category-books');
        if (categorySection) {
            setTimeout(function() {
                categorySection.scrollIntoView({ 
                    behavior: 'smooth',
                    block: 'start'
                });
            }, 300);
        }
        @endif
        
        // Scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, observerOptions);
        
        document.querySelectorAll('.scroll-animate').forEach(el => {
            observer.observe(el);
        });
    });
</script>
@endpush
