@extends('layouts.admin')

@section('title', 'Kelola Kategori')
@section('page-title', 'Kelola Kategori')

@section('content')
<!-- Header Section -->
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <div>
        <p class="text-gray-500 mt-1">Kelola kategori buku untuk organisasi yang lebih baik</p>
    </div>
    <a href="{{ route('admin.categories.create') }}" class="group inline-flex items-center gap-3 bg-gradient-to-r from-emerald-600 to-green-600 hover:from-emerald-700 hover:to-green-700 text-white px-6 py-3 rounded-xl shadow-lg shadow-emerald-500/30 hover:shadow-xl hover:shadow-emerald-500/40 transition-all duration-300 btn-shine">
        <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform">
            <i class="fas fa-plus"></i>
        </div>
        <span class="font-semibold">Tambah Kategori Baru</span>
    </a>
</div>

<!-- Categories Table Card -->
<div class="bg-white rounded-2xl shadow-lg overflow-hidden">
    <!-- Card Header -->
    <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-folder text-white"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Daftar Kategori</h3>
                    <p class="text-sm text-gray-500">{{ $categories->total() }} kategori tersedia</p>
                </div>
            </div>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full">
            <thead>
                <tr class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">No</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Kategori</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Slug</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Jumlah Buku</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Dibuat</th>
                    <th class="px-6 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($categories as $index => $category)
                <tr class="table-row-hover group">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="w-8 h-8 bg-gray-100 rounded-lg flex items-center justify-center text-sm font-bold text-gray-600">
                            {{ $categories->firstItem() + $index }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-emerald-100 to-green-100 rounded-xl flex items-center justify-center">
                                <i class="fas fa-folder text-emerald-600"></i>
                            </div>
                            <span class="text-sm font-bold text-gray-900 group-hover:text-emerald-600 transition-colors">{{ $category->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <code class="px-3 py-1.5 bg-gray-100 text-gray-700 rounded-lg text-xs font-mono">{{ $category->slug }}</code>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center gap-2 px-3 py-1.5 bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-700 rounded-full text-sm font-bold border border-blue-200">
                            <i class="fas fa-book text-blue-500"></i>
                            {{ $category->books_count }} buku
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <i class="fas fa-calendar text-gray-400"></i>
                            {{ $category->created_at->format('d M Y') }}
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="group/btn inline-flex items-center gap-2 px-4 py-2 bg-gradient-to-r from-blue-50 to-indigo-50 text-blue-700 rounded-xl text-sm font-semibold hover:from-blue-100 hover:to-indigo-100 border border-blue-200 transition-all duration-300 hover:shadow-md">
                                <i class="fas fa-edit group-hover/btn:rotate-12 transition-transform"></i>
                                <span>Edit</span>
                            </a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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
                                <i class="fas fa-folder-open text-4xl text-gray-400"></i>
                            </div>
                            <p class="text-gray-500 font-medium mb-2">Belum ada kategori</p>
                            <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center gap-2 text-emerald-600 hover:text-emerald-800 font-semibold">
                                <i class="fas fa-plus-circle"></i>
                                Tambah kategori pertama
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($categories->hasPages())
    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50">
        {{ $categories->links() }}
    </div>
    @endif
</div>
@endsection
