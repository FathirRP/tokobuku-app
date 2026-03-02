@extends('layouts.app')

@section('title', 'Hubungi Kami - Litersmedia')

@section('content')
<!-- Hero Section -->
<div class="bg-gradient-to-r from-amber-800 via-amber-700 to-amber-900 py-16 relative overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <div class="absolute top-10 left-10 text-6xl text-white"><i class="fas fa-envelope"></i></div>
        <div class="absolute top-20 right-20 text-4xl text-white"><i class="fas fa-phone"></i></div>
        <div class="absolute bottom-10 left-1/4 text-5xl text-white"><i class="fas fa-comment-dots"></i></div>
        <div class="absolute bottom-20 right-1/3 text-3xl text-white"><i class="fas fa-paper-plane"></i></div>
    </div>
    <div class="container mx-auto px-4 relative">
        <div class="text-center">
            <span class="inline-flex items-center gap-2 bg-white/20 text-white px-4 py-2 rounded-full text-sm font-semibold mb-4">
                <i class="fas fa-headset"></i> Customer Support 24/7
            </span>
            <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Hubungi Kami</h1>
            <p class="text-amber-100 text-lg max-w-xl mx-auto">Ada pertanyaan atau butuh bantuan? Tim kami siap membantu Anda kapan saja</p>
        </div>
    </div>
</div>

<div class="container mx-auto px-4 py-12">
    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 rounded-lg mb-6 flex items-center gap-3">
            <div class="bg-green-500 text-white w-10 h-10 rounded-full flex items-center justify-center">
                <i class="fas fa-check"></i>
            </div>
            <div>
                <strong class="font-bold">Pesan Terkirim!</strong>
                <p class="text-sm">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    <div class="grid lg:grid-cols-5 gap-8">
        <!-- Contact Info - 2 columns -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden h-full">
                <div class="bg-gradient-to-r from-amber-100 to-amber-50 p-6 border-b-4 border-amber-500">
                    <h2 class="text-xl font-bold text-amber-900 flex items-center gap-2">
                        <i class="fas fa-building"></i> Informasi Kontak
                    </h2>
                </div>
                <div class="p-6 space-y-6">
                    <!-- Address -->
                    <div class="flex items-start gap-4 p-4 rounded-xl hover:bg-amber-50 transition group">
                        <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition">
                            <i class="fas fa-map-marker-alt text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800">Alamat Toko</h3>
                            <p class="text-gray-600">Jl. Contoh No. 123, Jakarta Selatan<br>DKI Jakarta 12345</p>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="flex items-start gap-4 p-4 rounded-xl hover:bg-amber-50 transition group">
                        <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition">
                            <i class="fas fa-phone-alt text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800">Telepon / WhatsApp</h3>
                            <p class="text-gray-600">+62 858-1007-7561</p>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="flex items-start gap-4 p-4 rounded-xl hover:bg-amber-50 transition group">
                        <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition">
                            <i class="fas fa-envelope text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800">Email</h3>
                            <p class="text-gray-600">info@litersmedia.com</p>
                        </div>
                    </div>

                    <!-- Hours -->
                    <div class="flex items-start gap-4 p-4 rounded-xl hover:bg-amber-50 transition group">
                        <div class="w-14 h-14 bg-gradient-to-br from-amber-500 to-amber-600 rounded-xl flex items-center justify-center text-white shadow-lg group-hover:scale-110 transition">
                            <i class="fas fa-clock text-xl"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800">Jam Operasional</h3>
                            <p class="text-gray-600">
                                Senin - Jumat: 09:00 - 17:00<br>
                                Sabtu: 09:00 - 15:00<br>
                                <span class="text-red-500">Minggu: Tutup</span>
                            </p>
                        </div>
                    </div>

                    <!-- Social Media -->
                    <div class="bg-gradient-to-r from-gray-50 to-gray-100 rounded-xl p-5">
                        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-share-alt text-amber-600"></i> Ikuti Kami
                        </h3>
                        <div class="flex gap-3">
                            <a href="#" class="w-12 h-12 bg-blue-600 hover:bg-blue-700 text-white rounded-xl flex items-center justify-center transition hover:-translate-y-1 shadow-lg">
                                <i class="fab fa-facebook-f text-lg"></i>
                            </a>
                            <a href="#" class="w-12 h-12 bg-gradient-to-br from-pink-500 via-red-500 to-yellow-500 hover:opacity-90 text-white rounded-xl flex items-center justify-center transition hover:-translate-y-1 shadow-lg">
                                <i class="fab fa-instagram text-lg"></i>
                            </a>
                            <a href="#" class="w-12 h-12 bg-sky-500 hover:bg-sky-600 text-white rounded-xl flex items-center justify-center transition hover:-translate-y-1 shadow-lg">
                                <i class="fab fa-twitter text-lg"></i>
                            </a>
                            <a href="https://wa.me/6285810077561" class="w-12 h-12 bg-green-500 hover:bg-green-600 text-white rounded-xl flex items-center justify-center transition hover:-translate-y-1 shadow-lg">
                                <i class="fab fa-whatsapp text-lg"></i>
                            </a>
                        </div>
                    </div>

                    <!-- FAQ -->
                    <div class="bg-gradient-to-r from-amber-100 to-amber-50 rounded-xl p-5">
                        <h3 class="font-bold text-amber-900 mb-3 flex items-center gap-2">
                            <i class="fas fa-question-circle"></i> FAQ
                        </h3>
                        <ul class="space-y-2">
                            <li class="flex items-center gap-2 text-amber-800">
                                <i class="fas fa-check-circle text-green-500"></i> Pengiriman ke seluruh Indonesia
                            </li>
                            <li class="flex items-center gap-2 text-amber-800">
                                <i class="fas fa-check-circle text-green-500"></i> Garansi buku original 100%
                            </li>
                            <li class="flex items-center gap-2 text-amber-800">
                                <i class="fas fa-check-circle text-green-500"></i> Pengembalian dalam 7 hari
                            </li>
                            <li class="flex items-center gap-2 text-amber-800">
                                <i class="fas fa-check-circle text-green-500"></i> Pembayaran aman & terpercaya
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Form - 3 columns -->
        <div class="lg:col-span-3">
            <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
                <div class="bg-gradient-to-r from-amber-100 to-amber-50 p-6 border-b-4 border-amber-500">
                    <h2 class="text-xl font-bold text-amber-900 flex items-center gap-2">
                        <i class="fas fa-paper-plane"></i> Kirim Pesan
                    </h2>
                </div>
                <div class="p-6">
                    <form action="{{ route('contact.send') }}" method="POST" class="space-y-5">
                        @csrf
                        
                        <div class="grid md:grid-cols-2 gap-5">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-user text-amber-600 mr-1"></i> Nama Lengkap
                                </label>
                                <input type="text" name="name" id="name" 
                                       value="{{ old('name', auth()->user()->name ?? '') }}" required
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition @error('name') border-red-500 @enderror" 
                                       placeholder="Masukkan nama Anda">
                                @error('name')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2">
                                    <i class="fas fa-envelope text-amber-600 mr-1"></i> Email
                                </label>
                                <input type="email" name="email" id="email" 
                                       value="{{ old('email', auth()->user()->email ?? '') }}" required
                                       class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition @error('email') border-red-500 @enderror" 
                                       placeholder="Masukkan email Anda">
                                @error('email')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="subject" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-tag text-amber-600 mr-1"></i> Subjek
                            </label>
                            <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required
                                   class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition @error('subject') border-red-500 @enderror" 
                                   placeholder="Subjek pesan Anda">
                            @error('subject')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="message" class="block text-sm font-semibold text-gray-700 mb-2">
                                <i class="fas fa-comment-alt text-amber-600 mr-1"></i> Pesan
                            </label>
                            <textarea name="message" id="message" rows="6" required
                                      class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:border-amber-500 focus:ring-4 focus:ring-amber-100 transition resize-none @error('message') border-red-500 @enderror" 
                                      placeholder="Tulis pesan Anda di sini...">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <button type="submit" 
                                class="w-full bg-gradient-to-r from-amber-600 via-amber-700 to-amber-800 hover:from-amber-700 hover:via-amber-800 hover:to-amber-900 text-white py-4 rounded-xl font-bold text-lg flex items-center justify-center gap-2 transition transform hover:-translate-y-1 hover:shadow-xl">
                            <i class="fas fa-paper-plane"></i>
                            Kirim Pesan
                        </button>
                    </form>

                    @auth
                    <div class="mt-6 bg-green-50 border-l-4 border-green-500 p-4 rounded-r-xl">
                        <div class="flex items-center gap-2">
                            <i class="fas fa-info-circle text-green-600"></i>
                            <span class="text-green-800">
                                <strong>Tips:</strong> Untuk riwayat pesan dan balasan admin, kunjungi 
                                <a href="{{ route('messages.index') }}" class="font-bold text-green-700 hover:underline">Pesan Saya</a>
                            </span>
                        </div>
                    </div>
                    @endauth
                </div>
            </div>

            <!-- Quick Contact Cards -->
            <div class="grid md:grid-cols-2 gap-4 mt-6">
                <a href="https://wa.me/6285810077561" class="bg-gradient-to-br from-green-400 to-green-600 p-6 rounded-2xl text-white text-center hover:-translate-y-2 transition shadow-xl group">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition">
                        <i class="fab fa-whatsapp text-3xl"></i>
                    </div>
                    <h3 class="font-bold text-lg">Chat WhatsApp</h3>
                    <p class="text-green-100 text-sm">Respon cepat dalam hitungan menit</p>
                </a>
                
                <a href="mailto:info@litersmedia.com" class="bg-gradient-to-br from-amber-400 to-amber-600 p-6 rounded-2xl text-white text-center hover:-translate-y-2 transition shadow-xl group">
                    <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3 group-hover:scale-110 transition">
                        <i class="fas fa-envelope text-3xl"></i>
                    </div>
                    <h3 class="font-bold text-lg">Kirim Email</h3>
                    <p class="text-amber-100 text-sm">Untuk pertanyaan detail</p>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
