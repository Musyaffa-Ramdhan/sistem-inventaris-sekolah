@extends('layouts.guest')

@section('title', 'Daftar')

@section('content')
    <div class="auth-card">
        <div class="auth-heading">
            <div class="auth-icon"><i class="bi bi-person-plus"></i></div>
            <h1>Daftar Akun</h1>
            <p>Buat akun baru untuk mulai meminjam barang inventaris.</p>
        </div>

        <form method="POST" action="{{ route('register') }}" data-submit-loading>
            @csrf

            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap <span class="required-star">*</span></label>
                <input type="text"
                       id="name"
                       name="name"
                       value="{{ old('name') }}"
                       class="form-control @error('name') is-invalid @enderror"
                       placeholder="cth: Maya Putri"
                       autocomplete="name"
                       autofocus
                       required>
                @error('name')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email <span class="required-star">*</span></label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="email@sekolah.test"
                       autocomplete="username"
                       required>
                @error('email')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Kata Sandi <span class="required-star">*</span></label>
                <input type="password"
                       id="password"
                       name="password"
                       class="form-control @error('password') is-invalid @enderror"
                       placeholder="Minimal 8 karakter"
                       autocomplete="new-password"
                       required>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi <span class="required-star">*</span></label>
                <input type="password"
                       id="password_confirmation"
                       name="password_confirmation"
                       class="form-control"
                       placeholder="Ulangi kata sandi"
                       autocomplete="new-password"
                       required>
            </div>

            <div class="demo-hint mb-3">
                Akun baru otomatis memiliki peran <strong>User</strong>.
            </div>

            <button type="submit" class="btn btn-primary w-100 btn-auth">
                <i class="bi bi-person-plus me-2"></i>Daftar
            </button>
        </form>

        <p class="auth-footer">
            Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
        </p>
    </div>
@endsection
