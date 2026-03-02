@extends('layouts.user')

@section('title', $book->title)

@push('styles')
<style>
    .book-detail-header {
        background: linear-gradient(135deg, var(--amber-600) 0%, var(--amber-800) 100%);
        border-radius: 20px;
        padding: 1.5rem 2rem;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 2rem;
    }
    
    .book-detail-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 200px;
        height: 200px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }

    .book-showcase {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.08);
        overflow: hidden;
        border: 1px solid rgba(217, 119, 6, 0.1);
    }

    .book-image-container {
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        padding: 2rem;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 400px;
        position: relative;
    }

    .book-3d {
        position: relative;
        transform-style: preserve-3d;
        transition: transform 0.6s ease;
    }

    .book-3d:hover {
        transform: rotateY(-15deg) rotateX(5deg);
    }

    .book-cover {
        width: 250px;
        height: 350px;
        border-radius: 4px 12px 12px 4px;
        overflow: hidden;
        box-shadow: 
            -20px 20px 30px rgba(0,0,0,0.2),
            0 0 30px rgba(217, 119, 6, 0.15);
        position: relative;
    }

    .book-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .book-cover-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(135deg, var(--amber-300) 0%, var(--amber-500) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .book-spine {
        position: absolute;
        left: 0;
        top: 0;
        width: 25px;
        height: 100%;
        background: linear-gradient(90deg, #78350f 0%, #92400e 50%, #b45309 100%);
        border-radius: 4px 0 0 4px;
    }

    .stock-floating-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        z-index: 10;
    }

    .book-info-section {
        padding: 2rem;
    }

    .category-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, var(--amber-100) 0%, var(--amber-200) 100%);
        color: var(--amber-800);
        border-radius: 50px;
        font-size: 0.85rem;
        font-weight: 600;
        border: 1px solid var(--amber-300);
    }

    .book-title-main {
        font-size: 1.75rem;
        font-weight: 800;
        color: #1f2937;
        line-height: 1.3;
        margin: 1rem 0;
    }

    .author-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        margin-bottom: 1.5rem;
    }

    .author-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--amber-400) 0%, var(--amber-600) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
        box-shadow: 0 4px 15px rgba(217, 119, 6, 0.3);
    }

    .price-box {
        background: linear-gradient(135deg, var(--amber-500) 0%, var(--amber-700) 100%);
        color: white;
        padding: 1.25rem 1.5rem;
        border-radius: 16px;
        margin-bottom: 1.5rem;
        box-shadow: 0 8px 25px rgba(217, 119, 6, 0.3);
    }

    .price-label {
        font-size: 0.8rem;
        opacity: 0.9;
        margin-bottom: 0.25rem;
    }

    .price-value {
        font-size: 1.75rem;
        font-weight: 800;
    }

    .stock-info {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1rem;
        border-radius: 12px;
        font-weight: 600;
        margin-bottom: 1.5rem;
    }

    .stock-info.available {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
    }

    .stock-info.limited {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #92400e;
    }

    .stock-info.empty {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #991b1b;
    }

    .stock-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        animation: pulse-dot 2s ease-in-out infinite;
    }

    @keyframes pulse-dot {
        0%, 100% { opacity: 1; }
        50% { opacity: 0.4; }
    }

    .qty-selector {
        display: flex;
        align-items: center;
        background: #f3f4f6;
        border-radius: 12px;
        padding: 0.25rem;
    }

    .qty-btn {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        border: none;
        background: white;
        color: var(--amber-700);
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }

    .qty-btn:hover {
        background: var(--amber-500);
        color: white;
    }

    .qty-input {
        width: 60px;
        text-align: center;
        border: none;
        background: transparent;
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--amber-800);
    }

    .qty-input:focus {
        outline: none;
    }

    .btn-add-cart {
        background: linear-gradient(135deg, var(--amber-500) 0%, var(--amber-700) 100%);
        color: white;
        border: none;
        padding: 1rem 2rem;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1rem;
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        transition: all 0.3s ease;
        cursor: pointer;
        box-shadow: 0 8px 20px rgba(217, 119, 6, 0.3);
    }

    .btn-add-cart:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 30px rgba(217, 119, 6, 0.4);
    }

    .btn-wishlist {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        border: 2px solid #fcd34d;
        background: white;
        color: var(--amber-600);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-wishlist:hover {
        background: #fee2e2;
        border-color: #fca5a5;
        color: #ef4444;
    }

    .info-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        border: 1px solid rgba(0,0,0,0.05);
        overflow: hidden;
        margin-bottom: 1.5rem;
    }

    .info-card-header {
        background: linear-gradient(135deg, var(--amber-50) 0%, var(--amber-100) 100%);
        padding: 1rem 1.25rem;
        border-bottom: 2px solid var(--amber-200);
    }

    .info-card-body {
        padding: 1.5rem;
    }

    .synopsis-text {
        font-size: 1rem;
        line-height: 1.8;
        color: #4b5563;
    }

    .detail-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }

    .detail-item {
        background: #f9fafb;
        padding: 1rem;
        border-radius: 12px;
        border: 1px solid #e5e7eb;
    }

    .detail-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 0.75rem;
    }

    .detail-label {
        font-size: 0.8rem;
        color: #6b7280;
        margin-bottom: 0.25rem;
    }

    .detail-value {
        font-weight: 700;
        color: #1f2937;
    }

    .share-section {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-wrap: wrap;
    }

    .share-btn {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        text-decoration: none;
        transition: all 0.3s ease;
    }

    .share-btn:hover {
        transform: translateY(-3px);
        color: white;
    }

    .share-btn.whatsapp { background: #25d366; }
    .share-btn.facebook { background: #1877f2; }
    .share-btn.twitter { background: #1da1f2; }
    .share-btn.copy { background: #6b7280; cursor: pointer; border: none; }

    .guarantee-list {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
    }

    .guarantee-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: #f9fafb;
        border-radius: 8px;
        font-size: 0.85rem;
        color: #4b5563;
    }

    .guarantee-item i {
        color: var(--amber-500);
    }

    @media (max-width: 768px) {
        .book-cover {
            width: 200px;
            height: 280px;
        }
        
        .detail-grid {
            grid-template-columns: 1fr;
        }
        
        .book-detail-header {
            padding: 1rem 1.25rem;
            border-radius: 16px;
            margin-bottom: 1.5rem;
        }
        
        .book-info-section {
            padding: 1.25rem;
        }
        
        .book-title-main {
            font-size: 1.35rem;
        }
    }
    
    @media (max-width: 991px) {
        .book-detail-container {
            padding-bottom: 20px;
        }
    }
</style>
@endpush

@section('content')
<div class="book-detail-container">
<!-- Header -->
<div class="book-detail-header">
    <div class="d-flex align-items-center justify-content-between position-relative" style="z-index: 1;">
        <div>
            <a href="{{ route('books.index') }}" class="text-white text-decoration-none d-inline-flex align-items-center gap-2 mb-2" style="opacity: 0.85;">
                <i class="fas fa-arrow-left"></i> Kembali ke Katalog
            </a>
            <h1 class="h5 fw-bold mb-0">Detail Buku</h1>
        </div>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center rounded-3 shadow-sm mb-4" role="alert">
        <div class="me-3">
            <i class="fas fa-check-circle fa-lg text-success"></i>
        </div>
        <div>
            <strong>Berhasil!</strong> {{ session('success') }}
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Main Content -->
<div class="book-showcase">
    <div class="row g-0">
        <!-- Book Image -->
        <div class="col-lg-5">
            <div class="book-image-container">
                <div class="book-3d">
                    <div class="book-spine"></div>
                    <div class="book-cover">
                        @if($book->image)
                            <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}">
                        @else
                            <div class="book-cover-placeholder">
                                <i class="fas fa-book-open fa-4x text-white"></i>
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Stock Badge -->
                @if($book->stock <= 5 && $book->stock > 0)
                    <div class="stock-floating-badge">
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow">
                            <i class="fas fa-fire me-1"></i> Stok Terbatas!
                        </span>
                    </div>
                @elseif($book->stock == 0)
                    <div class="stock-floating-badge">
                        <span class="badge bg-danger px-3 py-2 rounded-pill shadow">
                            <i class="fas fa-times-circle me-1"></i> Habis
                        </span>
                    </div>
                @endif
            </div>
        </div>
        
        <!-- Book Info -->
        <div class="col-lg-7">
            <div class="book-info-section">
                <!-- Category -->
                <span class="category-badge">
                    <i class="fas fa-bookmark"></i>
                    {{ $book->category->name ?? 'Uncategorized' }}
                </span>
                
                <!-- Title -->
                <h1 class="book-title-main">{{ $book->title }}</h1>
                
                <!-- Author -->
                <div class="author-info">
                    <div class="author-avatar">
                        {{ strtoupper(substr($book->author, 0, 1)) }}
                    </div>
                    <div>
                        <small class="text-muted d-block">Ditulis oleh</small>
                        <strong style="color: var(--amber-800);">{{ $book->author }}</strong>
                    </div>
                </div>
                
                <!-- Price -->
                <div class="price-box">
                    <div class="price-label">Harga</div>
                    <div class="price-value">Rp {{ number_format($book->price, 0, ',', '.') }}</div>
                </div>
                
                <!-- Stock Info -->
                @if($book->stock > 10)
                    <div class="stock-info available">
                        <span class="stock-dot" style="background: #10b981;"></span>
                        <span>Tersedia {{ $book->stock }} buku</span>
                    </div>
                @elseif($book->stock > 0)
                    <div class="stock-info limited">
                        <span class="stock-dot" style="background: #f59e0b;"></span>
                        <span>Sisa {{ $book->stock }} buku</span>
                    </div>
                @else
                    <div class="stock-info empty">
                        <span class="stock-dot" style="background: #ef4444;"></span>
                        <span>Stok Habis</span>
                    </div>
                @endif
                
                <!-- Add to Cart -->
                @if($book->stock > 0)
                    <form action="{{ route('cart.add', $book) }}" method="POST" class="mb-4">
                        @csrf
                        <div class="d-flex flex-wrap align-items-center gap-3">
                            <div class="qty-selector">
                                <button type="button" class="qty-btn" onclick="decrementQty()">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $book->stock }}" class="qty-input" readonly>
                                <button type="button" class="qty-btn" onclick="incrementQty()">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            
                            <button type="submit" class="btn-add-cart">
                                <i class="fas fa-cart-plus"></i>
                                Tambah ke Keranjang
                            </button>
                            
                            <button type="button" class="btn-wishlist" title="Simpan ke Wishlist">
                                <i class="far fa-heart"></i>
                            </button>
                        </div>
                    </form>
                @else
                    <div class="alert alert-danger d-flex align-items-center gap-3 rounded-3 mb-4">
                        <div class="bg-danger text-white rounded-3 p-3">
                            <i class="fas fa-box-open fa-lg"></i>
                        </div>
                        <div>
                            <strong>Stok Tidak Tersedia</strong>
                            <p class="mb-0 small">Hubungi kami untuk info ketersediaan</p>
                        </div>
                    </div>
                @endif
                
                <!-- Guarantees -->
                <div class="guarantee-list">
                    <span class="guarantee-item">
                        <i class="fas fa-truck"></i> Pengiriman Cepat
                    </span>
                    <span class="guarantee-item">
                        <i class="fas fa-shield-alt"></i> Original 100%
                    </span>
                    <span class="guarantee-item">
                        <i class="fas fa-undo-alt"></i> Garansi Return
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Synopsis -->
<div class="info-card mt-4">
    <div class="info-card-header">
        <h5 class="mb-0 fw-bold" style="color: var(--amber-800);">
            <i class="fas fa-align-left me-2"></i>Sinopsis
        </h5>
    </div>
    <div class="info-card-body">
        <p class="synopsis-text mb-0">
            {{ $book->description ?: 'Belum ada deskripsi untuk buku ini.' }}
        </p>
    </div>
</div>

<!-- Book Details -->
<div class="info-card">
    <div class="info-card-header">
        <h5 class="mb-0 fw-bold" style="color: var(--amber-800);">
            <i class="fas fa-info-circle me-2"></i>Informasi Buku
        </h5>
    </div>
    <div class="info-card-body">
        <div class="detail-grid">
            <div class="detail-item">
                <div class="detail-icon" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe);">
                    <i class="fas fa-building text-primary"></i>
                </div>
                <div class="detail-label">Penerbit</div>
                <div class="detail-value">{{ $book->publisher ?? 'Tidak diketahui' }}</div>
            </div>
            
            <div class="detail-item">
                <div class="detail-icon" style="background: linear-gradient(135deg, #dcfce7, #bbf7d0);">
                    <i class="fas fa-calendar-alt text-success"></i>
                </div>
                <div class="detail-label">Tahun Terbit</div>
                <div class="detail-value">{{ $book->publication_year ?? 'Tidak diketahui' }}</div>
            </div>
            
            <div class="detail-item">
                <div class="detail-icon" style="background: linear-gradient(135deg, #fef3c7, #fde68a);">
                    <i class="fas fa-file-alt" style="color: var(--amber-600);"></i>
                </div>
                <div class="detail-label">Jumlah Halaman</div>
                <div class="detail-value">{{ $book->pages ? $book->pages . ' halaman' : 'Tidak diketahui' }}</div>
            </div>
            
            <div class="detail-item">
                <div class="detail-icon" style="background: linear-gradient(135deg, #f3e8ff, #e9d5ff);">
                    <i class="fas fa-barcode" style="color: #9333ea;"></i>
                </div>
                <div class="detail-label">ISBN</div>
                <div class="detail-value">{{ $book->isbn ?? 'Tidak diketahui' }}</div>
            </div>
        </div>
    </div>
</div>

<!-- Share -->
<div class="info-card">
    <div class="info-card-body">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-share-alt" style="color: var(--amber-600);"></i>
                <span class="text-muted">Bagikan buku ini:</span>
            </div>
            <div class="share-section">
                <a href="https://wa.me/?text={{ urlencode($book->title . ' - ' . url()->current()) }}" target="_blank" class="share-btn whatsapp" title="Share via WhatsApp">
                    <i class="fab fa-whatsapp"></i>
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="share-btn facebook" title="Share via Facebook">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://twitter.com/intent/tweet?text={{ urlencode($book->title) }}&url={{ urlencode(url()->current()) }}" target="_blank" class="share-btn twitter" title="Share via Twitter">
                    <i class="fab fa-twitter"></i>
                </a>
                <button onclick="copyLink()" class="share-btn copy" title="Salin Link" id="copyBtn">
                    <i class="fas fa-link"></i>
                </button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function incrementQty() {
        const input = document.getElementById('quantity');
        if (!input) return;
        const max = parseInt(input.getAttribute('max'));
        const current = parseInt(input.value);
        if (current < max) {
            input.value = current + 1;
        }
    }
    
    function decrementQty() {
        const input = document.getElementById('quantity');
        if (!input) return;
        const current = parseInt(input.value);
        if (current > 1) {
            input.value = current - 1;
        }
    }
    
    function copyLink() {
        navigator.clipboard.writeText('{{ url()->current() }}').then(() => {
            const btn = document.getElementById('copyBtn');
            btn.innerHTML = '<i class="fas fa-check"></i>';
            btn.style.background = '#10b981';
            
            setTimeout(() => {
                btn.innerHTML = '<i class="fas fa-link"></i>';
                btn.style.background = '#6b7280';
            }, 2000);
        });
    }
</script>
@endpush
</div>
@endsection
