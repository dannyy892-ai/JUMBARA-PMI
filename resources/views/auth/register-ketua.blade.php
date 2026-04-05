@extends('layouts.app')

@section('title', 'Daftar Ketua Tim')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card card-custom">
            <div class="card-header bg-danger text-white text-center py-4">
                <h4 class="mb-0">
                    <i class="fas fa-user-plus me-2"></i>
                    Registrasi Ketua Tim
                </h4>
                <small>Daftarkan diri Anda sebagai ketua tim untuk mengikuti JUMBARA</small>
            </div>
            
            <div class="card-body p-4">
                <form method="POST" action="{{ route('register.ketua.store') }}">
                    @csrf
                    
                    <!-- Nama Ketua -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-bold">
                            <i class="fas fa-user me-1"></i>Nama Lengkap Ketua Tim
                        </label>
                        <input 
                            type="text" 
                            class="form-control @error('name') is-invalid @enderror" 
                            id="name" 
                            name="name" 
                            value="{{ old('name') }}" 
                            required 
                            autofocus
                            placeholder="Masukkan nama lengkap Anda"
                        >
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">
                            <i class="fas fa-envelope me-1"></i>Alamat Email
                        </label>
                        <input 
                            type="email" 
                            class="form-control @error('email') is-invalid @enderror" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required
                            placeholder="contoh@email.com"
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Email akan digunakan untuk notifikasi status pendaftaran
                        </div>
                    </div>

                    <!-- Nomor Telepon -->
                    <div class="mb-3">
                        <label for="phone" class="form-label fw-bold">
                            <i class="fas fa-phone me-1"></i>Nomor WhatsApp/Telepon
                        </label>
                        <input 
                            type="tel" 
                            class="form-control @error('phone') is-invalid @enderror" 
                            id="phone" 
                            name="phone" 
                            value="{{ old('phone') }}" 
                            required
                            placeholder="08xxxxxxxxxx"
                        >
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label fw-bold">
                            <i class="fas fa-lock me-1"></i>Password
                        </label>
                        <input 
                            type="password" 
                            class="form-control @error('password') is-invalid @enderror" 
                            id="password" 
                            name="password" 
                            required
                            placeholder="Minimal 8 karakter"
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-bold">
                            <i class="fas fa-lock me-1"></i>Konfirmasi Password
                        </label>
                        <input 
                            type="password" 
                            class="form-control" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            required
                            placeholder="Ulangi password di atas"
                        >
                    </div>

                    <!-- Info Penting -->
                    <div class="alert alert-info">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <strong>Penting:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Setelah registrasi, Anda dapat mengisi form pendaftaran tim</li>
                            <li>Pastikan data yang dimasukkan benar dan valid</li>
                            <li>Satu email hanya bisa digunakan untuk satu tim</li>
                        </ul>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid">
                        <button type="submit" class="btn btn-pmi btn-lg">
                            <i class="fas fa-user-check me-2"></i>Daftar Sekarang
                        </button>
                    </div>
                </form>
            </div>
            
            <div class="card-footer text-center py-3">
                <small class="text-muted">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="text-decoration-none fw-bold">
                        Masuk di sini
                    </a>
                </small>
            </div>
        </div>
    </div>
</div>
@endsection