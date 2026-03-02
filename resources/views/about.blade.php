@extends('layouts.app')

@section('title', 'Tentang Kami - Litersmedia')

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-r from-amber-800 via-amber-700 to-amber-900 py-16 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-10 left-10 text-6xl text-white"><i class="fas fa-book"></i></div>
        <div class="absolute top-20 right-20 text-4xl text-white"><i class="fas fa-book-reader"></i></div>
        <div class="absolute bottom-10 left-1/4 text-5xl text-white"><i class="fas fa-graduation-cap"></i></div>
        <div class="absolute bottom-20 right-1/3 text-3xl text-white"><i class="fas fa-lightbulb"></i></div>
    </div>
    <div class="container mx-auto px-4 relative">
        <div class="text-center">
            <span class="inline-flex items-center gap-2 bg-white/20 text-white px-4 py-2 rounded-full text-sm font-semibold mb-4">
                <i class="fas fa-info-circle"></i> Tentang Kami
            </span>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Selamat Datang di Litersmedia</h1>
            <p class="text-amber-100 text-lg max-w-2xl mx-auto">Toko buku online terpercaya yang menyediakan berbagai koleksi buku berkualitas untuk memenuhi kebutuhan membaca Anda</p>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    <!-- About Section (Clean Book Card) -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
        <div class="p-6 md:p-8">
            <div class="flex flex-col md:flex-row items-center gap-6">
                <!-- Illustration / Icon -->
                <div class="flex-shrink-0 w-40 h-40 rounded-lg bg-amber-50 flex items-center justify-center border-2 border-amber-100">
                    <!-- Simple SVG open book for consistent rendering -->
                    <svg width="96" height="96" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" class="text-amber-600">
                        <path d="M3 6.5C3 6.22386 3.22386 6 3.5 6H10.5C10.7761 6 11 6.22386 11 6.5V17.5C11 17.7761 10.7761 18 10.5 18H3.5C3.22386 18 3 17.7761 3 17.5V6.5Z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M13 6.5C13 6.22386 13.2239 6 13.5 6H20.5C20.7761 6 21 6.22386 21 6.5V17.5C21 17.7761 20.7761 18 20.5 18H13.5C13.2239 18 13 17.7761 13 17.5V6.5Z" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M11 6C9 6 7.5 7 6 7.5C4.5 8 3 8 3 8" stroke="currentColor" stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round" opacity="0.6"/>
                    </svg>
                </div>

                <!-- Text Content -->
                <div class="flex-1">
                    <h2 class="text-2xl md:text-3xl font-bold text-amber-900">Siapa Kami?</h2>
                    <p class="text-gray-600 mt-3">
                        Kami adalah toko buku online yang menyediakan koleksi buku berkualitas untuk segala kebutuhan pembaca. Kami memilih setiap judul dengan cermat dan berkomitmen memberi pelayanan terbaik.
                    </p>

                    <div class="mt-6 grid md:grid-cols-2 gap-4">
                        <div class="p-4 rounded-lg bg-amber-50 border border-amber-100">
                            <h4 class="font-semibold text-amber-900">Visi</h4>
                            <p class="text-gray-600 text-sm mt-2">Menjadi platform toko buku online terpercaya yang memberikan akses mudah kepada masyarakat untuk mendapatkan buku berkualitas.</p>
                        </div>

                        <div class="p-4 rounded-lg bg-amber-50 border border-amber-100">
                            <h4 class="font-semibold text-amber-900">Misi</h4>
                            <ul class="text-gray-600 text-sm mt-2 space-y-2 list-inside">
                                <li>• Menyediakan koleksi buku lengkap dan berkualitas</li>
                                <li>• Memberikan pelayanan terbaik kepada pelanggan</li>
                                <li>• Memudahkan akses terhadap buku-buku bermutu</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Why Choose Us -->
    <div class="bg-white rounded-2xl shadow-xl overflow-hidden mb-8">
        <div class="bg-gradient-to-r from-amber-100 to-amber-50 p-6 border-b-4 border-amber-500">
            <h2 class="text-xl font-bold text-amber-900 flex items-center gap-2">
                <i class="fas fa-star"></i> Mengapa Memilih Kami?
            </h2>
        </div>
        <div class="p-6 md:p-8">
            <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Feature 1 -->
                <div class="text-center p-6 rounded-xl border-2 border-amber-100 hover:border-amber-300 hover:shadow-lg transition group">
                    <div class="w-16 h-16 bg-gradient-to-br from-amber-500 to-amber-600 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition shadow-lg">
                        <i class="fas fa-book-open text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-amber-900 mb-2">Koleksi Lengkap</h3>
                    <p class="text-gray-500 text-sm">Berbagai kategori buku dari fiksi hingga non-fiksi</p>
                </div>
                
                <!-- Feature 2 -->
                <div class="text-center p-6 rounded-xl border-2 border-amber-100 hover:border-green-300 hover:shadow-lg transition group">
                    <div class="w-16 h-16 bg-gradient-to-br from-green-500 to-green-600 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition shadow-lg">
                        <i class="fas fa-tags text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-amber-900 mb-2">Harga Terjangkau</h3>
                    <p class="text-gray-500 text-sm">Harga kompetitif dengan kualitas terbaik</p>
                </div>
                
                <!-- Feature 3 -->
                <div class="text-center p-6 rounded-xl border-2 border-amber-100 hover:border-blue-300 hover:shadow-lg transition group">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition shadow-lg">
                        <i class="fas fa-shipping-fast text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-amber-900 mb-2">Pengiriman Cepat</h3>
                    <p class="text-gray-500 text-sm">Proses pengiriman yang cepat dan aman</p>
                </div>
                
                <!-- Feature 4 -->
                <div class="text-center p-6 rounded-xl border-2 border-amber-100 hover:border-purple-300 hover:shadow-lg transition group">
                    <div class="w-16 h-16 bg-gradient-to-br from-purple-500 to-purple-600 rounded-full flex items-center justify-center mx-auto mb-4 group-hover:scale-110 transition shadow-lg">
                        <i class="fas fa-headset text-white text-2xl"></i>
                    </div>
                    <h3 class="font-bold text-amber-900 mb-2">Layanan 24/7</h3>
                    <p class="text-gray-500 text-sm">Siap melayani pertanyaan Anda kapan saja</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Section -->
    <div class="grid md:grid-cols-4 gap-4 mb-8">
        <div class="bg-gradient-to-br from-amber-500 to-amber-600 rounded-2xl p-6 text-white text-center shadow-xl">
            <div class="text-4xl font-bold mb-2">1000+</div>
            <div class="text-amber-100">Judul Buku</div>
        </div>
        <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-2xl p-6 text-white text-center shadow-xl">
            <div class="text-4xl font-bold mb-2">5000+</div>
            <div class="text-green-100">Pelanggan Puas</div>
        </div>
        <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-2xl p-6 text-white text-center shadow-xl">
            <div class="text-4xl font-bold mb-2">50+</div>
            <div class="text-blue-100">Kategori Buku</div>
        </div>
        <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-2xl p-6 text-white text-center shadow-xl">
            <div class="text-4xl font-bold mb-2">24/7</div>
            <div class="text-purple-100">Customer Support</div>
        </div>
    </div>

    <!-- CTA Section -->
    <div class="bg-gradient-to-r from-amber-100 to-amber-50 rounded-2xl p-8 text-center">
        <h2 class="text-2xl font-bold text-amber-900 mb-4">Mulai Jelajahi Koleksi Buku Kami</h2>
        <p class="text-gray-600 mb-6 max-w-xl mx-auto">Temukan buku-buku terbaik untuk menemani waktu luang Anda. Dari novel hingga buku pengembangan diri, semuanya ada di sini.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="{{ url('/#catalog') }}" class="bg-gradient-to-r from-amber-600 to-amber-700 hover:from-amber-700 hover:to-amber-800 text-white px-8 py-3 rounded-xl font-bold flex items-center gap-2 transition hover:-translate-y-1 shadow-lg">
                <i class="fas fa-book"></i> Lihat Koleksi Buku
            </a>
            <a href="{{ route('contact') }}" class="bg-white hover:bg-gray-50 text-amber-700 border-2 border-amber-500 px-8 py-3 rounded-xl font-bold flex items-center gap-2 transition hover:-translate-y-1 shadow-lg">
                <i class="fas fa-envelope"></i> Hubungi Kami
            </a>
        </div>
    </div>
</div>
@endsection
