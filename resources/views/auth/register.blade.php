@extends('layouts.app')
@section('title', 'Register')
@section('content')
<div class="row justify-content-center py-3">
    <div class="col-md-6 col-lg-5">
        <div class="noir-card p-4 p-md-5" style="border-top: 4px solid var(--noir-purple);">
            <div class="text-center mb-4">
                <h1 class="h4 noir-section-title mb-0">Register</h1>
            </div>

            <form action="{{ url('/register') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="register_name" class="form-label fw-semibold small">Nama</label>
                    <input id="register_name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" class="form-control @error('name') is-invalid @enderror" placeholder="Nama lengkap">
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="register_email" class="form-label fw-semibold small">Email</label>
                    <input id="register_email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-3">
                    <label for="register_password" class="form-label fw-semibold small">Password</label>
                    <input id="register_password" type="password" name="password" autocomplete="new-password" class="form-control @error('password') is-invalid @enderror" placeholder="Minimal 8 karakter">
                    @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="mb-4">
                    <label for="register_password_confirmation" class="form-label fw-semibold small">Konfirmasi Password</label>
                    <input id="register_password_confirmation" type="password" name="password_confirmation" autocomplete="new-password" class="form-control" placeholder="Ulangi password">
                </div>
                <button type="submit" class="btn btn-noir-purple w-100 py-2">Daftar</button>
            </form>

            <div class="text-center mt-4 small text-muted">
                Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Login di sini</a>
            </div>
        </div>
    </div>
</div>
@endsection
