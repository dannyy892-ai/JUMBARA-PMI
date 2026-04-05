@extends('layouts.app')

@section('title', 'Verifikasi Email')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card card-custom">
            <div class="card-header bg-danger text-white text-center py-4">
                <h4 class="mb-0">
                    <i class="fas fa-envelope-open-text me-2"></i>
                    Verifikasi Email
                </h4>
                <small>Pastikan email Anda sudah terverifikasi</small>
            </div>

            <div class="card-body p-4">
                <div class="mb-4 text-gray-700">
                    {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
                </div>

                @if (session('status') == 'verification-link-sent')
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        {{ __('A new verification link has been sent to the email address you provided during registration.') }}
                    </div>
                @endif

                <div class="d-flex justify-content-between align-items-center mt-4">
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="btn btn-pmi">
                            <i class="fas fa-paper-plane me-2"></i> {{ __('Resend Verification Email') }}
                        </button>
                    </form>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-link text-danger text-decoration-none fw-bold">
                            {{ __('Log Out') }}
                        </button>
                    </form>
                </div>
            </div>

            <div class="card-footer text-center py-3">
                <small class="text-muted">
                    Butuh bantuan? Hubungi admin untuk verifikasi manual.
                </small>
            </div>
        </div>
    </div>
</div>
@endsection
