@extends('layouts.user')

@section('title', $message->subject . ' - Toko Buku Litersmedia')

@push('styles')
<style>
    .message-hero {
        background: linear-gradient(135deg, var(--amber-600) 0%, var(--amber-800) 100%);
        border-radius: 20px;
        position: relative;
        overflow: hidden;
    }
    
    .message-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -30%;
        width: 60%;
        height: 200%;
        background: linear-gradient(135deg, transparent 0%, rgba(255,255,255,0.1) 50%, transparent 100%);
        transform: rotate(-15deg);
    }
    
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: #6b7280;
        text-decoration: none;
        font-weight: 600;
        padding: 0.5rem 0;
        transition: all 0.3s ease;
    }
    
    .back-link:hover {
        color: var(--amber-600);
        transform: translateX(-3px);
    }
    
    .back-link i {
        width: 32px;
        height: 32px;
        background: #f3f4f6;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .message-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        border: 1px solid rgba(0,0,0,0.05);
        overflow: hidden;
        transition: all 0.3s ease;
    }
    
    .message-card:hover {
        box-shadow: 0 8px 30px rgba(0,0,0,0.12);
    }
    
    .message-user {
        border-left: 4px solid var(--amber-500);
    }
    
    .message-admin {
        border-left: 4px solid #10b981;
        margin-left: 2rem;
    }
    
    .avatar-user {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--amber-400), var(--amber-600));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    
    .avatar-admin {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        background: linear-gradient(135deg, #34d399, #10b981);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        flex-shrink: 0;
    }
    
    .message-content {
        background: #f8fafc;
        border-radius: 12px;
        padding: 1rem 1.25rem;
        margin-top: 0.75rem;
        line-height: 1.7;
        white-space: pre-wrap;
    }
    
    .message-user .message-content {
        background: linear-gradient(135deg, var(--amber-50), #fff);
        border: 1px solid var(--amber-100);
    }
    
    .message-admin .message-content {
        background: linear-gradient(135deg, #ecfdf5, #fff);
        border: 1px solid #d1fae5;
    }
    
    .badge-original {
        background: linear-gradient(135deg, var(--amber-100), var(--amber-200));
        color: var(--amber-800);
        padding: 0.35rem 0.85rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .badge-admin {
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        color: #065f46;
        padding: 0.35rem 0.85rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .badge-you {
        background: linear-gradient(135deg, var(--amber-100), var(--amber-200));
        color: var(--amber-800);
        padding: 0.35rem 0.85rem;
        border-radius: 50px;
        font-size: 0.75rem;
        font-weight: 600;
    }
    
    .reply-form-card {
        background: white;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.1);
        overflow: hidden;
    }
    
    .reply-form-header {
        background: linear-gradient(135deg, var(--amber-50), var(--amber-100));
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--amber-200);
    }
    
    .reply-textarea {
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 1rem;
        font-size: 1rem;
        transition: all 0.3s ease;
        resize: none;
    }
    
    .reply-textarea:focus {
        outline: none;
        border-color: var(--amber-500);
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
    }
    
    .btn-send {
        background: linear-gradient(135deg, var(--amber-500), var(--amber-700));
        color: white;
        border: none;
        padding: 0.875rem 2rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: 1rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(217, 119, 6, 0.3);
    }
    
    .btn-send:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(217, 119, 6, 0.4);
        color: white;
    }
    
    .timestamp {
        font-size: 0.8rem;
        color: #94a3b8;
    }
    
    .conversation-timeline {
        position: relative;
    }
    
    .conversation-timeline::before {
        content: '';
        position: absolute;
        left: 25px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: linear-gradient(180deg, var(--amber-200) 0%, #d1fae5 100%);
    }
    
    .timeline-item {
        position: relative;
        padding-left: 60px;
        margin-bottom: 1.5rem;
    }
    
    .timeline-dot {
        position: absolute;
        left: 17px;
        top: 20px;
        width: 18px;
        height: 18px;
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.15);
    }
    
    .timeline-dot-user {
        background: var(--amber-500);
    }
    
    .timeline-dot-admin {
        background: #10b981;
    }
    
    @media (max-width: 768px) {
        .message-admin {
            margin-left: 0;
        }
        
        .conversation-timeline::before {
            display: none;
        }
        
        .timeline-item {
            padding-left: 0;
        }
        
        .timeline-dot {
            display: none;
        }
        
        .message-hero {
            border-radius: 16px;
            padding: 1.25rem !important;
        }
        
        .message-hero h2 {
            font-size: 1.1rem;
        }
    }
    
    @media (max-width: 991px) {
        .messages-detail-container {
            padding-bottom: 20px;
        }
    }
</style>
@endpush

@section('content')
<!-- Back Link -->
<a href="{{ route('messages.index') }}" class="back-link mb-4">
    <i class="fas fa-arrow-left"></i>
    Kembali ke Pesan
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

<!-- Message Header -->
<div class="message-hero text-white p-4 p-md-5 mb-4">
    <div class="position-relative">
        <div class="d-flex align-items-center mb-3">
            <div class="me-3" style="width: 50px; height: 50px; background: rgba(255,255,255,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-envelope-open fa-lg"></i>
            </div>
            <div>
                <small class="opacity-75">Percakapan dengan Admin</small>
                <h2 class="mb-0 fw-bold">{{ $message->subject }}</h2>
            </div>
        </div>
        <div class="d-flex flex-wrap gap-3 mt-3">
            <div class="d-flex align-items-center">
                <i class="fas fa-calendar me-2 opacity-75"></i>
                <small>Dimulai {{ $message->created_at->format('d M Y, H:i') }}</small>
            </div>
            <div class="d-flex align-items-center">
                <i class="fas fa-comments me-2 opacity-75"></i>
                <small>{{ $conversation->count() + 1 }} pesan</small>
            </div>
            @if($message->replied_at)
                <div class="d-flex align-items-center">
                    <i class="fas fa-check-circle me-2" style="color: #a7f3d0;"></i>
                    <small>Admin sudah membalas</small>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Conversation Thread -->
<div class="conversation-timeline mb-4">
    <!-- Original Message -->
    <div class="timeline-item">
        <div class="timeline-dot timeline-dot-user"></div>
        <div class="message-card message-user">
            <div class="p-4">
                <div class="d-flex">
                    <div class="avatar-user me-3">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                            <div>
                                <span class="fw-bold" style="color: var(--amber-800);">Anda</span>
                                <span class="timestamp ms-2">{{ $message->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            <span class="badge-original">
                                <i class="fas fa-star me-1"></i>Pesan Awal
                            </span>
                        </div>
                        <div class="message-content">{{ $message->content }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Replies -->
    @foreach($conversation as $reply)
        <div class="timeline-item">
            <div class="timeline-dot {{ $reply->sender_type === 'admin' ? 'timeline-dot-admin' : 'timeline-dot-user' }}"></div>
            <div class="message-card {{ $reply->sender_type === 'admin' ? 'message-admin' : 'message-user' }}">
                <div class="p-4">
                    <div class="d-flex">
                        @if($reply->sender_type === 'admin')
                            <div class="avatar-admin me-3">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                        @else
                            <div class="avatar-user me-3">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </div>
                        @endif
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-2">
                                <div>
                                    <span class="fw-bold" style="color: {{ $reply->sender_type === 'admin' ? '#065f46' : 'var(--amber-800)' }};">
                                        {{ $reply->sender_type === 'admin' ? 'Admin Litersmedia' : 'Anda' }}
                                    </span>
                                    <span class="timestamp ms-2">{{ $reply->created_at->format('d M Y, H:i') }}</span>
                                </div>
                                @if($reply->sender_type === 'admin')
                                    <span class="badge-admin">
                                        <i class="fas fa-check-circle me-1"></i>Balasan Admin
                                    </span>
                                @else
                                    <span class="badge-you">
                                        <i class="fas fa-reply me-1"></i>Balasan Anda
                                    </span>
                                @endif
                            </div>
                            <div class="message-content">{{ $reply->content }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Reply Form -->
<div class="reply-form-card">
    <div class="reply-form-header">
        <h5 class="mb-0 fw-bold" style="color: var(--amber-800);">
            <i class="fas fa-reply me-2"></i>Balas Pesan
        </h5>
        <small class="text-muted">Tulis balasan untuk melanjutkan percakapan</small>
    </div>
    <form action="{{ route('messages.reply', $message) }}" method="POST" class="p-4">
        @csrf
        <div class="mb-4">
            <textarea name="content" 
                      rows="4"
                      placeholder="Tulis balasan Anda di sini..."
                      class="form-control reply-textarea @error('content') is-invalid @enderror"
                      required>{{ old('content') }}</textarea>
            @error('content')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                Balasan akan terkirim langsung ke admin
            </small>
            <button type="submit" class="btn-send">
                <i class="fas fa-paper-plane"></i>
                Kirim Balasan
            </button>
        </div>
    </form>
</div>

<!-- Quick Tips -->
<div class="card mt-4 border-0 shadow-sm" style="border-radius: 16px; background: linear-gradient(135deg, #f0fdf4, #ecfdf5);">
    <div class="card-body py-3">
        <div class="d-flex align-items-center">
            <div class="me-3" style="width: 40px; height: 40px; background: #d1fae5; border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-lightbulb text-success"></i>
            </div>
            <div>
                <strong class="text-success">Tips:</strong>
                <span class="text-muted">Balasan admin biasanya membutuhkan waktu 1x24 jam pada hari kerja.</span>
            </div>
        </div>
    </div>
</div>
@endsection
