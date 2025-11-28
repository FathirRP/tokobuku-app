@extends('layouts.user')

@section('title', $book->title)

@push('styles')
<style>
    .book-hero {
        background: linear-gradient(135deg, var(--amber-50) 0%, #fff 50%, var(--amber-50) 100%);
        border-radius: 24px;
        overflow: hidden;
        position: relative;
    }
    
    .book-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -20%;
        width: 60%;
        height: 200%;
        background: linear-gradient(135deg, transparent 0%, var(--amber-100) 50%, transparent 100%);
        transform: rotate(-15deg);
        opacity: 0.5;
    }
    
    .book-image-wrapper {
        position: relative;
        perspective: 1000px;
    }
    
    .book-cover {
        position: relative;
        transform-style: preserve-3d;
        transition: transform 0.5s ease;
        box-shadow: 
            0 25px 50px -12px rgba(0, 0, 0, 0.25),
            0 0 0 1px rgba(0, 0, 0, 0.05);
        border-radius: 8px;
        overflow: hidden;
    }
    
    .book-image-wrapper:hover .book-cover {
        transform: rotateY(-10deg) rotateX(5deg);
    }
    
    .book-cover img {
        width: 100%;
        height: 450px;
        object-fit: cover;
        display: block;
    }
    
    .book-cover-placeholder {
        width: 100%;
        height: 450px;
        background: linear-gradient(135deg, var(--amber-200) 0%, var(--amber-400) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
    }
    
    .book-cover-placeholder::after {
        content: '';
        position: absolute;
        top: 10%;
        left: 10%;
        right: 10%;
        bottom: 10%;
        border: 2px solid rgba(255,255,255,0.3);
        border-radius: 4px;
    }
    
    .book-spine {
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 20px;
        background: linear-gradient(90deg, var(--amber-700) 0%, var(--amber-600) 50%, var(--amber-500) 100%);
        transform: translateX(-100%) rotateY(90deg);
        transform-origin: right center;
    }
    
    .floating-badge {
        position: absolute;
        top: -10px;
        right: -10px;
        z-index: 10;
        animation: float 3s ease-in-out infinite;
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }
    
    .price-tag {
        background: linear-gradient(135deg, var(--amber-500) 0%, var(--amber-700) 100%);
        color: white;
        padding: 1rem 2rem;
        border-radius: 16px;
        display: inline-block;
        position: relative;
        box-shadow: 0 10px 30px -10px rgba(217, 119, 6, 0.5);
    }
    
    .price-tag::before {
        content: '';
        position: absolute;
        top: -5px;
        left: 20px;
        width: 10px;
        height: 10px;
        background: var(--amber-400);
        border-radius: 50%;
    }
    
    .category-pill {
        background: linear-gradient(135deg, var(--amber-100) 0%, var(--amber-200) 100%);
        color: var(--amber-800);
        padding: 0.5rem 1.25rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        border: 1px solid var(--amber-300);
    }
    
    .author-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.5rem 1rem 0.5rem 0.5rem;
        background: white;
        border-radius: 50px;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }
    
    .author-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--amber-400), var(--amber-600));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 0.9rem;
    }
    
    .stock-indicator {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1.25rem;
        border-radius: 12px;
        font-weight: 600;
    }
    
    .stock-indicator.in-stock {
        background: linear-gradient(135deg, #d1fae5 0%, #a7f3d0 100%);
        color: #065f46;
    }
    
    .stock-indicator.limited {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        color: #92400e;
    }
    
    .stock-indicator.out-of-stock {
        background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
        color: #991b1b;
    }
    
    .stock-pulse {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        animation: pulse 2s ease-in-out infinite;
    }
    
    .stock-pulse.green { background: #10b981; }
    .stock-pulse.yellow { background: #f59e0b; }
    .stock-pulse.red { background: #ef4444; }
    
    @keyframes pulse {
        0%, 100% { opacity: 1; transform: scale(1); }
        50% { opacity: 0.5; transform: scale(1.2); }
    }
    
    .info-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.05);
        border: 1px solid rgba(0,0,0,0.05);
        transition: all 0.3s ease;
    }
    
    .info-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px rgba(0,0,0,0.1);
    }
    
    .info-card .icon-wrapper {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }
    
    .description-box {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 20px;
        padding: 2rem;
        border-left: 4px solid var(--amber-500);
        position: relative;
        overflow: hidden;
    }
    
    .description-box::before {
        content: '"';
        position: absolute;
        top: 10px;
        left: 20px;
        font-size: 6rem;
        color: var(--amber-200);
        font-family: Georgia, serif;
        line-height: 1;
    }
    
    .description-text {
        position: relative;
        z-index: 1;
        font-size: 1.05rem;
        line-height: 1.8;
        color: #475569;
    }
    
    .qty-control {
        display: flex;
        align-items: center;
        background: #f1f5f9;
        border-radius: 50px;
        padding: 0.25rem;
    }
    
    .qty-btn {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        border: none;
        background: white;
        color: var(--amber-700);
        font-size: 1.1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    
    .qty-btn:hover {
        background: var(--amber-500);
        color: white;
        transform: scale(1.1);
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
    
    .btn-cart-main {
        background: linear-gradient(135deg, var(--amber-500) 0%, var(--amber-600) 50%, var(--amber-700) 100%);
        background-size: 200% 200%;
        color: white;
        border: none;
        padding: 1rem 2.5rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1.1rem;
        display: inline-flex;
        align-items: center;
        gap: 0.75rem;
        transition: all 0.4s ease;
        box-shadow: 0 10px 30px -10px rgba(217, 119, 6, 0.5);
        position: relative;
        overflow: hidden;
    }
    
    .btn-cart-main::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.3), transparent);
        transition: left 0.5s ease;
    }
    
    .btn-cart-main:hover {
        transform: translateY(-3px);
        box-shadow: 0 20px 40px -15px rgba(217, 119, 6, 0.6);
        background-position: 100% 0;
        color: white;
    }
    
    .btn-cart-main:hover::before {
        left: 100%;
    }
    
    .btn-wishlist {
        width: 56px;
        height: 56px;
        border-radius: 50%;
        border: 2px solid var(--amber-300);
        background: white;
        color: var(--amber-600);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        transition: all 0.3s ease;
    }
    
    .btn-wishlist:hover {
        background: var(--amber-500);
        border-color: var(--amber-500);
        color: white;
        transform: scale(1.1);
    }
    
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--amber-700);
        text-decoration: none;
        font-weight: 600;
        padding: 0.75rem 1.5rem;
        border-radius: 50px;
        background: var(--amber-50);
        transition: all 0.3s ease;
    }
    
    .back-link:hover {
        background: var(--amber-100);
        color: var(--amber-800);
        transform: translateX(-5px);
    }
    
    .features-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
    }
    
    @media (max-width: 768px) {
        .features-grid {
            grid-template-columns: 1fr;
        }
        
        .book-cover img, .book-cover-placeholder {
            height: 350px;
        }
    }
</style>
@endpush

@section('content')
<!-- Back Link -->
<a href="{{ route('books.index') }}" class="back-link mb-4">
    <i class="fas fa-arrow-left"></i>
    Kembali ke Katalog
</a>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4 border-0 shadow-sm" role="alert" style="border-radius: 16px; border-left: 4px solid #10b981 !important;">
        <div class="d-flex align-items-center">
            <div class="me-3" style="width: 40px; height: 40px; background: #d1fae5; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-check text-success"></i>
            </div>
            <div>
                <strong>Berhasil!</strong><br>
                <span class="text-muted">{{ session('success') }}</span>
            </div>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<!-- Main Book Section -->
<div class="book-hero p-4 p-lg-5 mb-4">
    <div class="row g-4 g-lg-5 align-items-start position-relative">
        <!-- Book Cover -->
        <div class="col-lg-4">
            <div class="book-image-wrapper">
                <div class="book-cover">
                    <div class="book-spine"></div>
                    @if($book->image)
                        <img src="{{ asset('storage/' . $book->image) }}" alt="{{ $book->title }}">
                    @else
                        <div class="book-cover-placeholder">
                            <i class="fas fa-book-open fa-4x text-white opacity-75"></i>
                        </div>
                    @endif
                </div>
                
                <!-- Floating Stock Badge -->
                @if($book->stock <= 5 && $book->stock > 0)
                    <div class="floating-badge">
                        <span class="badge bg-warning text-dark px-3 py-2 rounded-pill shadow">
                            <i class="fas fa-fire me-1"></i> Stok Terbatas!
                        </span>
                    </div>
                @elseif($book->stock == 0)
                    <div class="floating-badge">
                        <span class="badge bg-danger px-3 py-2 rounded-pill shadow">
                            <i class="fas fa-times me-1"></i> Habis
                        </span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Book Info -->
        <div class="col-lg-8">
            <!-- Category -->
            <div class="mb-3">
                <span class="category-pill">
                    <i class="fas fa-bookmark"></i>
                    {{ $book->category->name ?? 'Uncategorized' }}
                </span>
            </div>

            <!-- Title -->
            <h1 class="display-5 fw-bold mb-3" style="color: var(--amber-900);">
                {{ $book->title }}
            </h1>

            <!-- Author -->
            <div class="mb-4">
                <div class="author-badge">
                    <div class="author-avatar">
                        {{ strtoupper(substr($book->author, 0, 1)) }}
                    </div>
                    <span class="text-muted">oleh <strong style="color: var(--amber-800);">{{ $book->author }}</strong></span>
                </div>
            </div>

            <!-- Price & Stock Row -->
            <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                <div class="price-tag">
                    <small class="d-block opacity-75" style="font-size: 0.75rem;">Harga</small>
                    <span class="h3 mb-0 fw-bold">Rp {{ number_format($book->price, 0, ',', '.') }}</span>
                </div>
                
                @if($book->stock > 10)
                    <div class="stock-indicator in-stock">
                        <span class="stock-pulse green"></span>
                        <span>Tersedia {{ $book->stock }} buku</span>
                    </div>
                @elseif($book->stock > 0)
                    <div class="stock-indicator limited">
                        <span class="stock-pulse yellow"></span>
                        <span>Sisa {{ $book->stock }} buku</span>
                    </div>
                @else
                    <div class="stock-indicator out-of-stock">
                        <span class="stock-pulse red"></span>
                        <span>Stok Habis</span>
                    </div>
                @endif
            </div>

            <!-- Add to Cart Section -->
            @if($book->stock > 0)
                <form action="{{ route('cart.add', $book) }}" method="POST" class="mb-4">
                    @csrf
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <div class="qty-control">
                            <button type="button" class="qty-btn" onclick="decrementQty()">
                                <i class="fas fa-minus"></i>
                            </button>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $book->stock }}" class="qty-input">
                            <button type="button" class="qty-btn" onclick="incrementQty()">
                                <i class="fas fa-plus"></i>
                            </button>
                        </div>
                        
                        <button type="submit" class="btn-cart-main">
                            <i class="fas fa-shopping-cart"></i>
                            Tambah ke Keranjang
                        </button>
                        
                        <button type="button" class="btn-wishlist" title="Simpan ke Wishlist">
                            <i class="far fa-heart"></i>
                        </button>
                    </div>
                </form>
            @else
                <div class="alert mb-4" style="background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%); border: none; border-radius: 16px; padding: 1.25rem;">
                    <div class="d-flex align-items-center gap-3">
                        <div style="width: 50px; height: 50px; background: #ef4444; border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-box-open text-white fa-lg"></i>
                        </div>
                        <div>
                            <strong class="text-danger">Stok Tidak Tersedia</strong>
                            <p class="mb-0 text-muted small">Hubungi kami untuk info ketersediaan buku ini</p>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Quick Features -->
            <div class="d-flex flex-wrap gap-3">
                <div class="d-flex align-items-center gap-2 text-muted">
                    <i class="fas fa-truck" style="color: var(--amber-500);"></i>
                    <small>Pengiriman Cepat</small>
                </div>
                <div class="d-flex align-items-center gap-2 text-muted">
                    <i class="fas fa-shield-alt" style="color: var(--amber-500);"></i>
                    <small>Original 100%</small>
                </div>
                <div class="d-flex align-items-center gap-2 text-muted">
                    <i class="fas fa-undo" style="color: var(--amber-500);"></i>
                    <small>Garansi Pengembalian</small>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Description Section -->
<div class="description-box mb-4">
    <h5 class="fw-bold mb-3" style="color: var(--amber-800);">
        <i class="fas fa-align-left me-2"></i>Sinopsis
    </h5>
    <p class="description-text mb-0">
        {{ $book->description ?: 'Belum ada deskripsi untuk buku ini.' }}
    </p>
</div>

<!-- Book Details Grid -->
<h5 class="fw-bold mb-3" style="color: var(--amber-800);">
    <i class="fas fa-info-circle me-2"></i>Informasi Buku
</h5>
<div class="features-grid mb-4">
    <div class="info-card">
        <div class="icon-wrapper" style="background: linear-gradient(135deg, #dbeafe, #bfdbfe);">
            <i class="fas fa-building text-primary"></i>
        </div>
        <small class="text-muted d-block mb-1">Penerbit</small>
        <strong>{{ $book->publisher ?? 'Tidak diketahui' }}</strong>
    </div>
    
    <div class="info-card">
        <div class="icon-wrapper" style="background: linear-gradient(135deg, #dcfce7, #bbf7d0);">
            <i class="fas fa-calendar-alt text-success"></i>
        </div>
        <small class="text-muted d-block mb-1">Tahun Terbit</small>
        <strong>{{ $book->publication_year ?? 'Tidak diketahui' }}</strong>
    </div>
    
    <div class="info-card">
        <div class="icon-wrapper" style="background: linear-gradient(135deg, #fef3c7, #fde68a);">
            <i class="fas fa-file-alt" style="color: var(--amber-600);"></i>
        </div>
        <small class="text-muted d-block mb-1">Jumlah Halaman</small>
        <strong>{{ $book->pages ? $book->pages . ' halaman' : 'Tidak diketahui' }}</strong>
    </div>
    
    <div class="info-card">
        <div class="icon-wrapper" style="background: linear-gradient(135deg, #f3e8ff, #e9d5ff);">
            <i class="fas fa-barcode text-purple" style="color: #9333ea;"></i>
        </div>
        <small class="text-muted d-block mb-1">ISBN</small>
        <strong>{{ $book->isbn ?? 'Tidak diketahui' }}</strong>
    </div>
</div>

<!-- Share Section -->
<div class="card border-0 shadow-sm" style="border-radius: 16px;">
    <div class="card-body py-3">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-share-alt" style="color: var(--amber-600);"></i>
                <span class="text-muted">Bagikan buku ini:</span>
            </div>
            <div class="d-flex gap-2">
                <a href="https://wa.me/?text={{ urlencode($book->title . ' - ' . url()->current()) }}" target="_blank" class="btn btn-sm btn-outline-success rounded-circle" style="width: 40px; height: 40px;">
                    <i class="fab fa-whatsapp"></i>
                </a>
                <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}" target="_blank" class="btn btn-sm btn-outline-primary rounded-circle" style="width: 40px; height: 40px;">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://twitter.com/intent/tweet?text={{ urlencode($book->title) }}&url={{ urlencode(url()->current()) }}" target="_blank" class="btn btn-sm btn-outline-info rounded-circle" style="width: 40px; height: 40px;">
                    <i class="fab fa-twitter"></i>
                </a>
                <button onclick="navigator.clipboard.writeText('{{ url()->current() }}'); alert('Link berhasil disalin!');" class="btn btn-sm btn-outline-secondary rounded-circle" style="width: 40px; height: 40px;">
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
        const max = parseInt(input.getAttribute('max'));
        const current = parseInt(input.value);
        if (current < max) {
            input.value = current + 1;
        }
    }
    
    function decrementQty() {
        const input = document.getElementById('quantity');
        const current = parseInt(input.value);
        if (current > 1) {
            input.value = current - 1;
        }
    }
    
    // Smooth scroll for better UX
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            document.querySelector(this.getAttribute('href')).scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
</script>
@endpush
@endsection
