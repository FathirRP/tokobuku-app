@extends('layouts.user')

@section('title', 'Pesan - Toko Buku Litersmedia')

@section('content')
<style>
    .message-page-header {
        margin-bottom: 1.5rem;
    }
    .message-page-header h1 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 0.25rem 0;
    }
    .message-page-header p {
        font-size: 0.9rem;
        color: #6b7280;
        margin: 0;
    }
    .contact-section {
        background: white;
        border-radius: 16px;
        padding: 1.25rem;
        margin-bottom: 1rem;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
    }
    .section-title {
        font-size: 1rem;
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }
    .section-title i {
        color: var(--amber-500);
    }
    .contact-item {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        margin-bottom: 1rem;
    }
    .contact-item:last-child {
        margin-bottom: 0;
    }
    .contact-icon {
        width: 40px;
        height: 40px;
        border-radius: 12px;
        background: linear-gradient(135deg, #fffbeb, #fef3c7);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .contact-icon i {
        color: var(--amber-600);
        font-size: 1rem;
    }
    .contact-info h6 {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1f2937;
        margin-bottom: 0.25rem;
    }
    .contact-info p {
        font-size: 0.85rem;
        color: #6b7280;
        margin: 0;
        line-height: 1.5;
    }
    .form-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
    }
    .form-control {
        border-radius: 12px;
        border: 1.5px solid #e5e7eb;
        padding: 0.75rem 1rem;
        font-size: 0.9375rem;
        transition: all 0.2s;
    }
    .form-control:focus {
        border-color: var(--amber-500);
        box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.1);
    }
    textarea.form-control {
        min-height: 120px;
    }
    .btn-send {
        background: linear-gradient(135deg, var(--amber-500), var(--amber-600));
        color: white;
        border: none;
        border-radius: 12px;
        padding: 0.875rem 1.5rem;
        font-weight: 600;
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        transition: all 0.2s;
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
    }
    .btn-send:hover {
        background: linear-gradient(135deg, var(--amber-600), var(--amber-700));
        color: white;
        transform: translateY(-2px);
    }
    .history-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }
    .history-badge {
        background: var(--amber-100);
        color: var(--amber-700);
        padding: 0.35rem 0.75rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .message-card {
        display: block;
        padding: 1rem;
        background: #f9fafb;
        border-radius: 12px;
        margin-bottom: 0.75rem;
        text-decoration: none;
        transition: all 0.2s;
        border: 1px solid transparent;
    }
    .message-card:last-child {
        margin-bottom: 0;
    }
    .message-card:hover {
        background: #f3f4f6;
        border-color: var(--amber-200);
    }
    .message-card.unread {
        background: #fffbeb;
        border-color: var(--amber-300);
    }
    .message-card .badge-new {
        background: #ef4444;
        color: white;
        font-size: 0.7rem;
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
        font-weight: 600;
    }
    .message-card .subject {
        font-weight: 600;
        color: #1f2937;
        font-size: 0.95rem;
        margin-bottom: 0.25rem;
    }
    .message-card .preview {
        font-size: 0.85rem;
        color: #6b7280;
        margin-bottom: 0.5rem;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .message-card .meta {
        display: flex;
        flex-wrap: wrap;
        gap: 0.75rem;
        font-size: 0.8rem;
        color: #9ca3af;
    }
    .message-card .meta .replied {
        color: #10b981;
    }
    .message-card .chevron {
        color: #9ca3af;
        flex-shrink: 0;
    }
    @media (max-width: 991px) {
        .messages-container {
            padding-bottom: 20px;
        }
    }
</style>

<div class="message-page-header">
    <h1>Hubungi Kami</h1>
    <p>Kirim pesan atau pertanyaan Anda</p>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-4" role="alert" style="border-radius: 12px;">
        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="messages-container">
    <!-- Contact Info -->
    <div class="contact-section">
        <h5 class="section-title">
            <i class="fas fa-info-circle"></i>
            Informasi Kontak
        </h5>
        <div class="contact-item">
            <div class="contact-icon">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="contact-info">
                <h6>Alamat</h6>
                <p>Jl. Contoh No. 123, Jakarta Selatan, DKI Jakarta 12345</p>
            </div>
        </div>
        <div class="contact-item">
            <div class="contact-icon">
                <i class="fas fa-phone"></i>
            </div>
            <div class="contact-info">
                <h6>Telepon</h6>
                <p>+62 812-3456-7890</p>
            </div>
        </div>
        <div class="contact-item">
            <div class="contact-icon">
                <i class="fas fa-envelope"></i>
            </div>
            <div class="contact-info">
                <h6>Email</h6>
                <p>info@litersmedia.com</p>
            </div>
        </div>
        <div class="contact-item">
            <div class="contact-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="contact-info">
                <h6>Jam Operasional</h6>
                <p>Senin - Jumat: 09:00 - 17:00<br>Sabtu: 09:00 - 15:00<br>Minggu: Tutup</p>
            </div>
        </div>
    </div>

    <!-- Contact Form -->
    <div class="contact-section">
        <h5 class="section-title">
            <i class="fas fa-paper-plane"></i>
            Kirim Pesan
        </h5>
        <form action="{{ route('contact.send') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="name" class="form-label">Nama <span class="text-danger">*</span></label>
                <input type="text" name="name" id="name" value="{{ old('name', auth()->user()->name ?? '') }}" required
                    class="form-control @error('name') is-invalid @enderror" placeholder="Nama lengkap Anda">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" id="email" value="{{ old('email', auth()->user()->email ?? '') }}" required
                    class="form-control @error('email') is-invalid @enderror" placeholder="email@contoh.com">
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="subject" class="form-label">Subjek <span class="text-danger">*</span></label>
                <input type="text" name="subject" id="subject" value="{{ old('subject') }}" required
                    class="form-control @error('subject') is-invalid @enderror" placeholder="Topik pesan Anda">
                @error('subject')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label for="message" class="form-label">Pesan <span class="text-danger">*</span></label>
                <textarea name="message" id="message" rows="4" required
                    class="form-control @error('message') is-invalid @enderror" placeholder="Tulis pesan Anda di sini...">{{ old('message') }}</textarea>
                @error('message')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn-send">
                <i class="fas fa-paper-plane"></i>
                Kirim Pesan
            </button>
        </form>
    </div>

    <!-- Message History -->
    @if($messages->count() > 0)
    <div class="contact-section">
        <div class="history-header">
            <h5 class="section-title" style="margin-bottom: 0;">
                <i class="fas fa-history"></i>
                Riwayat Pesan
            </h5>
            <span class="history-badge">{{ $messages->total() }} Pesan</span>
        </div>
        
        @foreach($messages as $message)
            <a href="{{ route('messages.show', $message) }}" class="message-card {{ !$message->is_read && $message->replies->where('sender_type', 'admin')->count() > 0 ? 'unread' : '' }}">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            @if(!$message->is_read && $message->replies->where('sender_type', 'admin')->count() > 0)
                                <span class="badge-new">Balasan Baru</span>
                            @endif
                            <span class="subject">{{ $message->subject }}</span>
                        </div>
                        <p class="preview">{{ Str::limit($message->content, 100) }}</p>
                        <div class="meta">
                            <span><i class="fas fa-clock me-1"></i>{{ $message->created_at->format('d M Y, H:i') }}</span>
                            <span><i class="fas fa-comments me-1"></i>{{ $message->replies->count() }} Balasan</span>
                            @if($message->replied_at)
                                <span class="replied"><i class="fas fa-check-circle me-1"></i>Admin sudah membalas</span>
                            @endif
                        </div>
                    </div>
                    <i class="fas fa-chevron-right chevron ms-2 mt-1"></i>
                </div>
            </a>
        @endforeach
    </div>

    <div class="mt-3">
        {{ $messages->links() }}
    </div>
    @endif
</div>
@endsection
