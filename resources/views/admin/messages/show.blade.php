@extends('layouts.admin')

@section('title', 'Detail Pesan')
@section('page-title', 'Detail Pesan')

@section('content')
<style>
    .message-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }
    .message-header {
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a855f7 100%);
        padding: 28px;
        position: relative;
        overflow: hidden;
    }
    .message-header::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -50%;
        width: 100%;
        height: 200%;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
        animation: pulse 3s ease-in-out infinite;
    }
    @keyframes pulse {
        0%, 100% { transform: scale(1); opacity: 0.5; }
        50% { transform: scale(1.1); opacity: 0.8; }
    }
    .chat-bubble {
        border-radius: 16px;
        padding: 20px;
        position: relative;
        transition: all 0.3s ease;
    }
    .chat-bubble:hover {
        transform: translateY(-2px);
    }
    .chat-bubble-user {
        background: linear-gradient(135deg, #fff7ed 0%, #ffedd5 100%);
        border: 1px solid #fed7aa;
    }
    .chat-bubble-admin {
        background: linear-gradient(135deg, #ecfdf5 0%, #d1fae5 100%);
        border: 1px solid #a7f3d0;
        margin-left: 3rem;
    }
    .avatar-user {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: bold;
        font-size: 16px;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }
    .avatar-admin {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }
    .status-badge {
        padding: 6px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }
    .reply-form {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-radius: 16px;
        border: 2px solid #e2e8f0;
        transition: all 0.3s ease;
    }
    .reply-form:focus-within {
        border-color: #10b981;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
    }
    .reply-textarea {
        background: transparent;
        border: none;
        resize: none;
        font-size: 15px;
        line-height: 1.6;
    }
    .reply-textarea:focus {
        outline: none;
    }
    .btn-send {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border: none;
        border-radius: 12px;
        padding: 14px 28px;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
    }
    .btn-send:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 25px rgba(16, 185, 129, 0.4);
    }
    .sender-info-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
        padding: 20px;
        border: 1px solid #e2e8f0;
    }
    .timeline-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        position: relative;
    }
    .timeline-dot::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 24px;
        height: 24px;
        border-radius: 50%;
        background: inherit;
        opacity: 0.3;
    }
</style>

<div class="max-w-5xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-envelope-open-text text-white text-lg"></i>
                </div>
                Detail Pesan
            </h1>
            <p class="text-gray-500 mt-2 ml-15">Percakapan dengan pelanggan</p>
        </div>
        <a href="{{ route('admin.messages.index') }}" 
           class="inline-flex items-center gap-2 px-5 py-3 bg-white border-2 border-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-50 hover:border-gray-300 transition-all duration-300 shadow-sm">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl flex items-center gap-3">
            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-check text-green-600"></i>
            </div>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Conversation Area -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Message Header Card -->
            <div class="message-card">
                <div class="message-header">
                    <div class="relative z-10">
                        <div class="flex items-start justify-between mb-4">
                            <h2 class="text-xl font-bold text-white pr-4">{{ $message->subject }}</h2>
                            @if($message->replied_at)
                                <span class="status-badge bg-green-100 text-green-800 flex-shrink-0">
                                    <i class="fas fa-check-circle"></i> Dibalas
                                </span>
                            @else
                                <span class="status-badge bg-amber-100 text-amber-800 flex-shrink-0">
                                    <i class="fas fa-clock"></i> Menunggu
                                </span>
                            @endif
                        </div>
                        <div class="flex items-center gap-3 text-white/80 text-sm">
                            <i class="fas fa-calendar"></i>
                            <span>{{ $message->created_at->format('d F Y, H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Conversation Thread -->
            <div class="space-y-4">
                <!-- Original Message -->
                <div class="flex gap-4">
                    <div class="avatar-user flex-shrink-0">
                        {{ strtoupper(substr($message->user->name ?? 'U', 0, 2)) }}
                    </div>
                    <div class="flex-1">
                        <div class="chat-bubble chat-bubble-user">
                            <div class="flex items-center justify-between mb-3">
                                <div>
                                    <span class="font-semibold text-gray-900">{{ $message->user->name ?? 'Unknown' }}</span>
                                    <span class="text-xs text-gray-500 ml-2">{{ $message->created_at->format('d M Y, H:i') }}</span>
                                </div>
                                <span class="status-badge bg-amber-50 text-amber-700 text-xs">
                                    <i class="fas fa-comment"></i> Pesan Awal
                                </span>
                            </div>
                            <p class="text-gray-800 whitespace-pre-wrap leading-relaxed">{{ $message->content }}</p>
                        </div>
                    </div>
                </div>

                <!-- Replies -->
                @foreach($conversation as $reply)
                    @if($reply->id !== $message->id)
                        <div class="flex gap-4 {{ $reply->sender_type === 'admin' ? 'justify-end' : '' }}">
                            @if($reply->sender_type !== 'admin')
                                <div class="avatar-user flex-shrink-0">
                                    {{ strtoupper(substr($message->user->name ?? 'U', 0, 2)) }}
                                </div>
                            @endif
                            <div class="flex-1 {{ $reply->sender_type === 'admin' ? 'max-w-[85%]' : '' }}">
                                <div class="chat-bubble {{ $reply->sender_type === 'admin' ? 'chat-bubble-admin' : 'chat-bubble-user' }}">
                                    <div class="flex items-center justify-between mb-3">
                                        <div>
                                            <span class="font-semibold {{ $reply->sender_type === 'admin' ? 'text-green-800' : 'text-gray-900' }}">
                                                {{ $reply->sender_type === 'admin' ? 'Admin' : ($message->user->name ?? 'Unknown') }}
                                            </span>
                                            <span class="text-xs text-gray-500 ml-2">{{ $reply->created_at->format('d M Y, H:i') }}</span>
                                        </div>
                                        @if($reply->sender_type === 'admin')
                                            <span class="status-badge bg-green-50 text-green-700 text-xs">
                                                <i class="fas fa-shield-alt"></i> Admin
                                            </span>
                                        @else
                                            <span class="status-badge bg-amber-50 text-amber-700 text-xs">
                                                <i class="fas fa-reply"></i> Balasan
                                            </span>
                                        @endif
                                    </div>
                                    <p class="{{ $reply->sender_type === 'admin' ? 'text-green-900' : 'text-gray-800' }} whitespace-pre-wrap leading-relaxed">{{ $reply->content }}</p>
                                </div>
                            </div>
                            @if($reply->sender_type === 'admin')
                                <div class="avatar-admin flex-shrink-0">
                                    <i class="fas fa-user-shield text-lg"></i>
                                </div>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>

            <!-- Reply Form -->
            <div class="message-card">
                <div class="p-6 border-b border-gray-100">
                    <h3 class="font-semibold text-gray-800 flex items-center gap-2">
                        <div class="w-8 h-8 bg-gradient-to-br from-green-100 to-green-200 rounded-lg flex items-center justify-center">
                            <i class="fas fa-reply text-green-600 text-sm"></i>
                        </div>
                        Balas Pesan
                    </h3>
                </div>
                <form action="{{ route('admin.messages.reply', $message) }}" method="POST" class="p-6">
                    @csrf
                    <div class="reply-form mb-4">
                        <textarea name="content" 
                                  rows="4"
                                  placeholder="Tulis balasan untuk pelanggan..."
                                  class="reply-textarea w-full px-5 py-4 @error('content') border-red-500 @enderror"
                                  required>{{ old('content') }}</textarea>
                    </div>
                    @error('content')
                        <p class="text-red-500 text-sm mb-4 flex items-center gap-2">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                    <div class="flex items-center justify-between">
                        <p class="text-sm text-gray-500 flex items-center gap-2">
                            <i class="fas fa-info-circle text-blue-400"></i>
                            Pelanggan akan menerima notifikasi balasan Anda
                        </p>
                        <button type="submit" class="btn-send flex items-center gap-2">
                            <i class="fas fa-paper-plane"></i>
                            Kirim Balasan
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar - Sender Info -->
        <div class="lg:col-span-1 space-y-6">
            <!-- Sender Profile -->
            <div class="sender-info-card">
                <h4 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-user-circle text-indigo-500"></i>
                    Informasi Pengirim
                </h4>
                
                <div class="text-center mb-6">
                    <div class="w-20 h-20 bg-gradient-to-br from-amber-400 to-amber-600 rounded-full flex items-center justify-center mx-auto mb-3 shadow-lg">
                        <span class="text-white font-bold text-2xl">
                            {{ strtoupper(substr($message->user->name ?? 'U', 0, 2)) }}
                        </span>
                    </div>
                    <h5 class="font-semibold text-gray-900 text-lg">{{ $message->user->name ?? 'Unknown' }}</h5>
                    <p class="text-gray-500 text-sm">{{ $message->user->email ?? '-' }}</p>
                </div>

                <div class="space-y-3">
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                        <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-envelope text-blue-600 text-sm"></i>
                        </div>
                        <div class="overflow-hidden">
                            <p class="text-xs text-gray-500">Email</p>
                            <p class="text-sm font-medium text-gray-800 truncate">{{ $message->user->email ?? '-' }}</p>
                        </div>
                    </div>
                    @if($message->user && $message->user->phone)
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                        <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-phone text-green-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Telepon</p>
                            <p class="text-sm font-medium text-gray-800">{{ $message->user->phone }}</p>
                        </div>
                    </div>
                    @endif
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                        <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                            <i class="fas fa-calendar text-purple-600 text-sm"></i>
                        </div>
                        <div>
                            <p class="text-xs text-gray-500">Bergabung</p>
                            <p class="text-sm font-medium text-gray-800">{{ $message->user->created_at->format('d M Y') ?? '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Conversation Status -->
            <div class="sender-info-card">
                <h4 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-info-circle text-blue-500"></i>
                    Status Percakapan
                </h4>
                
                <div class="space-y-4">
                    <!-- Timeline -->
                    <div class="flex items-start gap-3">
                        <div class="timeline-dot bg-amber-500 mt-1"></div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">Pesan Diterima</p>
                            <p class="text-xs text-gray-500">{{ $message->created_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                    
                    @if($message->is_read)
                    <div class="flex items-start gap-3">
                        <div class="timeline-dot bg-blue-500 mt-1"></div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">Sudah Dibaca</p>
                            <p class="text-xs text-gray-500">Oleh Admin</p>
                        </div>
                    </div>
                    @endif
                    
                    @if($message->replied_at)
                    <div class="flex items-start gap-3">
                        <div class="timeline-dot bg-green-500 mt-1"></div>
                        <div>
                            <p class="text-sm font-medium text-gray-800">Dibalas</p>
                            <p class="text-xs text-gray-500">{{ $message->replied_at->format('d M Y, H:i') }}</p>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="sender-info-card">
                <h4 class="font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <i class="fas fa-chart-pie text-green-500"></i>
                    Statistik
                </h4>
                <div class="grid grid-cols-2 gap-3">
                    <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-xl p-4 text-center">
                        <div class="text-2xl font-bold text-indigo-600">{{ $conversation->count() }}</div>
                        <div class="text-xs text-indigo-600">Total Pesan</div>
                    </div>
                    <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-4 text-center">
                        <div class="text-2xl font-bold text-green-600">{{ $conversation->where('sender_type', 'admin')->count() }}</div>
                        <div class="text-xs text-green-600">Balasan Admin</div>
                    </div>
                </div>
            </div>

            <!-- Delete Option -->
            <div class="sender-info-card border border-red-100 bg-gradient-to-br from-red-50 to-red-100">
                <h4 class="font-semibold text-red-800 mb-3 flex items-center gap-2">
                    <i class="fas fa-exclamation-triangle"></i>
                    Zona Berbahaya
                </h4>
                <p class="text-sm text-red-600 mb-4">Menghapus percakapan ini tidak dapat dibatalkan.</p>
                <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus seluruh percakapan ini? Tindakan ini tidak dapat dibatalkan!')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-4 py-3 bg-white text-red-600 border-2 border-red-200 rounded-xl font-semibold hover:bg-red-600 hover:text-white hover:border-red-600 transition-all duration-300 flex items-center justify-center gap-2">
                        <i class="fas fa-trash"></i>
                        Hapus Percakapan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
