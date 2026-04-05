@extends('layouts.app')

@section('title', 'Lupa Password')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card card-custom">
            <div class="card-header bg-danger text-white text-center py-4">
                <h4 class="mb-0">
                    <i class="fas fa-unlock-alt me-2"></i>
                    Lupa Password
                </h4>
                <small>Masukkan email Anda untuk menerima tautan reset password</small>
            </div>

            <div class="card-body p-4">
                @if (session('status'))
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>{{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.email') }}">
                    @csrf

                    <!-- Email Address -->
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
                            placeholder="Masukkan alamat email Anda"
                        >
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Submit -->
                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-pmi btn-lg">
                            <i class="fas fa-paper-plane me-2"></i>Kirim Link Reset
                        </button>
                    </div>
                </form>
            </div>

            <div class="card-footer text-center py-3">
                <small class="text-muted">
                    Ingat password Anda?
                    <a href="{{ route('login') }}" class="text-decoration-none fw-bold">
                        Masuk di sini
                    </a>
                </small>
            </div>
        </div>
    </div>
</div>
@endsection
