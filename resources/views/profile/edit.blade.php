@extends('layouts.user')

@section('title', 'Profil Saya')

@section('content')
<style>
    .profile-page-header {
        margin-bottom: 1.5rem;
    }
    .profile-page-header h1 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1f2937;
        margin: 0 0 0.25rem 0;
    }
    .profile-page-header p {
        font-size: 0.9rem;
        color: #6b7280;
        margin: 0;
    }
    .profile-card {
        background: white;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 1px 3px rgba(0,0,0,0.08);
        margin-bottom: 1rem;
    }
    .profile-user-card {
        background: linear-gradient(135deg, var(--amber-500), var(--amber-600));
        padding: 2rem 1.5rem;
        text-align: center;
    }
    .user-avatar-lg {
        width: 90px;
        height: 90px;
        border-radius: 50%;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--amber-600);
        font-weight: 700;
        font-size: 2.5rem;
        margin: 0 auto 1rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.2);
    }
    .profile-user-card h4 {
        color: white;
        font-weight: 700;
        margin-bottom: 0.25rem;
    }
    .profile-user-card p {
        color: rgba(255,255,255,0.85);
        font-size: 0.9rem;
        margin-bottom: 0.75rem;
    }
    .status-active {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        background: rgba(255,255,255,0.2);
        color: white;
        padding: 0.35rem 0.85rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    .stats-section {
        padding: 1.25rem;
    }
    .stat-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.75rem 0;
        border-bottom: 1px solid #f3f4f6;
    }
    .stat-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .stat-item:first-child {
        padding-top: 0;
    }
    .stat-label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.9rem;
        color: #6b7280;
    }
    .stat-label i {
        width: 20px;
        color: var(--amber-500);
    }
    .stat-value {
        font-weight: 700;
        color: #1f2937;
    }
    .stat-value.success {
        color: #10b981;
    }
    .section-card {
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
        min-height: 80px;
    }
    .btn-save {
        background: linear-gradient(135deg, var(--amber-500), var(--amber-600));
        color: white;
        border: none;
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s;
    }
    .btn-save:hover {
        background: linear-gradient(135deg, var(--amber-600), var(--amber-700));
        color: white;
        transform: translateY(-2px);
    }
    .danger-section {
        border: 1.5px solid #fecaca;
    }
    .danger-section .section-title {
        color: #dc2626;
    }
    .danger-section .section-title i {
        color: #dc2626;
    }
    .btn-danger-outline {
        background: transparent;
        color: #dc2626;
        border: 1.5px solid #dc2626;
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s;
    }
    .btn-danger-outline:hover {
        background: #dc2626;
        color: white;
    }
    .alert {
        border-radius: 12px;
    }
    @media (max-width: 991px) {
        .profile-container {
            padding-bottom: 20px;
        }
    }
    @media (min-width: 992px) {
        .profile-container {
            display: grid;
            grid-template-columns: 300px 1fr;
            gap: 1.5rem;
            align-items: start;
        }
        .profile-sidebar {
            position: sticky;
            top: 20px;
        }
    }
</style>

<div class="profile-page-header">
    <h1>Profil Saya</h1>
    <p>Kelola informasi akun Anda</p>
</div>

<div class="profile-container">
    <!-- Profile Sidebar -->
    <div class="profile-sidebar">
        <div class="profile-card">
            <div class="profile-user-card">
                <div class="user-avatar-lg">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <h4>{{ auth()->user()->name }}</h4>
                <p>{{ auth()->user()->email }}</p>
                <span class="status-active">
                    <i class="fas fa-check-circle"></i>
                    Akun Aktif
                </span>
            </div>
            <div class="stats-section">
                <div class="stat-item">
                    <span class="stat-label">
                        <i class="fas fa-box"></i>
                        Total Pesanan
                    </span>
                    <span class="stat-value">{{ auth()->user()->orders()->count() }}</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">
                        <i class="fas fa-check-circle"></i>
                        Selesai
                    </span>
                    <span class="stat-value success">{{ auth()->user()->orders()->where('status', 'completed')->count() }}</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">
                        <i class="fas fa-wallet"></i>
                        Total Belanja
                    </span>
                    <span class="stat-value">Rp {{ number_format(auth()->user()->orders()->where('status', '!=', 'cancelled')->sum('total_amount'), 0, ',', '.') }}</span>
                </div>
                <div class="stat-item">
                    <span class="stat-label">
                        <i class="fas fa-calendar"></i>
                        Bergabung
                    </span>
                    <span class="stat-value">{{ auth()->user()->created_at->format('M Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Forms -->
    <div class="profile-main">
        <!-- Update Profile Information -->
        <div class="section-card">
            <h5 class="section-title">
                <i class="fas fa-user-edit"></i>
                Informasi Profil
            </h5>
            
            @if(session('status') === 'profile-updated')
                <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                    <i class="fas fa-check-circle me-2"></i>Profil berhasil diperbarui!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="mb-3">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input type="text" 
                           class="form-control @error('name') is-invalid @enderror" 
                           id="name" 
                           name="name" 
                           value="{{ old('name', auth()->user()->name) }}" 
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           id="email" 
                           name="email" 
                           value="{{ old('email', auth()->user()->email) }}" 
                           required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="phone" class="form-label">Nomor Telepon</label>
                    <input type="tel" 
                           class="form-control @error('phone') is-invalid @enderror" 
                           id="phone" 
                           name="phone" 
                           value="{{ old('phone', auth()->user()->phone) }}"
                           placeholder="Contoh: 081234567890">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="address" class="form-label">Alamat</label>
                    <textarea class="form-control @error('address') is-invalid @enderror" 
                              id="address" 
                              name="address" 
                              rows="3"
                              placeholder="Alamat lengkap Anda">{{ old('address', auth()->user()->address) }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn-save">
                        <i class="fas fa-save"></i>
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        <!-- Update Password -->
        <div class="section-card">
            <h5 class="section-title">
                <i class="fas fa-lock"></i>
                Ubah Password
            </h5>
            
            @if(session('status') === 'password-updated')
                <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
                    <i class="fas fa-check-circle me-2"></i>Password berhasil diperbarui!
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="current_password" class="form-label">Password Saat Ini</label>
                    <input type="password" 
                           class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" 
                           id="current_password" 
                           name="current_password" 
                           required>
                    @error('current_password', 'updatePassword')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password Baru</label>
                    <input type="password" 
                           class="form-control @error('password', 'updatePassword') is-invalid @enderror" 
                           id="password" 
                           name="password" 
                           required>
                    @error('password', 'updatePassword')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <small class="text-muted">Minimal 8 karakter</small>
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                    <input type="password" 
                           class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           required>
                    @error('password_confirmation', 'updatePassword')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn-save">
                        <i class="fas fa-key"></i>
                        Ubah Password
                    </button>
                </div>
            </form>
        </div>

        <!-- Delete Account -->
        <div class="section-card danger-section">
            <h5 class="section-title">
                <i class="fas fa-exclamation-triangle"></i>
                Hapus Akun
            </h5>
            <p style="font-size: 0.9rem; color: #6b7280; margin-bottom: 1rem;">
                Setelah akun dihapus, semua data akan dihapus permanen. Pastikan untuk mengunduh data yang ingin Anda simpan sebelum menghapus akun.
            </p>

            <button type="button" class="btn-danger-outline" data-bs-toggle="modal" data-bs-target="#deleteAccountModal">
                <i class="fas fa-trash"></i>
                Hapus Akun
            </button>
        </div>
    </div>
</div>

<!-- Delete Account Modal -->
<div class="modal fade" id="deleteAccountModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius: 16px; overflow: hidden;">
            <div class="modal-header" style="background: #fef2f2; border-bottom: 1px solid #fecaca;">
                <h5 class="modal-title text-danger">
                    <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus Akun
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('DELETE')
                <div class="modal-body">
                    <p class="mb-3">Apakah Anda yakin ingin menghapus akun? Tindakan ini tidak dapat dibatalkan.</p>
                    
                    <div class="mb-3">
                        <label for="password_delete" class="form-label">Konfirmasi dengan password Anda:</label>
                        <input type="password" 
                               class="form-control @error('password', 'userDeletion') is-invalid @enderror" 
                               id="password_delete" 
                               name="password" 
                               placeholder="Masukkan password"
                               style="border-radius: 12px;"
                               required>
                        @error('password', 'userDeletion')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" style="border-radius: 10px;">Batal</button>
                    <button type="submit" class="btn btn-danger" style="border-radius: 10px;">
                        <i class="fas fa-trash me-2"></i>Hapus Akun
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
