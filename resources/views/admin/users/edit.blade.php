@extends('layouts.admin')

@section('title', 'Edit User')

@section('content')
<style>
    .form-card {
        background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
        border: none;
        border-radius: 20px;
        box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
        overflow: hidden;
    }
    .form-header {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 50%, #b45309 100%);
        padding: 24px 30px;
        position: relative;
        overflow: hidden;
    }
    .form-header::before {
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
    .form-input {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 14px 16px;
        font-size: 15px;
        transition: all 0.3s ease;
        background: #f9fafb;
    }
    .form-input:focus {
        border-color: #f59e0b;
        box-shadow: 0 0 0 4px rgba(245, 158, 11, 0.1);
        background: white;
        outline: none;
    }
    .form-input.error {
        border-color: #ef4444;
        background: #fef2f2;
    }
    .form-input:disabled {
        background: #f3f4f6;
        cursor: not-allowed;
        opacity: 0.7;
    }
    .form-label-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        margin-right: 10px;
    }
    .role-card {
        border: 2px solid #e5e7eb;
        border-radius: 12px;
        padding: 16px;
        cursor: pointer;
        transition: all 0.3s ease;
        background: #f9fafb;
    }
    .role-card:hover {
        border-color: #f59e0b;
        background: white;
    }
    .role-card.selected {
        border-color: #f59e0b;
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
    }
    .role-card.disabled {
        opacity: 0.6;
        cursor: not-allowed;
    }
    .btn-gradient-warning {
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        border: none;
        border-radius: 12px;
        padding: 14px 28px;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(245, 158, 11, 0.3);
    }
    .btn-gradient-warning:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 25px rgba(245, 158, 11, 0.4);
        color: white;
    }
    .info-card {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        border: 1px solid #bae6fd;
        border-radius: 12px;
        padding: 16px;
    }
    .warning-card {
        background: linear-gradient(135deg, #fffbeb 0%, #fef3c7 100%);
        border: 1px solid #fcd34d;
        border-radius: 12px;
        padding: 16px;
    }
    .user-stats-card {
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
        border-radius: 12px;
        padding: 16px;
    }
    .current-info-badge {
        background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
        border: 1px solid #fbbf24;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 13px;
    }
</style>

<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                <div class="w-12 h-12 bg-gradient-to-br from-amber-400 to-amber-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-user-edit text-white text-lg"></i>
                </div>
                Edit User
            </h1>
            <p class="text-gray-500 mt-2 ml-15">Update informasi akun pengguna</p>
        </div>
        <a href="{{ route('admin.users.index') }}" 
           class="inline-flex items-center gap-2 px-5 py-3 bg-white border-2 border-gray-200 text-gray-700 rounded-xl font-semibold hover:bg-gray-50 hover:border-gray-300 transition-all duration-300 shadow-sm">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
    </div>

    <!-- Form Card -->
    <div class="form-card">
        <div class="form-header">
            <div class="flex items-center justify-between relative z-10">
                <h6 class="text-white font-bold text-lg flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 backdrop-blur rounded-lg flex items-center justify-center">
                        <i class="fas fa-edit"></i>
                    </div>
                    Edit: {{ $user->name }}
                </h6>
                <div class="current-info-badge flex items-center gap-2">
                    <i class="fas fa-user text-amber-700"></i>
                    <span class="text-amber-800 font-medium">ID: #{{ $user->id }}</span>
                </div>
            </div>
        </div>
        
        <div class="p-8">
            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Personal Information Section -->
                <div class="mb-8">
                    <h5 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-user-circle text-amber-500"></i>
                        Informasi Personal
                    </h5>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <div class="md:col-span-2">
                            <label for="name" class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                <span class="form-label-icon bg-gradient-to-br from-amber-100 to-amber-200 text-amber-600">
                                    <i class="fas fa-user"></i>
                                </span>
                                Nama Lengkap <span class="text-red-500 ml-1">*</span>
                            </label>
                            <input type="text" 
                                   class="form-input w-full @error('name') error @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $user->name) }}" 
                                   required>
                            @error('name')
                                <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label for="email" class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                <span class="form-label-icon bg-gradient-to-br from-blue-100 to-blue-200 text-blue-600">
                                    <i class="fas fa-envelope"></i>
                                </span>
                                Email Address <span class="text-red-500 ml-1">*</span>
                            </label>
                            <input type="email" 
                                   class="form-input w-full @error('email') error @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email', $user->email) }}" 
                                   required>
                            @error('email')
                                <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div>
                            <label for="phone" class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                <span class="form-label-icon bg-gradient-to-br from-green-100 to-green-200 text-green-600">
                                    <i class="fas fa-phone"></i>
                                </span>
                                Nomor Telepon
                            </label>
                            <input type="text" 
                                   class="form-input w-full @error('phone') error @enderror" 
                                   id="phone" 
                                   name="phone" 
                                   value="{{ old('phone', $user->phone) }}" 
                                   placeholder="08123456789">
                            @error('phone')
                                <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="mt-6">
                        <label for="address" class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                            <span class="form-label-icon bg-gradient-to-br from-orange-100 to-orange-200 text-orange-600">
                                <i class="fas fa-map-marker-alt"></i>
                            </span>
                            Alamat Lengkap
                        </label>
                        <textarea class="form-input w-full @error('address') error @enderror" 
                                  id="address" 
                                  name="address" 
                                  rows="3"
                                  placeholder="Jl. Contoh No. 123, Kelurahan, Kecamatan, Kota, Provinsi">{{ old('address', $user->address) }}</textarea>
                        @error('address')
                            <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                <i class="fas fa-exclamation-circle"></i> {{ $message }}
                            </p>
                        @enderror
                    </div>
                </div>

                <!-- Role Selection Section -->
                <div class="mb-8">
                    <h5 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-user-tag text-purple-500"></i>
                        Role/Hak Akses <span class="text-red-500">*</span>
                    </h5>
                    
                    @if($user->id === auth()->id())
                        <div class="warning-card mb-4">
                            <div class="flex items-start gap-3">
                                <i class="fas fa-exclamation-triangle text-amber-600 mt-0.5"></i>
                                <p class="text-sm text-amber-800">
                                    <strong>Perhatian:</strong> Anda tidak dapat mengubah role akun sendiri untuk alasan keamanan.
                                </p>
                            </div>
                        </div>
                    @endif
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <label class="role-card {{ old('role', $user->role) === 'user' ? 'selected' : '' }} {{ $user->id === auth()->id() ? 'disabled' : '' }}" 
                               @if($user->id !== auth()->id()) onclick="selectRole('user')" @endif>
                            <input type="radio" name="role" value="user" class="hidden" 
                                   {{ old('role', $user->role) === 'user' ? 'checked' : '' }} 
                                   {{ $user->id === auth()->id() ? 'disabled' : '' }} required>
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 bg-gradient-to-br from-blue-400 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                                    <i class="fas fa-user text-white text-xl"></i>
                                </div>
                                <div>
                                    <h6 class="font-bold text-gray-800">Customer</h6>
                                    <p class="text-sm text-gray-500">Pengguna biasa untuk belanja</p>
                                </div>
                            </div>
                        </label>
                        
                        <label class="role-card {{ old('role', $user->role) === 'admin' ? 'selected' : '' }} {{ $user->id === auth()->id() ? 'disabled' : '' }}"
                               @if($user->id !== auth()->id()) onclick="selectRole('admin')" @endif>
                            <input type="radio" name="role" value="admin" class="hidden" 
                                   {{ old('role', $user->role) === 'admin' ? 'checked' : '' }}
                                   {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                            <div class="flex items-center gap-4">
                                <div class="w-14 h-14 bg-gradient-to-br from-red-400 to-red-600 rounded-xl flex items-center justify-center shadow-lg">
                                    <i class="fas fa-user-shield text-white text-xl"></i>
                                </div>
                                <div>
                                    <h6 class="font-bold text-gray-800">Administrator</h6>
                                    <p class="text-sm text-gray-500">Akses penuh ke sistem</p>
                                </div>
                            </div>
                        </label>
                    </div>
                    @if($user->id === auth()->id())
                        <input type="hidden" name="role" value="{{ $user->role }}">
                    @endif
                    @error('role')
                        <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Password Section -->
                <div class="mb-8">
                    <h5 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-lock text-red-500"></i>
                        Keamanan Akun
                    </h5>
                    
                    <div class="info-card mb-6">
                        <div class="flex items-start gap-3">
                            <i class="fas fa-info-circle text-blue-500 mt-0.5"></i>
                            <p class="text-sm text-blue-800">
                                <strong>Info:</strong> Kosongkan field password jika tidak ingin mengubah password. Password minimal <strong>8 karakter</strong>.
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Password -->
                        <div>
                            <label for="password" class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                <span class="form-label-icon bg-gradient-to-br from-red-100 to-red-200 text-red-600">
                                    <i class="fas fa-lock"></i>
                                </span>
                                Password Baru
                            </label>
                            <input type="password" 
                                   class="form-input w-full @error('password') error @enderror" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Kosongkan jika tidak diubah">
                            @error('password')
                                <p class="text-red-500 text-sm mt-2 flex items-center gap-1">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Confirm Password -->
                        <div>
                            <label for="password_confirmation" class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                <span class="form-label-icon bg-gradient-to-br from-red-100 to-red-200 text-red-600">
                                    <i class="fas fa-lock"></i>
                                </span>
                                Konfirmasi Password
                            </label>
                            <input type="password" 
                                   class="form-input w-full" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   placeholder="Ulangi password baru">
                        </div>
                    </div>
                </div>

                <!-- User Stats -->
                <div class="user-stats-card mb-8">
                    <h6 class="font-semibold text-gray-700 mb-4 flex items-center gap-2">
                        <i class="fas fa-chart-bar text-gray-500"></i>
                        Informasi Akun
                    </h6>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="text-center">
                            <div class="w-10 h-10 bg-gradient-to-br from-indigo-400 to-indigo-600 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <i class="fas fa-calendar text-white"></i>
                            </div>
                            <p class="text-xs text-gray-500">Terdaftar</p>
                            <p class="font-semibold text-gray-800 text-sm">{{ $user->created_at->format('d M Y') }}</p>
                        </div>
                        <div class="text-center">
                            <div class="w-10 h-10 bg-gradient-to-br from-green-400 to-green-600 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <i class="fas fa-shopping-cart text-white"></i>
                            </div>
                            <p class="text-xs text-gray-500">Total Order</p>
                            <p class="font-semibold text-gray-800 text-sm">{{ $user->orders()->count() }}</p>
                        </div>
                        <div class="text-center">
                            <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-lg flex items-center justify-center mx-auto mb-2">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                            <p class="text-xs text-gray-500">Update Terakhir</p>
                            <p class="font-semibold text-gray-800 text-sm">{{ $user->updated_at->format('d M Y') }}</p>
                        </div>
                        <div class="text-center">
                            <div class="w-10 h-10 bg-gradient-to-br {{ $user->is_active ? 'from-emerald-400 to-emerald-600' : 'from-red-400 to-red-600' }} rounded-lg flex items-center justify-center mx-auto mb-2">
                                <i class="fas {{ $user->is_active ? 'fa-check' : 'fa-times' }} text-white"></i>
                            </div>
                            <p class="text-xs text-gray-500">Status</p>
                            <p class="font-semibold {{ $user->is_active ? 'text-green-600' : 'text-red-600' }} text-sm">{{ $user->is_active ? 'Aktif' : 'Nonaktif' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                    <button type="submit" class="btn-gradient-warning flex items-center justify-center gap-2 flex-1 sm:flex-none">
                        <i class="fas fa-save"></i>
                        Update User
                    </button>
                    <a href="{{ route('admin.users.index') }}" 
                       class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-gray-200 transition-all duration-300">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function selectRole(role) {
    document.querySelectorAll('.role-card:not(.disabled)').forEach(card => {
        card.classList.remove('selected');
    });
    event.currentTarget.classList.add('selected');
    document.querySelector(`input[name="role"][value="${role}"]`).checked = true;
}
</script>
@endsection
