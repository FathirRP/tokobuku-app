@extends('layouts.user')

@section('title', 'Tulis Pesan Baru - Toko Buku Litersmedia')

@section('content')
<div class="max-w-3xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('messages.index') }}" class="inline-flex items-center text-amber-700 hover:text-amber-900 transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Pesan
        </a>
    </div>

    <div class="bg-white rounded-xl shadow-lg border border-amber-100 overflow-hidden">
        <div class="bg-gradient-to-r from-amber-600 to-amber-700 px-6 py-4">
            <h1 class="text-xl font-bold text-white">Tulis Pesan Baru</h1>
            <p class="text-amber-100 text-sm mt-1">Kirim pesan ke Admin Toko Buku Litersmedia</p>
        </div>

        <form action="{{ route('messages.store') }}" method="POST" class="p-6">
            @csrf

            <div class="mb-6">
                <label for="subject" class="block text-sm font-medium text-amber-900 mb-2">
                    Subjek Pesan <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       name="subject" 
                       id="subject" 
                       value="{{ old('subject') }}"
                       placeholder="Masukkan subjek pesan Anda"
                       class="w-full px-4 py-3 border border-amber-200 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition @error('subject') border-red-500 @enderror"
                       required>
                @error('subject')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="content" class="block text-sm font-medium text-amber-900 mb-2">
                    Isi Pesan <span class="text-red-500">*</span>
                </label>
                <textarea name="content" 
                          id="content" 
                          rows="8"
                          placeholder="Tulis pesan Anda di sini..."
                          class="w-full px-4 py-3 border border-amber-200 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition resize-none @error('content') border-red-500 @enderror"
                          required>{{ old('content') }}</textarea>
                @error('content')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
                <p class="mt-2 text-xs text-amber-600">Jelaskan pertanyaan atau keluhan Anda dengan detail agar admin dapat membantu dengan lebih baik.</p>
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-amber-100">
                <a href="{{ route('messages.index') }}" class="px-6 py-3 text-amber-700 hover:text-amber-900 transition">
                    Batal
                </a>
                <button type="submit" 
                        class="px-8 py-3 bg-gradient-to-r from-amber-600 to-amber-700 text-white rounded-lg hover:from-amber-700 hover:to-amber-800 transition-all duration-200 shadow-lg font-medium">
                    <span class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        Kirim Pesan
                    </span>
                </button>
            </div>
        </form>
    </div>

    <!-- Tips Box -->
    <div class="mt-6 bg-amber-50 rounded-xl p-6 border border-amber-200">
        <div class="flex items-start">
            <div class="flex-shrink-0">
                <svg class="w-6 h-6 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div class="ml-4">
                <h3 class="text-sm font-medium text-amber-900">Tips Menulis Pesan</h3>
                <ul class="mt-2 text-sm text-amber-700 list-disc list-inside space-y-1">
                    <li>Gunakan subjek yang jelas dan singkat</li>
                    <li>Jelaskan masalah atau pertanyaan Anda dengan detail</li>
                    <li>Sertakan nomor pesanan jika berkaitan dengan transaksi</li>
                    <li>Admin akan membalas pesan Anda dalam waktu 1x24 jam</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
