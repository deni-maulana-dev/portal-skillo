@extends('layouts.app')
@section('content')


<div class="container d-flex flex-column justify-content-center align-items-center bg-light" style="min-height: 100vh;">
    
    <!-- Bagian Header & Branding -->
    <div class="text-center mb-4">
        <h2 class="fw-bold text-primary mb-1">Skillo Academy</h2>
        <p class="text-secondary small mb-0">Belajar Coding, Desain, Game, dan Teknologi untuk Anak</p>
    </div>

    <!-- Kotak Login -->
    <div class="card shadow-sm border-0" style="width: 100%; max-width: 400px; border-radius: 12px;">
        <div class="card-body p-4 p-md-5">
            <h5 class="card-title text-center mb-4 fw-semibold text-dark">Portal Staff</h5>

            {{-- Pesan Peringatan jika login gagal --}}
            @if (session('error'))
                <div class="alert alert-danger text-center text-sm py-2 mb-4" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            <form action="/login" method="POST">
                @csrf
                
                <div class="mb-3">
                    <label for="username" class="form-label fw-medium text-secondary">Username</label>
                    <input type="text" class="form-control form-control-lg bg-light border-0 @error('username') is-invalid @enderror" id="username" name="username" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
                    @error('username')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-medium text-secondary">Password</label>
                    <input type="password" class="form-control form-control-lg bg-light border-0 @error('password') is-invalid @enderror" id="password" name="password" placeholder="Masukkan password" required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-primary btn-lg fw-semibold" style="border-radius: 8px;">Masuk</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bagian Footer / Hak Cipta -->
    <div class="text-center mt-5 text-secondary" style="font-size: 0.8rem;">
        &copy; 2026 PT Skillo Logic Indonesia. All rights reserved.
    </div>

</div>
@endsection