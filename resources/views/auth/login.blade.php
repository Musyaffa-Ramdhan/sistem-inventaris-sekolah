@extends('layouts.guest')

@section('title', 'Masuk')

@section('content')
    <div class="auth-card">
        <div class="auth-heading">
            <div class="auth-icon"><i class="bi bi-box-arrow-in-right"></i></div>
            <h1>Inventaris Sekolah</h1>
            <p>Masuk untuk mengelola dan memantau inventaris sekolah.</p>
        </div>

        <form method="POST" action="{{ route('login') }}" data-submit-loading>
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email <span class="required-star">*</span></label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror"
                       placeholder="email@sekolah.test"
                       autocomplete="username"
                       autofocus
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
                       placeholder="Masukkan kata sandi"
                       autocomplete="current-password"
                       required>
                @error('password')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-check mb-3">
                <input type="checkbox" id="remember" name="remember" class="form-check-input" @checked(old('remember'))>
                <label for="remember" class="form-check-label">Ingat saya</label>
            </div>

            <button type="submit" class="btn btn-primary w-100 btn-auth">
                <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
            </button>
        </form>

        @if (app()->environment('local'))
            <div class="auth-divider">Akun demo</div>
            <div class="demo-hint">
                <strong>Admin:</strong> <code>admin@sekolah.test</code> &middot; kata sandi <code>password</code><br>
                <strong>User:</strong> <code>maya@sekolah.test</code> &middot; kata sandi <code>password</code>
            </div>
        @endif

        <p class="auth-footer">
            Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
        </p>
    </div>
@endsection
