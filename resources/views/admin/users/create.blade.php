@extends('layouts.admin')

@section('title', 'Tambah User Baru')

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
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 50%, #a855f7 100%);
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
        border-color: #6366f1;
        box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1);
        background: white;
        outline: none;
    }
    .form-input.error {
        border-color: #ef4444;
        background: #fef2f2;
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
        border-color: #6366f1;
        background: white;
    }
    .role-card.selected {
        border-color: #6366f1;
        background: linear-gradient(135deg, #eef2ff 0%, #e0e7ff 100%);
    }
    .btn-gradient-primary {
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
        border: none;
        border-radius: 12px;
        padding: 14px 28px;
        color: white;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
    }
    .btn-gradient-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 25px rgba(99, 102, 241, 0.4);
    }
    .info-card {
        background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        border: 1px solid #bae6fd;
        border-radius: 12px;
        padding: 16px;
    }
</style>

<div class="max-w-4xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800 flex items-center gap-3">
                <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg">
                    <i class="fas fa-user-plus text-white text-lg"></i>
                </div>
                Tambah User Baru
            </h1>
            <p class="text-gray-500 mt-2 ml-15">Buat akun pengguna baru untuk sistem</p>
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
            <h6 class="text-white font-bold text-lg flex items-center gap-3 relative z-10">
                <div class="w-10 h-10 bg-white/20 backdrop-blur rounded-lg flex items-center justify-center">
                    <i class="fas fa-user-plus"></i>
                </div>
                Form Tambah User
            </h6>
        </div>
        
        <div class="p-8">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf

                <!-- Personal Information Section -->
                <div class="mb-8">
                    <h5 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-user-circle text-indigo-500"></i>
                        Informasi Personal
                    </h5>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Name -->
                        <div class="md:col-span-2">
                            <label for="name" class="flex items-center text-sm font-semibold text-gray-700 mb-2">
                                <span class="form-label-icon bg-gradient-to-br from-indigo-100 to-indigo-200 text-indigo-600">
                                    <i class="fas fa-user"></i>
                                </span>
                                Nama Lengkap <span class="text-red-500 ml-1">*</span>
                            </label>
                            <input type="text" 
                                   class="form-input w-full @error('name') error @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   placeholder="Masukkan nama lengkap"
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
                                   value="{{ old('email') }}" 
                                   placeholder="user@example.com"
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
                                   value="{{ old('phone') }}" 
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
                                  placeholder="Jl. Contoh No. 123, Kelurahan, Kecamatan, Kota, Provinsi">{{ old('address') }}</textarea>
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
                        Pilih Role <span class="text-red-500">*</span>
                    </h5>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <label class="role-card {{ old('role') === 'user' ? 'selected' : '' }}" onclick="selectRole('user')">
                            <input type="radio" name="role" value="user" class="hidden" {{ old('role') === 'user' ? 'checked' : '' }} required>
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
                        
                        <label class="role-card {{ old('role') === 'admin' ? 'selected' : '' }}" onclick="selectRole('admin')">
                            <input type="radio" name="role" value="admin" class="hidden" {{ old('role') === 'admin' ? 'checked' : '' }}>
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
                                Password harus minimal <strong>8 karakter</strong>. Disarankan menggunakan kombinasi huruf besar, huruf kecil, angka, dan simbol.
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
                                Password <span class="text-red-500 ml-1">*</span>
                            </label>
                            <input type="password" 
                                   class="form-input w-full @error('password') error @enderror" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Minimal 8 karakter"
                                   required>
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
                                Konfirmasi Password <span class="text-red-500 ml-1">*</span>
                            </label>
                            <input type="password" 
                                   class="form-input w-full" 
                                   id="password_confirmation" 
                                   name="password_confirmation" 
                                   placeholder="Ulangi password"
                                   required>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex flex-col sm:flex-row gap-4 pt-6 border-t border-gray-200">
                    <button type="submit" class="btn-gradient-primary flex items-center justify-center gap-2 flex-1 sm:flex-none">
                        <i class="fas fa-save"></i>
                        Simpan User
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
    document.querySelectorAll('.role-card').forEach(card => {
        card.classList.remove('selected');
    });
    event.currentTarget.classList.add('selected');
    document.querySelector(`input[name="role"][value="${role}"]`).checked = true;
}
</script>
@endsection
