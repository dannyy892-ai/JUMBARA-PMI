@extends('layouts.app')

@section('title', 'Profile - JUMBARA PMI')

@section('content')
<div class="py-4 py-lg-5 bg-light min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-lg-10 col-xl-9">
                
                {{-- Alerts --}}
                @if (session('status') === 'profile-updated')
                    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-check-circle fs-4 me-3 text-success"></i>
                            <div>
                                <h6 class="mb-1 fw-bold">Profil Berhasil Diperbarui!</h6>
                                <small>Data profil Anda telah tersimpan.</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('status') === 'password-updated')
                    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 mb-4" role="alert">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-lock-open fs-4 me-3 text-success"></i>
                            <div>
                                <h6 class="mb-1 fw-bold">Password Berhasil Diperbarui!</h6>
                                <small>Password baru Anda telah aktif.</small>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <div class="row g-4 g-lg-5">
                    
                    {{-- Profile Information - Left Column --}}
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden" style="transition: all 0.3s ease; backdrop-filter: blur(10px);">
                            <div class="card-header bg-gradient-primary text-white border-0 py-4 px-4 px-md-5">
                                <h3 class="mb-0 fw-bold">
                                    <i class="fas fa-user-circle me-3 fs-4 opacity-90"></i>
                                    Informasi Profil
                                </h3>
                            </div>
                            <div class="card-body p-4 p-md-5">
                                
                                {{-- Avatar & Role --}}
                                <div class="text-center mb-5 pb-4 border-bottom pb-md-4">
                                    <div class="position-relative d-inline-block mb-4">
                                        <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&size=130&background=dc3545&color=fff&bold=true&font-size=0.6" 
                                             alt="{{ $user->name }}" class="rounded-circle shadow-lg border border-4 border-white img-fluid" 
                                             style="width: 130px; height: 130px; object-fit: cover;">
                                        <div class="position-absolute bottom-0 end-0 p-2 border border-4 border-white rounded-circle bg-success shadow-sm">
                                            <i class="fas fa-circle-check text-white small"></i>
                                        </div>
                                    </div>
                                    <h2 class="h3 fw-bold mb-2 text-dark lh-1">{{ $profileData['name'] }}</h2>
                                    <span class="badge px-4 py-2 fs-6 fw-semibold rounded-pill {{ $user->isKetua() ? 'bg-gradient-ketua' : 'bg-secondary' }} shadow-sm">
                                        <i class="fas fa-user-tie me-2"></i>
                                        {{ $user->isKetua() ? 'KETUA TIM' : strtoupper($profileData['role']) }}
                                    </span>
                                </div>

                                {{-- User Info Grid --}}
                                <div class="row g-4 mb-5">
                                    <div class="col-md-4">
                                        <div class="info-card text-center h-100 p-3 rounded-3 bg-white shadow-sm border border-light hover-lift">
                                            <div class="info-icon mb-2">
                                                <i class="fas fa-user text-primary fs-2"></i>
                                            </div>
                                            <h6 class="fw-bold text-dark mb-1 text-break">{{ Str::limit($profileData['name'], 30) }}</h6>
                                            <small class="text-muted">Nama Lengkap</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="info-card text-center h-100 p-3 rounded-3 bg-white shadow-sm border border-light hover-lift">
                                            <div class="info-icon mb-2">
                                                <i class="fas fa-envelope text-info fs-2"></i>
                                            </div>
                                            <h6 class="fw-semibold text-dark mb-1 text-break small">{{ Str::limit($profileData['email'], 35) }}</h6>
                                            <small class="text-muted">Email</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4">
                                        <div class="info-card text-center h-100 p-3 rounded-3 bg-white shadow-sm border border-light hover-lift">
                                            <div class="info-icon mb-2">
                                                <i class="fas fa-phone text-success fs-2"></i>
                                            </div>
                                            <h6 class="fw-semibold text-dark mb-1 text-break">{{ $profileData['phone'] ?? '-' }}</h6>
                                            <small class="text-muted">Telepon</small>
                                        </div>
                                    </div>
                                </div>

                                {{-- Team Info for Ketua --}}
                                @if(isset($profileData['school_name']))
                                <div class="team-section mb-4 p-4 rounded-4 bg-gradient-light border border-light shadow-sm">
                                    <h5 class="fw-bold text-primary mb-4">
                                        <i class="fas fa-users me-2"></i>
                                        Data Tim
                                    </h5>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <div class="info-card-team p-3 rounded-3 bg-white shadow">
                                                <div class="d-flex align-items-center">
                                                    <div class="info-icon me-3">
                                                        <i class="fas fa-school text-warning fs-3"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="fw-bold text-dark mb-1 text-break">{{ $profileData['school_name'] }}</h6>
                                                        <small class="text-muted">Nama Sekolah</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="info-card-team p-3 rounded-3 bg-white shadow">
                                                <div class="d-flex align-items-center">
                                                    <div class="info-icon me-3">
                                                        <i class="fas fa-layer-group text-info fs-3"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="fw-bold text-dark mb-1">{{ $profileData['level'] }}</h6>
                                                        <small class="text-muted">{{ $profileData['member_count'] }} Anggota</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="info-card-team p-3 rounded-3 bg-white shadow">
                                                <div class="d-flex align-items-center">
                                                    <div class="info-icon me-3">
                                                        <i class="fas fa-chalkboard-teacher text-secondary fs-3"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="fw-semibold text-dark mb-1 text-break">{{ $profileData['mentor_name'] }}</h6>
                                                        <small class="text-muted">Pembina</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="info-card-team p-3 rounded-3 bg-white shadow">
                                                <div class="d-flex align-items-center">
                                                    <div class="info-icon me-3">
                                                        <i class="fas fa-mobile-alt text-success fs-3"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="fw-semibold text-dark mb-1">{{ $profileData['mentor_phone'] }}</h6>
                                                        <small class="text-muted">HP Pembina</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mt-4 pt-3 border-top border-light">
                                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
                                            <span class="fw-bold text-primary">
                                                <i class="fas fa-clipboard-list me-1"></i>
                                                Status Tim: 
                                                <span class="badge px-3 py-2 rounded-pill fs-6 fw-semibold bg-{{ $profileData['status'] == 'approved' ? 'success' : ($profileData['status'] == 'pending' ? 'warning text-dark' : 'danger') }}">
                                                    {{ ucfirst(str_replace('_', ' ', $profileData['status'])) }}
                                                </span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                {{-- Edit Button --}}
                                <div class="text-center mt-4 pt-4 border-top border-light">
                                    <button class="btn btn-primary btn-lg px-5 py-3 shadow-sm w-100 w-md-auto rounded-pill hover-scale" data-bs-toggle="modal" data-bs-target="#editProfileModal" style="transition: all 0.3s ease;">
                                        <i class="fas fa-edit me-2"></i>
                                        Edit Informasi Profil
                                    </button>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Password Update - Right Column --}}
                    <div class="col-lg-4">
                        <div class="card border-0 shadow-sm h-100 rounded-4 overflow-hidden hover-shadow-lg" style="transition: all 0.3s ease;">
                            <div class="card-header bg-gradient-warning text-dark border-0 py-4 px-4">
                                <h4 class="mb-0 fw-bold">
                                    <i class="fas fa-lock me-3 fs-4 opacity-90"></i>
                                    Keamanan Password
                                </h4>
                            </div>
                            <div class="card-body p-4 p-lg-5">
                                <form id="passwordForm">
                                    @csrf
                                    @method('PUT')

                                    {{-- Current Password --}}
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold mb-2">
                                            <i class="fas fa-key text-muted me-2"></i>
                                            Password Saat Ini
                                        </label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text bg-white border-end-0 rounded-start-4 shadow-sm">
                                                <i class="fas fa-lock text-muted"></i>
                                            </span>
                                            <input type="password" class="form-control form-control-lg rounded-end-4 border-start-0 shadow-sm @error('current_password') is-invalid @enderror" 
                                                   id="current_password" name="current_password" placeholder="Masukkan password lama" autocomplete="current-password" required>
                                        </div>
                                        @error('current_password')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- New Password --}}
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold mb-2">
                                            <i class="fas fa-lock-open text-muted me-2"></i>
                                            Password Baru
                                        </label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text bg-white border-end-0 rounded-start-4 shadow-sm">
                                                <i class="fas fa-unlock text-info"></i>
                                            </span>
                                            <input type="password" class="form-control form-control-lg rounded-end-4 border-start-0 shadow-sm @error('password') is-invalid @enderror" 
                                                   id="password" name="password" placeholder="Password baru (min 8 char)" minlength="8" autocomplete="new-password" required>
                                        </div>
                                        @error('password')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    {{-- Confirm Password --}}
                                    <div class="mb-4">
                                        <label class="form-label fw-semibold mb-2">
                                            <i class="fas fa-check-double text-muted me-2"></i>
                                            Konfirmasi Password
                                        </label>
                                        <div class="input-group input-group-lg">
                                            <span class="input-group-text bg-white border-end-0 rounded-start-4 shadow-sm">
                                                <i class="fas fa-check-circle text-success"></i>
                                            </span>
                                            <input type="password" class="form-control form-control-lg rounded-end-4 border-start-0 shadow-sm @error('password_confirmation') is-invalid @enderror" 
                                                   id="password_confirmation" name="password_confirmation" placeholder="Ulangi password baru" autocomplete="new-password" required>
                                        </div>
                                        @error('password_confirmation')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn btn-warning btn-lg w-100 rounded-pill shadow-lg px-5 py-3 fw-bold text-dark position-relative overflow-hidden hover-scale" id="passwordSubmit" style="transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);">
                                        <span class="btn-text">
                                            <i class="fas fa-save me-2"></i>
                                            Update Password
                                        </span>
                                        <span class="spinner-border spinner-border-sm position-absolute start-50 top-50 translate-middle d-none" id="passwordSpinner" role="status"></span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

{{-- Edit Profile Modal --}}
<div class="modal fade" id="editProfileModal" data-bs-backdrop="static" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-xl rounded-4 overflow-hidden">
            <div class="modal-header bg-gradient-primary text-white border-0">
                <h4 class="modal-title fw-bold mb-0">
                    <i class="fas fa-edit me-3 fs-4"></i>
                    Edit Informasi Profil
                </h4>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-5">
                <form id="profileForm" class="needs-validation" novalidate>
                    @csrf
                    @method('PATCH')

                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold mb-2">
                                <i class="fas fa-user text-primary me-2"></i>
                                Nama Lengkap
                            </label>
                            <input type="text" class="form-control form-control-lg shadow-sm rounded-3 @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $profileData['name']) }}" required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold mb-2">
                                <i class="fas fa-envelope text-info me-2"></i>
                                Email Address
                            </label>
                            <input type="email" class="form-control form-control-lg shadow-sm rounded-3 @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', $profileData['email']) }}" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold mb-2">
                                <i class="fas fa-phone text-success me-2"></i>
                                Nomor Telepon
                            </label>
                            <input type="tel" class="form-control form-control-lg shadow-sm rounded-3 @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone', $profileData['phone']) }}">
                            @error('phone')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light border-0 p-4">
                <button type="button" class="btn btn-outline-secondary px-4 rounded-pill" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i> Batal
                </button>
                <button type="button" id="saveProfileBtn" class="btn btn-primary px-5 py-2 rounded-pill shadow-lg fw-bold position-relative overflow-hidden">
                    <span class="spinner-border spinner-border-sm me-2 d-none" id="profileSpinner" role="status"></span>
                    <i class="fas fa-save me-2"></i> Simpan Perubahan
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    'use strict'

    // Wait for DOM
    document.addEventListener('DOMContentLoaded', function () {
        const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        
        // Profile Edit AJAX
        document.getElementById('saveProfileBtn').onclick = async function() {
            const btn = this
            const spinner = document.getElementById('profileSpinner')
            const form = document.getElementById('profileForm')
            
            btn.disabled = true
            spinner.classList.remove('d-none')
            const originalHTML = btn.innerHTML
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Sedang menyimpan...'
            
            try {
                const formData = new FormData(form)
                const res = await fetch('{{ route('profile.update') }}', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-CSRF-TOKEN': token }
                })
                
                if (res.ok) {
                    createToast('success', '✅ Profil berhasil diperbarui!', 4000)
                    bootstrap.Modal.getInstance(document.getElementById('editProfileModal')).hide()
                    setTimeout(() => location.reload(), 1000)
                }
            } catch (e) {
                createToast('danger', '❌ Gagal menyimpan profil', 4000)
            } finally {
                btn.disabled = false
                spinner.classList.add('d-none')
                btn.innerHTML = originalHTML
            }
        }
        
        // Password AJAX
        document.getElementById('passwordForm').onsubmit = async (e) => {
            e.preventDefault()
            
            const form = e.target
            const btn = document.getElementById('passwordSubmit')
            const spinner = document.getElementById('passwordSpinner')
            const btnText = document.querySelector('#passwordSubmit .btn-text')
            
            btn.disabled = true
            spinner.classList.remove('d-none')
            btnText.style.opacity = '0'
            
            try {
                const formData = new FormData(form)
                const res = await fetch('{{ route("password.update") }}', {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-CSRF-TOKEN': token }
                })
                
                if (res.ok) {
                    createToast('success', '🔒 Password berhasil diperbarui!', 4000)
                    form.reset()
                }
            } catch (e) {
                createToast('danger', '❌ Gagal memperbarui password', 4000)
            } finally {
                btn.disabled = false
                spinner.classList.add('d-none')
                btnText.style.opacity = '1'
            }
        }
        
        // Toast System
        window.createToast = (type, message, duration = 3000) => {
            const toast = document.createElement('div')
            toast.className = `alert alert-${type} border-0 shadow-lg position-fixed m-4 rounded-4 p-3 fs-6 fw-semibold`
            toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 350px; max-width: 450px; cursor: pointer;'
            toast.innerHTML = `
                <div class="d-flex align-items-center">
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-3 fs-3 opacity-75"></i>
                    <div>${message}</div>
                    <button class="ms-auto btn-close btn-close-white opacity-75" type="button"></button>
                </div>
            `
            
            document.body.appendChild(toast)
            new bootstrap.Toast(toast, { autohide: true, delay: duration }).show()
            
            toast.addEventListener('click', () => toast.remove())
            toast.querySelector('.btn-close').onclick = () => toast.remove()
        }
        
        // Hover Effects
        document.querySelectorAll('.card, .info-card, .info-card-team').forEach(card => {
            card.style.transition = 'all 0.3s cubic-bezier(0.4, 0, 0.2, 1)'
            card.onmouseenter = () => card.style.transform = 'translateY(-4px)'
            card.onmouseleave = () => card.style.transform = 'translateY(0)'
        })
    })
})()
</script>
@endpush

@push('styles')
<style>
:root {
    --primary-pmi: #dc3545;
    --secondary-blue: #0d6efd;
    --bg-soft: #f8f9fc;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, var(--primary-pmi) 0%, #c82333 100%) !important;
}

.bg-gradient-warning {
    background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%) !important;
}

.bg-gradient-ketua {
    background: linear-gradient(135deg, #0dcaf0 0%, #0d6efd 100%) !important;
    color: white !important;
}

.bg-gradient-light {
    background: linear-gradient(135deg, #f8f9fc 0%, #e9ecef 100%);
}

.hover-lift, .hover-shadow-lg, .hover-scale {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1) !important;
}

.hover-lift:hover {
    transform: translateY(-4px) !important;
    box-shadow: 0 12px 30px rgba(0,0,0,0.12) !important;
}

.hover-shadow-lg:hover {
    box-shadow: 0 20px 40px rgba(0,0,0,0.15) !important;
}

.hover-scale:hover {
    transform: scale(1.02) !important;
}

.info-icon {
    width: 48px;
    height: 48px;
    background: linear-gradient(135deg, var(--secondary-blue) 0%, #0d6efd 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    margin: 0 auto;
    box-shadow: 0 4px 12px rgba(13,110,253,0.3);
}

.info-card-team .info-icon {
    width: 44px;
    height: 44px;
    font-size: 1.1rem;
}

.info-card, .info-card-team {
    transition: all 0.3s ease !important;
    cursor: default;
    border: 1px solid rgba(0,0,0,0.05) !important;
}

.info-card:hover, .info-card-team:hover {
    border-color: var(--secondary-blue) !important;
    box-shadow: 0 8px 25px rgba(13,110,253,0.15) !important;
}

.input-group .form-control:focus {
    border-color: var(--primary-pmi);
    box-shadow: 0 0 0 0.2rem rgba(220,53,69,0.25);
    transform: translateY(-1px);
}

.btn:focus {
    box-shadow: 0 0 0 0.25rem rgba(220,53,69,0.25);
}

@media (max-width: 991.98px) {
    .card-body {
        padding: 1.5rem !important;
    }
    
    .h3 {
        font-size: 1.75rem !important;
    }
}

.text-break {
    word-break: break-word !important;
    overflow-wrap: break-word !important;
    hyphens: auto;
}

.card {
    overflow: hidden;
    width: 100%;
}
</style>
@endpush

