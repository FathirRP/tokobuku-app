@extends('layouts.admin')

@section('title', 'Detail Pesan')
@section('page-title', 'Detail Pesan')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="mb-6">
        <a href="{{ route('admin.messages.index') }}" class="inline-flex items-center text-gray-600 hover:text-gray-900 transition">
            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
            </svg>
            Kembali ke Daftar Pesan
        </a>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Message Header -->
    <div class="bg-white rounded-xl shadow-lg overflow-hidden mb-6">
        <div class="bg-gradient-to-r from-gray-700 to-gray-800 px-6 py-4">
            <h1 class="text-xl font-bold text-white">{{ $message->subject }}</h1>
            <p class="text-gray-300 text-sm mt-1">
                Dari: {{ $message->user->name ?? 'Unknown' }} ({{ $message->user->email ?? '-' }})
            </p>
        </div>
        <div class="px-6 py-3 bg-gray-50 border-b flex items-center justify-between">
            <span class="text-sm text-gray-600">
                Dikirim pada {{ $message->created_at->format('d F Y, H:i') }}
            </span>
            <div class="flex items-center gap-2">
                @if($message->replied_at)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                        <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Dibalas {{ $message->replied_at->format('d M Y, H:i') }}
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                        Menunggu Balasan
                    </span>
                @endif
            </div>
        </div>
    </div>

    <!-- Conversation Thread -->
    <div class="space-y-4 mb-6">
        <!-- Original Message -->
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
            <div class="p-5">
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-amber-700 font-semibold text-sm">
                            {{ strtoupper(substr($message->user->name ?? 'U', 0, 2)) }}
                        </span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex items-center justify-between mb-2">
                            <div>
                                <span class="font-semibold text-gray-900">{{ $message->user->name ?? 'Unknown' }}</span>
                                <span class="text-xs text-gray-500 ml-2">{{ $message->created_at->format('d M Y, H:i') }}</span>
                            </div>
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                Pesan Awal
                            </span>
                        </div>
                        <div class="text-gray-800 whitespace-pre-wrap">{{ $message->content }}</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Replies -->
        @foreach($conversation as $reply)
            @if($reply->id !== $message->id)
                <div class="bg-white rounded-xl shadow-lg border {{ $reply->sender_type === 'admin' ? 'border-green-200 ml-8' : 'border-gray-200' }} overflow-hidden">
                    <div class="p-5">
                        <div class="flex items-start gap-4">
                            @if($reply->sender_type === 'admin')
                                <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                </div>
                            @else
                                <div class="w-10 h-10 bg-amber-100 rounded-full flex items-center justify-center flex-shrink-0">
                                    <span class="text-amber-700 font-semibold text-sm">
                                        {{ strtoupper(substr($message->user->name ?? 'U', 0, 2)) }}
                                    </span>
                                </div>
                            @endif
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center justify-between mb-2">
                                    <div>
                                        <span class="font-semibold {{ $reply->sender_type === 'admin' ? 'text-green-800' : 'text-gray-900' }}">
                                            {{ $reply->sender_type === 'admin' ? 'Admin' : ($message->user->name ?? 'Unknown') }}
                                        </span>
                                        <span class="text-xs text-gray-500 ml-2">{{ $reply->created_at->format('d M Y, H:i') }}</span>
                                    </div>
                                    @if($reply->sender_type === 'admin')
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                            </svg>
                                            Balasan Admin
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-amber-100 text-amber-800">
                                            Balasan User
                                        </span>
                                    @endif
                                </div>
                                <div class="{{ $reply->sender_type === 'admin' ? 'text-green-900' : 'text-gray-800' }} whitespace-pre-wrap">{{ $reply->content }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    </div>

    <!-- Reply Form -->
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="bg-gray-50 px-6 py-4 border-b border-gray-200">
            <h3 class="font-semibold text-gray-900">Balas Pesan</h3>
        </div>
        <form action="{{ route('admin.messages.reply', $message) }}" method="POST" class="p-6">
            @csrf
            <div class="mb-4">
                <textarea name="content" 
                          rows="4"
                          placeholder="Tulis balasan untuk pelanggan..."
                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-amber-500 focus:border-transparent transition resize-none @error('content') border-red-500 @enderror"
                          required>{{ old('content') }}</textarea>
                @error('content')
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>
            <div class="flex items-center justify-between">
                <p class="text-sm text-gray-500">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Pelanggan akan menerima notifikasi balasan Anda
                </p>
                <button type="submit" 
                        class="px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-lg hover:from-green-700 hover:to-green-800 transition-all duration-200 shadow-lg font-medium">
                    <span class="flex items-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                        </svg>
                        Kirim Balasan
                    </span>
                </button>
            </div>
        </form>
    </div>

    <!-- Delete Option -->
    <div class="mt-6 flex justify-end">
        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus seluruh percakapan ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="inline-flex items-center px-4 py-2 text-sm text-red-600 hover:text-red-800 hover:bg-red-50 rounded-lg transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
                Hapus Percakapan
            </button>
        </form>
    </div>
</div>
@endsection
