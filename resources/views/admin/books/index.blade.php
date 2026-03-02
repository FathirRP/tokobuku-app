@extends('layouts.admin')

@section('title', 'Kelola Buku')
@section('page-title', 'Kelola Buku')

@section('content')
<!-- Header Section -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <div>
        <p class="text-gray-500 mt-1">Kelola semua koleksi buku di toko Anda</p>
    </div>
    <a href="{{ route('admin.books.create') }}" class="group inline-flex items-center gap-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white px-6 py-3 rounded-xl shadow-lg shadow-indigo-500/30 hover:shadow-xl hover:shadow-indigo-500/40 transition-all duration-300 btn-shine">
        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
            <i class="fas fa-plus"></i>
        </div>
        <span class="font-semibold">Tambah Buku Baru</span>
    </a>
</div>

<!-- Books Table Card -->
<div class="bg-white rounded-2xl shadow-lg overflow-hidden">
    <!-- Card Header -->
    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-violet-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-book text-white"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Daftar Buku</h3>
                    <p class="text-sm text-gray-500">{{ $books->total() }} buku tersedia</p>
                </div>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">No</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Buku</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Kategori</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Harga</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Stok</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($books as $index => $book)
                <tr class="table-row-hover group">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center text-sm font-bold text-gray-600">
                            {{ $books->firstItem() + $index }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-4">
                            @if($book->image)
                                <div class="relative group/img">
                                    <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" class="w-14 h-18 object-cover rounded-xl shadow-md group-hover/img:shadow-xl transition-shadow">
                                    <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent opacity-0 group-hover/img:opacity-100 rounded-xl transition-opacity flex items-end justify-center pb-1">
                                        <i class="fas fa-expand text-white text-xs"></i>
                                    </div>
                                </div>
                            @else
                                <div class="w-14 h-18 bg-gradient-to-br from-gray-100 to-gray-200 rounded-xl flex items-center justify-center shadow-md">
                                    <i class="fas fa-book text-gray-400 text-xl"></i>
                                </div>
                            @endif
                            <div>
                                <div class="text-sm font-bold text-gray-900 group-hover:text-indigo-600 transition-colors">{{ $book->title }}</div>
                                <div class="text-xs text-gray-500 mt-1 line-clamp-2">{{ Str::limit($book->description, 50) }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gradient-to-r from-emerald-50 to-green-50 text-emerald-700 rounded-full text-xs font-semibold border border-emerald-200">
                            <i class="fas fa-folder text-emerald-500"></i>
                            {{ $book->category->name }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-bold text-gray-900">Rp {{ number_format($book->price, 0, ',', '.') }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($book->stock > 10)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gradient-to-r from-green-50 to-emerald-50 text-green-700 rounded-full text-xs font-bold border border-green-200">
                                <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                                {{ $book->stock }} unit
                            </span>
                        @elseif($book->stock > 0)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gradient-to-r from-yellow-50 to-amber-50 text-yellow-700 rounded-full text-xs font-bold border border-yellow-200">
                                <span class="w-2 h-2 bg-yellow-500 rounded-full animate-pulse"></span>
                                {{ $book->stock }} unit
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gradient-to-r from-red-50 to-rose-50 text-red-700 rounded-full text-xs font-bold border border-red-200">
                                <span class="w-2 h-2 bg-red-500 rounded-full"></span>
                                Habis
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.books.edit', $book) }}" class="group/btn inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-700 rounded-xl text-sm font-semibold hover:from-blue-100 hover:to-indigo-100 border border-blue-200 transition-all duration-300 hover:shadow-md">
                                <i class="fas fa-edit group-hover/btn:rotate-12 transition-transform"></i>
                                <span>Edit</span>
                            </a>
                            <form action="{{ route('admin.books.destroy', $book) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="group/btn inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-red-50 to-rose-50 text-red-700 rounded-xl text-sm font-semibold hover:from-red-100 hover:to-rose-100 border border-red-200 transition-all duration-300 hover:shadow-md">
                                    <i class="fas fa-trash group-hover/btn:scale-110 transition-transform"></i>
                                    <span>Hapus</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center">
                            <div class="w-20 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center mb-4">
                                <i class="fas fa-book-open text-4xl text-gray-400"></i>
                            </div>
                            <p class="text-gray-500 font-medium mb-2">Belum ada buku</p>
                            <a href="{{ route('admin.books.create') }}" class="inline-flex items-center gap-2 text-indigo-600 hover:text-indigo-800 font-semibold">
                                <i class="fas fa-plus-circle"></i>
                                Tambah buku pertama
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($books->hasPages())
    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
        {{ $books->links() }}
    </div>
    @endif
</div>
@endsection
