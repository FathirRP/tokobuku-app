@extends('layouts.user')

@section('title', 'About Us')

@section('content')
<h1 class="page-title">
    <i class="fas fa-info-circle me-2"></i>Tentang Kami
</h1>

<!-- About Card -->
<div class="card mb-4">
    <div class="card-header text-white" style="background: linear-gradient(135deg, var(--amber-600), var(--amber-800));">
        <h5 class="mb-0"><i class="fas fa-book-open me-2"></i>Selamat Datang di Litersmedia</h5>
    </div>
    <div class="card-body">
        <p class="lead mb-4">
            Kami adalah toko buku online yang menyediakan berbagai koleksi buku berkualitas untuk memenuhi kebutuhan membaca Anda. 
            Dengan komitmen untuk menyediakan buku-buku terbaik dan pelayanan yang memuaskan, kami hadir untuk mendampingi perjalanan 
            literasi Anda.
        </p>
        
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="p-4 rounded" style="background-color: var(--amber-50); border-left: 4px solid var(--amber-600);">
                    <h5 class="fw-bold mb-3" style="color: var(--amber-800);">
                        <i class="fas fa-eye me-2"></i>Visi Kami
                    </h5>
                    <p class="text-muted fst-italic mb-0">
                        "Menjadi platform toko buku online terpercaya yang memberikan akses mudah kepada masyarakat untuk mendapatkan 
                        buku-buku berkualitas dengan harga terjangkau."
                    </p>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="p-4 rounded" style="background-color: var(--amber-50); border-left: 4px solid var(--amber-600);">
                    <h5 class="fw-bold mb-3" style="color: var(--amber-800);">
                        <i class="fas fa-bullseye me-2"></i>Misi Kami
                    </h5>
                    <ul class="list-unstyled text-muted mb-0">
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Menyediakan koleksi buku yang lengkap dan berkualitas</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Memberikan pelayanan terbaik kepada setiap pelanggan</li>
                        <li class="mb-2"><i class="fas fa-check text-success me-2"></i>Memudahkan akses masyarakat terhadap buku-buku bermutu</li>
                        <li><i class="fas fa-check text-success me-2"></i>Mendorong budaya membaca di Indonesia</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Why Choose Us -->
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="fas fa-star me-2" style="color: var(--amber-600);"></i>Mengapa Memilih Kami?</h5>
    </div>
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="text-center p-4 rounded border h-100" style="border-color: var(--amber-200) !important;">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 60px; height: 60px; background: linear-gradient(135deg, var(--amber-500), var(--amber-700));">
                        <i class="fas fa-book-open text-white fa-lg"></i>
                    </div>
                    <h6 class="fw-bold" style="color: var(--amber-800);">Koleksi Lengkap</h6>
                    <p class="text-muted small mb-0">Berbagai kategori buku dari fiksi hingga non-fiksi</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="text-center p-4 rounded border h-100" style="border-color: var(--amber-200) !important;">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 60px; height: 60px; background: linear-gradient(135deg, #10b981, #059669);">
                        <i class="fas fa-tags text-white fa-lg"></i>
                    </div>
                    <h6 class="fw-bold" style="color: var(--amber-800);">Harga Terjangkau</h6>
                    <p class="text-muted small mb-0">Harga kompetitif dengan kualitas terbaik</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="text-center p-4 rounded border h-100" style="border-color: var(--amber-200) !important;">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 60px; height: 60px; background: linear-gradient(135deg, #3b82f6, #2563eb);">
                        <i class="fas fa-shipping-fast text-white fa-lg"></i>
                    </div>
                    <h6 class="fw-bold" style="color: var(--amber-800);">Pengiriman Cepat</h6>
                    <p class="text-muted small mb-0">Proses pengiriman yang cepat dan aman</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="text-center p-4 rounded border h-100" style="border-color: var(--amber-200) !important;">
                    <div class="rounded-circle d-inline-flex align-items-center justify-content-center mb-3" 
                         style="width: 60px; height: 60px; background: linear-gradient(135deg, #8b5cf6, #7c3aed);">
                        <i class="fas fa-headset text-white fa-lg"></i>
                    </div>
                    <h6 class="fw-bold" style="color: var(--amber-800);">Layanan 24/7</h6>
                    <p class="text-muted small mb-0">Siap melayani pertanyaan Anda kapan saja</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
