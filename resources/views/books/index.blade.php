@extends('layouts.user')

@section('title', 'Browse Buku')

@push('styles')
<style>
    .browse-header {
        background: linear-gradient(135deg, var(--amber-600) 0%, var(--amber-800) 100%);
        border-radius: 20px;
        padding: 2rem;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 2rem;
    }
    
    .browse-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }
    
    .browse-header::after {
        content: '';
        position: absolute;
        bottom: -30%;
        left: 10%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, transparent 70%);
        border-radius: 50%;
    }

    .filter-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        overflow: hidden;
        border: 1px solid rgba(217, 119, 6, 0.1);
    }

    .filter-header {
        background: linear-gradient(135deg, var(--amber-100) 0%, var(--amber-50) 100%);
        padding: 1rem 1.25rem;
        border-bottom: 3px solid var(--amber-500);
    }

    .filter-body {
        padding: 1.5rem;
    }

    .form-control-custom {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        transition: all 0.3s ease;
    }

    .form-control-custom:focus {
        border-color: var(--amber-500);
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
        outline: none;
    }

    .book-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        border: 1px solid rgba(0,0,0,0.05);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .book-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(217, 119, 6, 0.15);
    }

    .book-image-wrapper {
        position: relative;
        overflow: hidden;
        height: 250px;
    }

    .book-image-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.5s ease;
    }

    .book-card:hover .book-image-wrapper img {
        transform: scale(1.1);
    }

    .book-image-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--amber-100) 0%, var(--amber-200) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .book-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        z-index: 5;
    }

    .stock-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 5;
    }

    .book-content {
        padding: 1.25rem;
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .book-category {
        display: inline-block;
        background: linear-gradient(135deg, var(--amber-100) 0%, var(--amber-200) 100%);
        color: var(--amber-800);
        padding: 0.35rem 0.85rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
        margin-bottom: 0.75rem;
    }

    .book-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 0.5rem;
        line-height: 1.4;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    .book-title a {
        color: inherit;
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .book-title a:hover {
        color: var(--amber-700);
    }

    .book-author {
        color: #6b7280;
        font-size: 0.875rem;
        margin-bottom: 0.75rem;
    }

    .book-price {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--amber-600);
        margin-top: auto;
        margin-bottom: 1rem;
    }

    .btn-cart {
        background: linear-gradient(135deg, var(--amber-500) 0%, var(--amber-600) 100%);
        color: white;
        border: none;
        padding: 0.875rem 1.25rem;
        border-radius: 12px;
        font-weight: 600;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-cart:hover {
        background: linear-gradient(135deg, var(--amber-600) 0%, var(--amber-700) 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(217, 119, 6, 0.3);
    }

    .btn-cart:disabled {
        background: #e5e7eb;
        color: #9ca3af;
        cursor: not-allowed;
        transform: none;
        box-shadow: none;
    }

    .btn-filter {
        background: linear-gradient(135deg, var(--amber-500) 0%, var(--amber-700) 100%);
        color: white;
        border: none;
        padding: 0.875rem 1.5rem;
        border-radius: 12px;
        font-weight: 600;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .btn-filter:hover {
        background: linear-gradient(135deg, var(--amber-600) 0%, var(--amber-800) 100%);
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(217, 119, 6, 0.3);
    }

    .btn-reset {
        background: white;
        color: #6b7280;
        border: 2px solid #e5e7eb;
        padding: 0.75rem 1.5rem;
        border-radius: 12px;
        font-weight: 600;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        text-decoration: none;
    }

    .btn-reset:hover {
        border-color: #d1d5db;
        background: #f9fafb;
        color: #374151;
    }

    .results-info {
        background: white;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .empty-state {
        background: white;
        border-radius: 20px;
        padding: 4rem 2rem;
        text-align: center;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    }

    .empty-state-icon {
        width: 100px;
        height: 100px;
        background: linear-gradient(135deg, var(--amber-100) 0%, var(--amber-200) 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
    }

    .pagination-wrapper {
        margin-top: 2rem;
    }

    .pagination-wrapper .pagination {
        justify-content: center;
    }

    .pagination-wrapper .page-link {
        border: none;
        padding: 0.75rem 1rem;
        margin: 0 0.25rem;
        border-radius: 10px;
        color: var(--amber-700);
        font-weight: 600;
        transition: all 0.3s ease;
    }

    .pagination-wrapper .page-link:hover {
        background: var(--amber-100);
        color: var(--amber-800);
    }

    .pagination-wrapper .page-item.active .page-link {
        background: linear-gradient(135deg, var(--amber-500) 0%, var(--amber-700) 100%);
        color: white;
    }

    /* Mobile Responsive */
    @media (max-width: 767px) {
        .browse-header {
            padding: 1.25rem;
            border-radius: 16px;
        }
        
        .filter-card {
            margin-bottom: 1rem;
        }
        
        .book-image-wrapper {
            height: 200px;
        }
        
        .results-info {
            flex-direction: column;
            gap: 0.75rem;
            text-align: center;
        }
    }
</style>
@endpush

@section('content')
<!-- Header -->
<div class="browse-header">
    <div class="row align-items-center position-relative" style="z-index: 1;">
        <div class="col-12">
            <h1 class="h2 fw-bold mb-2">
                <i class="fas fa-book-open me-2"></i>Browse Koleksi Buku
            </h1>
            <p class="mb-0 opacity-75">Temukan buku favorit Anda dari berbagai kategori menarik</p>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center rounded-3 shadow-sm mb-4" role="alert">
        <div class="me-3">
            <i class="fas fa-check-circle fa-lg text-success"></i>
        </div>
        <div>{{ session('success') }}</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row g-4">
    <!-- Filters Sidebar -->
    <div class="col-lg-3">
        <div class="filter-card sticky-top" style="top: 1rem;">
            <div class="filter-header">
                <h5 class="mb-0 fw-bold" style="color: var(--amber-800);">
                    <i class="fas fa-sliders-h me-2"></i>Filter Buku
                </h5>
            </div>
            <div class="filter-body">
                <form action="{{ route('books.index') }}" method="GET" id="filterForm">
                    <!-- Search -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-dark mb-2">
                            <i class="fas fa-search me-1" style="color: var(--amber-600);"></i>Cari Buku
                        </label>
                        <input type="text" 
                               name="search" 
                               class="form-control form-control-custom"
                               placeholder="Judul atau penulis..."
                               value="{{ request('search') }}">
                    </div>

                    <!-- Category -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-dark mb-2">
                            <i class="fas fa-bookmark me-1" style="color: var(--amber-600);"></i>Kategori
                        </label>
                        <select name="category" class="form-select form-control-custom">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }} ({{ $category->books_count }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sort -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-dark mb-2">
                            <i class="fas fa-sort me-1" style="color: var(--amber-600);"></i>Urutkan
                        </label>
                        <select name="sort" class="form-select form-control-custom">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Terbaru</option>
                            <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Nama (A-Z)</option>
                            <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga Tertinggi</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-filter mb-3">
                        <i class="fas fa-filter"></i>Terapkan Filter
                    </button>
                    
                    <a href="{{ route('books.index') }}" class="btn-reset">
                        <i class="fas fa-undo"></i>Reset Filter
                    </a>
                </form>
            </div>
        </div>
    </div>

    <!-- Books Grid -->
    <div class="col-lg-9">
        <!-- Results Info -->
        <div class="results-info">
            <span class="text-muted">
                <i class="fas fa-book me-1" style="color: var(--amber-600);"></i>
                Menampilkan <strong class="text-dark">{{ $books->firstItem() ?? 0 }}-{{ $books->lastItem() ?? 0 }}</strong> dari <strong class="text-dark">{{ $books->total() }}</strong> buku
            </span>
            @if(request('search') || request('category'))
                <a href="{{ route('books.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                    <i class="fas fa-times me-1"></i>Hapus Filter
                </a>
            @endif
        </div>

        @if($books->count() > 0)
            <div class="row g-4">
                @foreach($books as $book)
                <div class="col-md-6 col-xl-4">
                    <div class="book-card">
                        <div class="book-image-wrapper">
                            <a href="{{ route('books.show.user', $book->slug) }}">
                                @if($book->image)
                                    <img src="{{ Storage::url($book->image) }}" alt="{{ $book->title }}">
                                @else
                                    <div class="book-image-placeholder">
                                        <i class="fas fa-book fa-4x" style="color: var(--amber-300);"></i>
                                    </div>
                                @endif
                            </a>
                            
                            <!-- Category Badge -->
                            <div class="book-badge">
                                <span class="badge bg-white shadow-sm px-3 py-2 rounded-pill" style="color: var(--amber-700);">
                                    {{ $book->category->name }}
                                </span>
                            </div>
                            
                            <!-- Stock Badge -->
                            @if($book->stock <= 5 && $book->stock > 0)
                                <div class="stock-badge">
                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">
                                        <i class="fas fa-fire me-1"></i>Sisa {{ $book->stock }}
                                    </span>
                                </div>
                            @elseif($book->stock == 0)
                                <div class="stock-badge">
                                    <span class="badge bg-danger px-3 py-2 rounded-pill">
                                        <i class="fas fa-times me-1"></i>Habis
                                    </span>
                                </div>
                            @endif
                        </div>
                        
                        <div class="book-content">
                            <h3 class="book-title">
                                <a href="{{ route('books.show.user', $book->slug) }}">{{ $book->title }}</a>
                            </h3>
                            
                            @if($book->author)
                                <p class="book-author">
                                    <i class="fas fa-user me-1"></i>{{ $book->author }}
                                </p>
                            @endif
                            
                            <div class="book-price">
                                Rp {{ number_format($book->price, 0, ',', '.') }}
                            </div>
                            
                            <form action="{{ route('cart.add', $book) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn-cart" {{ $book->stock < 1 ? 'disabled' : '' }}>
                                    @if($book->stock > 0)
                                        <i class="fas fa-cart-plus"></i>Tambah ke Keranjang
                                    @else
                                        <i class="fas fa-times"></i>Stok Habis
                                    @endif
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <!-- Pagination -->
            <div class="pagination-wrapper">
                {{ $books->withQueryString()->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-state-icon">
                    <i class="fas fa-search fa-3x" style="color: var(--amber-500);"></i>
                </div>
                <h3 class="fw-bold text-dark mb-2">Tidak Ada Buku Ditemukan</h3>
                <p class="text-muted mb-4">Coba sesuaikan filter atau kata kunci pencarian Anda</p>
                <a href="{{ route('books.index') }}" class="btn btn-amber btn-lg rounded-pill px-5">
                    <i class="fas fa-undo me-2"></i>Reset Filter
                </a>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
    // Auto-submit form on select change
    document.querySelectorAll('#filterForm select').forEach(select => {
        select.addEventListener('change', function() {
            document.getElementById('filterForm').submit();
        });
    });
</script>
@endpush
@endsection
