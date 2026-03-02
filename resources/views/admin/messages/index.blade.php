@extends('layouts.admin')

@section('title', 'Kelola Pesan')
@section('page-title', 'Kelola Pesan')

@section('content')
<style>
    .stats-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.06);
        padding: 20px;
        transition: all 0.3s ease;
        border: 1px solid #e2e8f0;
    }
    .stats-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
    }
    .stats-icon {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .table-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.08);
        overflow: hidden;
    }
    .table-header {
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a855f7 100%);
        padding: 20px 24px;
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
    .action-btn {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
        border: none;
    }
    .action-btn:hover {
        transform: translateY(-2px);
    }
    .avatar-circle {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 14px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }
    .message-row {
        transition: all 0.3s ease;
    }
    .message-row:hover {
        background: #f8fafc;
    }
    .message-row.unread {
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
    }
    .message-row.unread:hover {
        background: linear-gradient(135deg, #fef9c3 0%, #fef08a 100%);
    }
    .pulse-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        animation: pulse-animation 2s infinite;
    }
    @keyframes pulse-animation {
        0% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); }
        70% { box-shadow: 0 0 0 10px rgba(245, 158, 11, 0); }
        100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
    }
</style>

<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-envelope text-white text-lg"></i>
                </div>
                Kelola Pesan
            </h1>
            <p class="text-gray-500 mt-2 ml-15">Pesan dari pelanggan Toko Buku Litersmedia</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="stats-card">
            <div class="flex items-center gap-4">
                <div class="stats-icon bg-gradient-to-br from-indigo-400 to-indigo-600">
                    <i class="fas fa-envelope text-white"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Pesan</p>
                    <p class="text-2xl font-bold text-gray-800">{{ $messages->total() }}</p>
                </div>
            </div>
        </div>
        <div class="stats-card">
            <div class="flex items-center gap-4">
                <div class="stats-icon bg-gradient-to-br from-amber-400 to-amber-600">
                    <i class="fas fa-envelope-open text-white"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Belum Dibaca</p>
                    <p class="text-2xl font-bold text-amber-600">{{ $messages->where('is_read', false)->count() }}</p>
                </div>
            </div>
        </div>
        <div class="stats-card">
            <div class="flex items-center gap-4">
                <div class="stats-icon bg-gradient-to-br from-green-400 to-green-600">
                    <i class="fas fa-check-circle text-white"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Sudah Dibalas</p>
                    <p class="text-2xl font-bold text-green-600">{{ $messages->whereNotNull('replied_at')->count() }}</p>
                </div>
            </div>
        </div>
        <div class="stats-card">
            <div class="flex items-center gap-4">
                <div class="stats-icon bg-gradient-to-br from-orange-400 to-orange-600">
                    <i class="fas fa-clock text-white"></i>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Menunggu Balasan</p>
                    <p class="text-2xl font-bold text-orange-600">{{ $messages->whereNull('replied_at')->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="mb-6 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl flex items-center gap-3">
            <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-check text-green-600"></i>
            </div>
            {{ session('success') }}
        </div>
    @endif

    @if($messages->isEmpty())
        <div class="table-card p-12 text-center">
            <div class="w-24 h-24 mx-auto mb-6 bg-gradient-to-br from-gray-100 to-gray-200 rounded-full flex items-center justify-center">
                <i class="fas fa-envelope-open text-gray-400 text-4xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-800 mb-2">Belum Ada Pesan</h3>
            <p class="text-gray-500">Tidak ada pesan dari pelanggan saat ini.</p>
        </div>
    @else
        <div class="table-card">
            <div class="table-header">
                <h3 class="text-white font-bold text-lg flex items-center gap-3">
                    <i class="fas fa-inbox"></i>
                    Daftar Pesan Masuk
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full">
                    <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Status
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Pengirim
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Subjek
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Tanggal
                            </th>
                            <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Balasan
                            </th>
                            <th class="px-6 py-4 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                                Aksi
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($messages as $message)
                            <tr class="message-row {{ !$message->is_read ? 'unread' : '' }}">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if(!$message->is_read)
                                        <span class="status-badge bg-amber-100 text-amber-800">
                                            <span class="pulse-dot bg-amber-500"></span>
                                            Belum Dibaca
                                        </span>
                                    @else
                                        <span class="status-badge bg-gray-100 text-gray-600">
                                            <i class="fas fa-check"></i>
                                            Sudah Dibaca
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="avatar-circle bg-gradient-to-br from-amber-400 to-amber-600 text-white">
                                            {{ strtoupper(substr($message->user->name ?? 'U', 0, 2)) }}
                                        </div>
                                        <div>
                                            <div class="font-semibold text-gray-900">{{ $message->user->name ?? 'Unknown' }}</div>
                                            <div class="text-sm text-gray-500">{{ $message->user->email ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="max-w-xs">
                                        <div class="font-semibold text-gray-900 truncate">{{ $message->subject }}</div>
                                        <div class="text-sm text-gray-500 truncate">{{ Str::limit($message->content, 50) }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $message->created_at->format('d M Y') }}</div>
                                    <div class="text-xs text-gray-500">{{ $message->created_at->format('H:i') }} WIB</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($message->replied_at)
                                        <span class="status-badge bg-green-100 text-green-700">
                                            <i class="fas fa-check-circle"></i>
                                            Dibalas
                                        </span>
                                    @else
                                        <span class="status-badge bg-orange-100 text-orange-700">
                                            <i class="fas fa-clock"></i>
                                            Menunggu
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="{{ route('admin.messages.show', $message) }}" 
                                           class="action-btn bg-gradient-to-br from-indigo-100 to-indigo-200 text-indigo-600 hover:from-indigo-500 hover:to-indigo-600 hover:text-white"
                                           title="Lihat & Balas">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pesan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" 
                                                    class="action-btn bg-gradient-to-br from-red-100 to-red-200 text-red-600 hover:from-red-500 hover:to-red-600 hover:text-white"
                                                    title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            @if($messages->hasPages())
                <div class="px-6 py-4 border-t border-gray-100">
                    {{ $messages->links() }}
                </div>
            @endif
        </div>
    @endif
</div>
@endsection
