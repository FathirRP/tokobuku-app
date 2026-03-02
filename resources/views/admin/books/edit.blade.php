@extends('layouts.admin')

@section('title', 'Edit Buku')
@section('page-title', 'Edit Buku')

@section('content')
<!-- Header with Back Button -->
<div class="flex items-center gap-4 mb-8">
    <a href="{{ route('admin.books.index') }}" class="group inline-flex items-center gap-2 px-4 py-2 bg-white text-gray-700 rounded-xl shadow-md hover:shadow-lg border border-gray-200 transition-all duration-300">
        <i class="fas fa-arrow-left group-hover:-translate-x-1 transition-transform"></i>
        <span class="font-medium">Kembali</span>
    </a>
</div>

<div class="max-w-4xl">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <!-- Form Header -->
        <div class="p-6 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50">
            <div class="flex items-center gap-4">
                @if($book->image)
                    <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" class="w-16 h-20 object-cover rounded-xl shadow-lg border-2 border-white">
                @else
                    <div class="w-16 h-20 bg-gradient-to-br from-gray-100 to-gray-200 rounded-xl flex items-center justify-center">
                        <i class="fas fa-book text-gray-400 text-2xl"></i>
                    </div>
                @endif
                <div>
                    <h3 class="text-xl font-bold text-gray-800">Edit Buku</h3>
                    <p class="text-sm text-gray-500">{{ $book->title }}</p>
                </div>
            </div>
        </div>

        <form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            @method('PUT')
            
            <!-- Section: Informasi Dasar -->
            <div class="mb-8">
                <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-info-circle text-blue-600"></i>
                    </span>
                    Informasi Dasar
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">Judul Buku *</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $book->title) }}" required
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-500 transition-all bg-gray-50 @error('title') border-red-500 @enderror">
                        @error('title')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="category_id" class="block text-sm font-semibold text-gray-700 mb-2">Kategori *</label>
                        <select name="category_id" id="category_id" required
                            class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-500 transition-all bg-gray-50 @error('category_id') border-red-500 @enderror">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $book->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="mb-8">
                <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi *</label>
                <textarea name="description" id="description" rows="4" required
                    class="w-full px-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-500 transition-all bg-gray-50 @error('description') border-red-500 @enderror">{{ old('description', $book->description) }}</textarea>
                @error('description')
                    <p class="mt-2 text-sm text-red-600 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                @enderror
            </div>

            <!-- Section: Detail Buku -->
            <div class="mb-8">
                <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-feather-alt text-emerald-600"></i>
                    </span>
                    Detail Buku
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="author" class="block text-sm font-semibold text-gray-700 mb-2">Penulis</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                <i class="fas fa-user-edit"></i>
                            </span>
                            <input type="text" name="author" id="author" value="{{ old('author', $book->author) }}"
                                class="w-full pl-11 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-500 transition-all bg-gray-50 @error('author') border-red-500 @enderror">
                        </div>
                        @error('author')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="publisher" class="block text-sm font-semibold text-gray-700 mb-2">Penerbit</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                <i class="fas fa-building"></i>
                            </span>
                            <input type="text" name="publisher" id="publisher" value="{{ old('publisher', $book->publisher) }}"
                                class="w-full pl-11 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-500 transition-all bg-gray-50 @error('publisher') border-red-500 @enderror">
                        </div>
                        @error('publisher')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div>
                    <label for="publication_year" class="block text-sm font-semibold text-gray-700 mb-2">Tahun Terbit</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="fas fa-calendar"></i>
                        </span>
                        <input type="number" name="publication_year" id="publication_year" value="{{ old('publication_year', $book->publication_year) }}"
                            min="1900" max="{{ date('Y') + 1 }}"
                            class="w-full pl-11 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-500 transition-all bg-gray-50 @error('publication_year') border-red-500 @enderror">
                    </div>
                    @error('publication_year')
                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="pages" class="block text-sm font-semibold text-gray-700 mb-2">Jumlah Halaman</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="fas fa-file-alt"></i>
                        </span>
                        <input type="number" name="pages" id="pages" value="{{ old('pages', $book->pages) }}" min="1"
                            class="w-full pl-11 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-500 transition-all bg-gray-50 @error('pages') border-red-500 @enderror">
                    </div>
                    @error('pages')
                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="isbn" class="block text-sm font-semibold text-gray-700 mb-2">ISBN</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                            <i class="fas fa-barcode"></i>
                        </span>
                        <input type="text" name="isbn" id="isbn" value="{{ old('isbn', $book->isbn) }}" maxlength="20"
                            class="w-full pl-11 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-500 transition-all bg-gray-50 @error('isbn') border-red-500 @enderror">
                    </div>
                    @error('isbn')
                        <p class="mt-2 text-sm text-red-600 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Section: Harga & Stok -->
            <div class="mb-8">
                <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 bg-amber-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-tags text-amber-600"></i>
                    </span>
                    Harga & Stok
                </h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="price" class="block text-sm font-semibold text-gray-700 mb-2">Harga (Rp) *</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 font-semibold">Rp</span>
                            <input type="number" name="price" id="price" value="{{ old('price', $book->price) }}" required min="0"
                                class="w-full pl-12 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-500 transition-all bg-gray-50 @error('price') border-red-500 @enderror">
                        </div>
                        @error('price')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="stock" class="block text-sm font-semibold text-gray-700 mb-2">Stok *</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400">
                                <i class="fas fa-box"></i>
                            </span>
                            <input type="number" name="stock" id="stock" value="{{ old('stock', $book->stock) }}" required min="0"
                                class="w-full pl-11 pr-4 py-3 border-2 border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-200 focus:border-indigo-500 transition-all bg-gray-50 @error('stock') border-red-500 @enderror">
                        </div>
                        @error('stock')
                            <p class="mt-2 text-sm text-red-600 flex items-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Section: Gambar -->
            <div class="mb-8">
                <h4 class="text-sm font-bold text-gray-700 uppercase tracking-wider mb-4 flex items-center gap-2">
                    <span class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                        <i class="fas fa-image text-purple-600"></i>
                    </span>
                    Gambar Buku
                </h4>
                
                @if($book->image)
                <div class="mb-4 p-4 bg-gray-50 rounded-2xl border border-gray-200">
                    <p class="text-sm font-semibold text-gray-600 mb-3">Gambar Saat Ini:</p>
                    <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}" class="w-32 h-40 object-cover rounded-xl border-2 border-indigo-200 shadow-lg">
                </div>
                @endif
                
                <div class="border-2 border-dashed border-gray-300 rounded-2xl p-6 text-center hover:border-indigo-400 transition-colors bg-gray-50">
                    <input type="file" name="image" id="image" accept="image/*" class="hidden" onchange="previewImage(event)">
                    <label for="image" class="cursor-pointer">
                        <div class="w-16 h-16 mx-auto bg-gradient-to-br from-indigo-100 to-purple-100 rounded-2xl flex items-center justify-center mb-4">
                            <i class="fas fa-cloud-upload-alt text-3xl text-indigo-500"></i>
                        </div>
                        <p class="text-gray-700 font-semibold mb-1">Klik untuk upload gambar baru</p>
                        <p class="text-sm text-gray-500">Format: JPG, PNG, GIF. Maksimal 2MB</p>
                    </label>
                    @error('image')
                        <p class="mt-2 text-sm text-red-600 flex items-center justify-center gap-1"><i class="fas fa-exclamation-circle"></i> {{ $message }}</p>
                    @enderror
                    
                    <div id="imagePreview" class="mt-4 hidden">
                        <p class="text-sm font-semibold text-gray-600 mb-2">Preview Gambar Baru:</p>
                        <img src="" alt="Preview" class="w-48 h-64 object-cover rounded-xl border-2 border-indigo-200 mx-auto shadow-lg">
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center gap-4 pt-6 border-t border-gray-200">
                <button type="submit" class="group inline-flex items-center gap-3 bg-gradient-to-r from-indigo-600 to-purple-600 hover:from-indigo-700 hover:to-purple-700 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-indigo-500/30 hover:shadow-xl transition-all duration-300 btn-shine">
                    <i class="fas fa-save group-hover:scale-110 transition-transform"></i>
                    <span>Update Buku</span>
                </button>
                <a href="{{ route('admin.books.index') }}" class="inline-flex items-center gap-2 px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-xl font-semibold transition-all duration-300">
                    <i class="fas fa-times"></i>
                    <span>Batal</span>
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function previewImage(event) {
    const preview = document.getElementById('imagePreview');
    const img = preview.querySelector('img');
    
    if (event.target.files && event.target.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            preview.classList.remove('hidden');
        }
        reader.readAsDataURL(event.target.files[0]);
    }
}
</script>
@endsection
