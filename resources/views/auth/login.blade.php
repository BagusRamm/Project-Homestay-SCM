@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="row justify-content-center py-3">
    <div class="col-md-6 col-lg-5">
        <div class="noir-card p-4 p-md-5" style="border-top: 4px solid var(--noir-purple);">
            <div class="text-center mb-4">
                <h1 class="h4 noir-section-title mb-0">Login</h1>
            </div>

            <form action="{{ url('/login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="login_email" class="form-label fw-semibold small">Email</label>
                    <input id="login_email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="login_password" class="form-label fw-semibold small">Password</label>
                    <input id="login_password" type="password" name="password" autocomplete="current-password" class="form-control" placeholder="Masukkan password">
                </div>
                <div class="form-check mb-4">
                    <input type="checkbox" name="remember" class="form-check-input" id="remember">
                    <label class="form-check-label small text-muted" for="remember">Ingat saya</label>
                </div>
                <button type="submit" class="btn btn-noir-purple w-100 py-2">Login</button>
            </form>

            <div class="text-center mt-4 small text-muted">
                Belum punya akun? <a href="{{ route('register') }}" class="fw-semibold text-decoration-none">Daftar sekarang</a>
            </div>
        </div>
    </div>
</div>
@endsection
