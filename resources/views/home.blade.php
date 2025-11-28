@extends('layouts.app')

@section('title', 'Home - Litersmedia')

@section('content')
<!-- Hero Section -->
<div class="relative bg-gradient-to-r from-amber-900 via-amber-800 to-amber-900 text-white overflow-hidden">
    <div class="absolute inset-0 bg-black opacity-20"></div>
    <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <div class="container mx-auto px-4 py-24 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="text-center lg:text-left">
                <h1 class="text-5xl lg:text-6xl font-bold mb-6 leading-tight animate-fade-in">
                    Jelajahi Dunia <span class="text-amber-300">Literasi</span> Tanpa Batas
                </h1>
                <p class="text-xl lg:text-2xl mb-8 text-amber-100 leading-relaxed">
                    Platform media literasi terlengkap. Temukan buku, artikel, dan konten edukatif untuk memperkaya pengetahuan Anda.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                    <a href="#catalog" class="bg-white text-amber-900 px-8 py-4 rounded-lg font-bold text-lg hover:bg-amber-50 transition shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                        <i class="fas fa-book mr-2"></i>Lihat Katalog
                    </a>
                    <a href="{{ route('about') }}" class="bg-transparent border-2 border-white text-white px-8 py-4 rounded-lg font-bold text-lg hover:bg-white hover:text-amber-900 transition shadow-lg">
                        <i class="fas fa-info-circle mr-2"></i>Tentang Kami
                    </a>
                </div>
            </div>
            <div class="hidden lg:flex justify-center items-center">
                <div class="relative">
                    <div class="absolute inset-0 bg-amber-500 rounded-full blur-3xl opacity-20 animate-pulse"></div>
                    <div class="relative bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20">
                        <i class="fas fa-book-open text-9xl text-amber-200"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Section -->
<div class="bg-white py-12 shadow-md">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="text-center">
                <div class="text-4xl lg:text-5xl font-bold text-amber-800 mb-2">
                    <i class="fas fa-book"></i> {{ \App\Models\Book::count() }}+
                </div>
                <div class="text-gray-600 font-medium">Koleksi Buku</div>
            </div>
            <div class="text-center">
                <div class="text-4xl lg:text-5xl font-bold text-amber-800 mb-2">
                    <i class="fas fa-users"></i> 1000+
                </div>
                <div class="text-gray-600 font-medium">Pelanggan Puas</div>
            </div>
            <div class="text-center">
                <div class="text-4xl lg:text-5xl font-bold text-amber-800 mb-2">
                    <i class="fas fa-star"></i> 4.8
                </div>
                <div class="text-gray-600 font-medium">Rating</div>
            </div>
            <div class="text-center">
                <div class="text-4xl lg:text-5xl font-bold text-amber-800 mb-2">
                    <i class="fas fa-shipping-fast"></i> 24/7
                </div>
                <div class="text-gray-600 font-medium">Layanan</div>
            </div>
        </div>
    </div>
</div>

<!-- About Section -->
<div class="py-16 bg-gradient-to-br from-amber-50 via-white to-amber-50">
    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div class="order-2 lg:order-1">
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gradient-to-br from-amber-100 to-amber-200 rounded-2xl p-8 shadow-lg">
                        <i class="fas fa-book-reader text-5xl text-amber-800 mb-4"></i>
                        <h4 class="font-bold text-amber-900 text-lg">Mudah Diakses</h4>
                    </div>
                    <div class="bg-gradient-to-br from-amber-200 to-amber-300 rounded-2xl p-8 shadow-lg mt-8">
                        <i class="fas fa-shield-alt text-5xl text-amber-900 mb-4"></i>
                        <h4 class="font-bold text-amber-900 text-lg">Aman & Terpercaya</h4>
                    </div>
                    <div class="bg-gradient-to-br from-amber-300 to-amber-400 rounded-2xl p-8 shadow-lg -mt-8">
                        <i class="fas fa-truck text-5xl text-amber-900 mb-4"></i>
                        <h4 class="font-bold text-amber-900 text-lg">Pengiriman Cepat</h4>
                    </div>
                    <div class="bg-gradient-to-br from-amber-200 to-amber-300 rounded-2xl p-8 shadow-lg">
                        <i class="fas fa-tags text-5xl text-amber-900 mb-4"></i>
                        <h4 class="font-bold text-amber-900 text-lg">Harga Terjangkau</h4>
                    </div>
                </div>
            </div>
            <div class="order-1 lg:order-2">
                <h2 class="text-4xl lg:text-5xl font-bold text-amber-900 mb-6">
                    Mengapa Memilih Kami?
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
            <h2 class="text-4xl lg:text-5xl font-bold text-amber-900 mb-4">
                <i class="fas fa-star text-amber-600"></i> Buku Pilihan
            </h2>
            <p class="text-gray-600 text-lg">Koleksi buku terbaik dan terpopuler bulan ini</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            @foreach($featuredBooks->take(4) as $book)
            <div class="bg-white rounded-xl shadow-lg hover:shadow-2xl transition-all duration-300 border border-amber-100 overflow-hidden group">
                <a href="{{ route('books.show', $book->slug) }}" class="block overflow-hidden">
                    @if($book->image)
                        <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" 
                            class="w-full h-72 object-cover transition-transform duration-300 group-hover:scale-110">
                    @else
                        <div class="w-full h-72 bg-gradient-to-br from-amber-50 to-amber-100 flex items-center justify-center">
                            <i class="fas fa-book text-7xl text-amber-300"></i>
                        </div>
                    @endif
                </a>
                <div class="p-5">
                    <span class="text-xs px-3 py-1 bg-amber-100 text-amber-800 rounded-full font-medium">
                        {{ $book->category->name }}
                    </span>
                    <a href="{{ route('books.show', $book->slug) }}">
                        <h3 class="text-lg font-bold text-amber-900 mt-3 mb-2 hover:text-amber-700 transition line-clamp-2 min-h-[3.5rem]">
                            {{ $book->title }}
                        </h3>
                    </a>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-2xl font-bold text-amber-800">
                            Rp {{ number_format($book->price, 0, ',', '.') }}
                        </span>
                    </div>
                    <form action="{{ route('cart.add', $book) }}" method="POST">
                        @csrf
                        @if($book->stock > 0)
                            <button type="submit" class="w-full bg-amber-800 hover:bg-amber-900 text-white py-3 rounded-lg transition font-semibold shadow-md hover:shadow-lg">
                                <i class="fas fa-cart-plus mr-2"></i> Tambah ke Keranjang
                            </button>
                        @else
                            <button disabled class="w-full bg-gray-300 text-gray-500 py-3 rounded-lg cursor-not-allowed font-semibold">
                                Stok Habis
                            </button>
                        @endif
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center">
            <a href="#catalog" class="inline-block bg-amber-800 hover:bg-amber-900 text-white px-10 py-4 rounded-lg font-bold text-lg transition shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                <i class="fas fa-book-open mr-2"></i>Lihat Semua Buku
            </a>
        </div>
    </div>
</div>

<!-- Categories Section -->
<div class="py-16 bg-gradient-to-br from-amber-50 via-white to-amber-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl lg:text-5xl font-bold text-amber-900 mb-4">
                <i class="fas fa-th-large text-amber-600"></i> Kategori Buku
            </h2>
            <p class="text-gray-600 text-lg">Jelajahi buku berdasarkan kategori favorit Anda</p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6">
            @foreach($categories as $category)
            <a href="{{ route('home', ['category' => $category->id]) }}" class="group">
                <div class="bg-white rounded-xl p-8 shadow-lg hover:shadow-2xl transition-all duration-300 border-2 border-amber-100 hover:border-amber-400 text-center transform hover:-translate-y-2">
                    <div class="w-20 h-20 bg-gradient-to-br from-amber-100 to-amber-200 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:from-amber-200 group-hover:to-amber-300 transition">
                        <i class="fas fa-book text-3xl text-amber-800"></i>
                    </div>
                    <h3 class="font-bold text-gray-800 text-lg mb-2 group-hover:text-amber-800 transition">
                        {{ $category->name }}
                    </h3>
                    <p class="text-sm text-gray-600">{{ $category->books_count }} buku</p>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</div>

<!-- CTA Section -->
<div class="py-16 bg-gradient-to-r from-amber-900 via-amber-800 to-amber-900 text-white relative overflow-hidden">
    <div class="absolute inset-0 bg-black opacity-20"></div>
    <div class="absolute inset-0" style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23ffffff\' fill-opacity=\'0.05\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');"></div>
    
    <div class="container mx-auto px-4 text-center relative z-10">
        <h2 class="text-4xl lg:text-5xl font-bold mb-6">Siap Memulai Petualangan Membaca?</h2>
        <p class="text-xl mb-8 text-amber-100 max-w-2xl mx-auto">
            Daftar sekarang dan dapatkan akses ke ribuan koleksi buku terbaik
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            @guest
                <a href="{{ route('register') }}" class="bg-white text-amber-900 px-10 py-4 rounded-lg font-bold text-lg hover:bg-amber-50 transition shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <i class="fas fa-user-plus mr-2"></i>Daftar Sekarang
                </a>
                <a href="{{ route('login') }}" class="bg-transparent border-2 border-white text-white px-10 py-4 rounded-lg font-bold text-lg hover:bg-white hover:text-amber-900 transition shadow-lg">
                    <i class="fas fa-sign-in-alt mr-2"></i>Login
                </a>
            @else
                <a href="#catalog" class="bg-white text-amber-900 px-10 py-4 rounded-lg font-bold text-lg hover:bg-amber-50 transition shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <i class="fas fa-shopping-cart mr-2"></i>Mulai Belanja
                </a>
            @endguest
        </div>
    </div>
</div>

<!-- Full Catalog Section -->
<div id="catalog" class="py-16 bg-white">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-4xl lg:text-5xl font-bold text-amber-900 mb-4">
                <i class="fas fa-book-open text-amber-600"></i> Semua Koleksi Buku
            </h2>
            <p class="text-gray-600 text-lg">Temukan buku yang Anda cari dari koleksi lengkap kami</p>
        </div>

        <!-- Search and Filter -->
        <div class="bg-gradient-to-br from-amber-50 to-white rounded-xl shadow-lg p-6 mb-8 border border-amber-100">
        <form method="GET" action="{{ route('home') }}" class="flex flex-col md:flex-row gap-4">
            <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}" 
                    placeholder="Cari judul buku..." 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
            </div>
            <div class="w-full md:w-64">
                <select name="category" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-indigo-500 focus:border-indigo-500">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }} ({{ $category->books_count }})
                        </option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="bg-amber-800 hover:bg-amber-900 text-white px-6 py-2 rounded-lg transition">
                <i class="fas fa-search mr-2"></i> Cari
            </button>
        </form>
    </div>

    <!-- Books Grid -->
    <div class="mb-6">
        <h3 class="text-2xl font-bold text-amber-900 mb-4">
            Hasil Pencarian
        </h3>
        @if(request('search') || request('category'))
            <p class="text-sm text-gray-600 mb-4">
                Menampilkan hasil untuk: 
                @if(request('search'))
                    <span class="font-semibold">"{{ request('search') }}"</span>
                @endif
                @if(request('category'))
                    <span class="font-semibold">Kategori: {{ $categories->firstWhere('id', request('category'))->name ?? '' }}</span>
                @endif
            </p>
        @endif
    </div>

    @if($featuredBooks->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6 mb-8">
            @foreach($featuredBooks as $book)
            <div class="bg-white rounded-xl shadow-md hover:shadow-2xl transition-all duration-300 border border-amber-100 overflow-hidden group">
                <a href="{{ route('books.show', $book->slug) }}" class="block overflow-hidden">
                    @if($book->image)
                        <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" 
                            class="w-full h-64 object-cover transition-transform duration-300 group-hover:scale-110">
                    @else
                        <div class="w-full h-64 bg-gradient-to-br from-amber-50 to-amber-100 flex items-center justify-center">
                            <i class="fas fa-book text-6xl text-amber-300"></i>
                        </div>
                    @endif
                </a>
                <div class="p-5">
                    <span class="text-xs px-3 py-1 bg-amber-100 text-amber-800 rounded-full font-medium">
                        {{ $book->category->name }}
                    </span>
                    <a href="{{ route('books.show', $book->slug) }}">
                        <h3 class="text-lg font-bold text-amber-900 mt-3 mb-2 hover:text-amber-700 transition line-clamp-2">
                            {{ $book->title }}
                        </h3>
                    </a>
                    <p class="text-sm text-gray-600 mb-4 line-clamp-2">
                        {{ Str::limit($book->description, 80) }}
                    </p>
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-2xl font-bold text-amber-800">
                            Rp {{ number_format($book->price, 0, ',', '.') }}
                        </span>
                        <span class="text-sm px-2 py-1 bg-amber-50 text-amber-700 rounded-full font-medium">
                            Stok: {{ $book->stock }}
                        </span>
                    </div>
                    <form action="{{ route('cart.add', $book) }}" method="POST">
                        @csrf
                        @if($book->stock > 0)
                            <button type="submit" class="w-full bg-amber-800 hover:bg-amber-900 text-white py-3 rounded-lg transition font-semibold shadow-md hover:shadow-lg">
                                <i class="fas fa-cart-plus mr-2"></i> Tambah ke Keranjang
                            </button>
                        @else
                            <button disabled class="w-full bg-gray-300 text-gray-500 py-3 rounded-lg cursor-not-allowed font-semibold">
                                Stok Habis
                            </button>
                        @endif
                    </form>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Pagination -->
        <div class="mt-8">
            <div class="text-center mt-8">
                <a href="{{ route('books.index') }}" class="inline-block bg-gradient-to-r from-amber-500 via-amber-600 to-amber-800 text-white px-8 py-3 rounded-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                    <i class="fas fa-th me-2"></i>View All Books
                </a>
            </div>
        </div>
    @else
        <div class="bg-gradient-to-br from-amber-50 to-white rounded-2xl shadow-lg p-12 text-center border border-amber-100">
            <i class="fas fa-search text-6xl text-amber-300 mb-4"></i>
            <h3 class="text-2xl font-bold text-amber-900 mb-2">Buku Tidak Ditemukan</h3>
            <p class="text-gray-600 mb-6">Maaf, tidak ada buku yang sesuai dengan pencarian Anda.</p>
            <a href="{{ route('home') }}" class="inline-block bg-amber-800 hover:bg-amber-900 text-white px-6 py-3 rounded-lg font-semibold transition">
                <i class="fas fa-arrow-left mr-2"></i>Lihat Semua Buku
            </a>
        </div>
    @endif
</div>
@endsection
