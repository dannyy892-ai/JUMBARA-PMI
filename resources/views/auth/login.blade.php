@extends('layouts.app')

@section('title', 'Login Ketua Tim')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card card-custom">
            <div class="card-header bg-danger text-white text-center py-4">
                <h4 class="mb-0">
                    <i class="fas fa-sign-in-alt me-2"></i>
                    Masuk Akun Ketua Tim
                </h4>
                <small>Login untuk melanjutkan pendaftaran tim JUMBARA</small>
            </div>
            
            <div class="card-body p-4">
                @if (session('status'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i> {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-bold">
                            <i class="fas fa-envelope me-1"></i>Email
                        </label>
                        <input 
                            type="email" 
                            class="form-control @error('email') is-invalid @enderror" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}" 
                            required 
                            autofocus 
                            placeholder="Masukan Email Anda"
                        >
                        @error('email')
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
                            placeholder="Masukkan password Anda"
                        >
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Remember Me -->
                    <div class="mb-3 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember">
                        <label class="form-check-label" for="remember">
                            <i class="fas fa-clock me-1"></i>Ingat saya
                        </label>
                    </div>

                    <!-- Tombol Login dan Lupa Password -->
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <a href="{{ route('password.request') }}" class="text-decoration-none">
                            <i class="fas fa-question-circle me-1"></i>Lupa Password?
                        </a>

                        <button type="submit" class="btn btn-pmi btn-lg">
                            <i class="fas fa-sign-in-alt me-2"></i>Masuk
                        </button>
                    </div>
                </form>
            </div>

            <div class="card-footer text-center py-3">
                <small class="text-muted">
                    Belum punya akun?
                    <a href="{{ route('register.ketua') }}" class="text-decoration-none fw-bold">
                        Daftar di sini
                    </a>
                </small>
            </div>
        </div>
    </div>
</div>
@endsection
