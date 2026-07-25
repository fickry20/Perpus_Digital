@extends('layouts.app')

@section('title', 'Pengaturan Profil')
@section('page-title', 'Profil Saya')

@section('content')
<div class="row g-4">
    <!-- Informasi Profil -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <i class="fas fa-user-circle me-2" style="color: var(--accent);"></i>
                Informasi Profil
            </div>
            <div class="card-body">
                <form method="post" action="{{ route('profile.update') }}">
                    @csrf
                    @method('patch')

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Lengkap</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name">
                        @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">Alamat Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="username">
                        @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Peran (Role)</label>
                        <input type="text" class="form-control" value="{{ strtoupper($user->role ?? 'MEMBER') }}" disabled style="background: #f8fafc; font-weight: 600;">
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary d-flex align-items-center gap-2">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>

                    @if (session('status') === 'profile-updated')
                        <div class="alert alert-success mt-3 mb-0 py-2" role="alert">
                            <i class="fas fa-check-circle me-2"></i> Profil berhasil diperbarui.
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>

    <!-- Ubah Kata Sandi -->
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header">
                <i class="fas fa-lock me-2" style="color: var(--accent);"></i>
                Ubah Kata Sandi
            </div>
            <div class="card-body">
                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')

                    <div class="mb-3">
                        <label for="current_password" class="form-label">Kata Sandi Saat Ini</label>
                        <input type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" id="current_password" name="current_password" required autocomplete="current-password">
                        @error('current_password', 'updatePassword')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Kata Sandi Baru</label>
                        <input type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" id="password" name="password" required autocomplete="new-password">
                        @error('password', 'updatePassword')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
                        @error('password_confirmation', 'updatePassword')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" class="btn btn-primary d-flex align-items-center gap-2">
                            <i class="fas fa-key"></i> Perbarui Kata Sandi
                        </button>
                    </div>

                    @if (session('status') === 'password-updated')
                        <div class="alert alert-success mt-3 mb-0 py-2" role="alert">
                            <i class="fas fa-check-circle me-2"></i> Kata sandi berhasil diperbarui.
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
