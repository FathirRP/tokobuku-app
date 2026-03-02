@extends('layouts.admin')

@section('title', 'Tambah Kategori')
@section('page-title', 'Tambah Kategori Baru')

@section('content')
<!-- Header with Back Button -->
<div class="flex items-center gap-4 mb-8">
    <a href="{{ route('admin.categories.index') }}" class="group inline-flex items-center gap-2 px-4 py-2 bg-white text-gray-700 rounded-xl shadow-md hover:shadow-lg border border-gray-200 transition-all duration-300">
        <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
        <span class="font-medium">Kembali</span>
    </a>
</div>

<div class="max-w-2xl">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <!-- Form Header -->
        <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-emerald-50 to-green-50">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-500/30">
                    <i class="fas fa-folder-plus text-white text-xl"></i>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Tambah Kategori Baru</h3>
                    <p class="text-sm text-gray-500">Buat kategori baru untuk mengorganisir buku</p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.categories.store') }}" method="POST" class="p-6">
            @csrf
            
            <div class="mb-8">
                <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Nama Kategori *</label>
                <div class="relative">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                        <i class="fas fa-folder"></i>
                    </span>
                    <input type="text" name="name" id="name" value="{{ old('name') }}" required
                        class="w-full pl-11 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-emerald-200 focus:border-emerald-500 transition-all bg-gray-50 @error('name') border-red-500 @enderror"
                        placeholder="Contoh: Novel, Komik, Edukasi...">
                </div>
                @error('name')
                    <p class="mt-2 text-sm text-red-600 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                @enderror
                <p class="mt-3 text-sm text-gray-500 flex items-center gap-2">
                    <i class="fas fa-info-circle text-gray-400"></i>
                    Slug akan dibuat otomatis dari nama kategori
                </p>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center gap-4 pt-6 border-t border-gray-200">
                <button type="submit" class="group inline-flex items-center gap-3 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-emerald-500/30 hover:shadow-xl transition-all duration-300 btn-shine">
                    <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                    <span>Simpan Kategori</span>
                </button>
                <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-semibold transition-all duration-300">
                    <i class="fas fa-times"></i>
                    <span>Batal</span>
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
