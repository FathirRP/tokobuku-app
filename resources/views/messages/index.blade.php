@extends('layouts.user')

@section('title', 'Pesan - Toko Buku Litersmedia')

@section('content')
<h1 class="page-title">
    <i class="fas fa-envelope me-2"></i>Hubungi Kami
</h1>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="row">
    <!-- Contact Info -->
    <div class="col-lg-5 mb-4">
        <div class="card h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2" style="color: var(--amber-600);"></i>Informasi Kontak</h5>
            </div>
            <div class="card-body">
                <div class="mb-4">
                    <div class="d-flex align-items-start">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3" 
                             style="width: 40px; height: 40px; background-color: var(--amber-100);">
                            <i class="fas fa-map-marker-alt" style="color: var(--amber-600);"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Alamat</h6>
                            <p class="text-muted mb-0 small">Jl. Contoh No. 123, Jakarta Selatan, DKI Jakarta 12345</p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <div class="d-flex align-items-start">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3" 
                             style="width: 40px; height: 40px; background-color: var(--amber-100);">
                            <i class="fas fa-phone" style="color: var(--amber-600);"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Telepon</h6>
                            <p class="text-muted mb-0 small">+62 812-3456-7890</p>
                        </div>
                    </div>
                </div>
                
                <div class="mb-4">
                    <div class="d-flex align-items-start">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3" 
                             style="width: 40px; height: 40px; background-color: var(--amber-100);">
                            <i class="fas fa-envelope" style="color: var(--amber-600);"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Email</h6>
                            <p class="text-muted mb-0 small">info@litersmedia.com</p>
                        </div>
                    </div>
                </div>
                
                <div>
                    <div class="d-flex align-items-start">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3" 
                             style="width: 40px; height: 40px; background-color: var(--amber-100);">
                            <i class="fas fa-clock" style="color: var(--amber-600);"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold mb-1">Jam Operasional</h6>
                            <p class="text-muted mb-0 small">Senin - Jumat: 09:00 - 17:00</p>
                            <p class="text-muted mb-0 small">Sabtu: 09:00 - 15:00</p>
                            <p class="text-muted mb-0 small">Minggu: Tutup</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Form -->
    <div class="col-lg-7 mb-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="fas fa-paper-plane me-2" style="color: var(--amber-600);"></i>Kirim Pesan</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('contact.send') }}" method="POST">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name ?? '') }}" required
                                class="form-control @error('name') is-invalid @enderror">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                            <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email ?? '') }}" required
                                class="form-control @error('email') is-invalid @enderror">
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="subject" class="form-label">Subjek <span class="text-danger">*</span></label>
                        <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required
                            class="form-control @error('subject') is-invalid @enderror">
                        @error('subject')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="message" class="form-label">Pesan <span class="text-danger">*</span></label>
                        <textarea name="message" id="message" rows="5" required
                            class="form-control @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                        @error('message')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-amber w-100">
                        <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Message History -->
@if($messages->count() > 0)
<div class="card mt-2">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="fas fa-history me-2" style="color: var(--amber-600);"></i>Riwayat Pesan</h5>
        <span class="badge rounded-pill" style="background-color: var(--amber-600);">{{ $messages->total() }} Pesan</span>
    </div>
    <div class="card-body p-0">
        <div class="list-group list-group-flush">
            @foreach($messages as $message)
                <a href="{{ route('messages.show', $message) }}" class="list-group-item list-group-item-action {{ !$message->is_read && $message->replies->where('sender_type', 'admin')->count() > 0 ? 'bg-amber-50' : '' }}" style="{{ !$message->is_read && $message->replies->where('sender_type', 'admin')->count() > 0 ? 'background-color: var(--amber-50);' : '' }}">
                    <div class="d-flex w-100 justify-content-between align-items-start">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                @if(!$message->is_read && $message->replies->where('sender_type', 'admin')->count() > 0)
                                    <span class="badge bg-danger">Balasan Baru</span>
                                @endif
                                <h6 class="mb-0 fw-bold">{{ $message->subject }}</h6>
                            </div>
                            <p class="mb-1 text-muted small">{{ Str::limit($message->content, 100) }}</p>
                            <div class="d-flex gap-3">
                                <small class="text-muted">
                                    <i class="fas fa-clock me-1"></i>{{ $message->created_at->format('d M Y, H:i') }}
                                </small>
                                <small class="text-muted">
                                    <i class="fas fa-comments me-1"></i>{{ $message->replies->count() }} Balasan
                                </small>
                                @if($message->replied_at)
                                    <small class="text-success">
                                        <i class="fas fa-check-circle me-1"></i>Admin sudah membalas
                                    </small>
                                @endif
                            </div>
                        </div>
                        <i class="fas fa-chevron-right text-muted"></i>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</div>

<div class="mt-4">
    {{ $messages->links() }}
</div>
@endif
@endsection
