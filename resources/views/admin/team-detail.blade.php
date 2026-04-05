@extends('layouts.app')

@section('title', 'Detail Tim - ' . $team->school_name)

@push('styles')
<style>
    .detail-card {
        border-radius: 15px;
        border: none;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }
    
    .detail-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        border-radius: 15px 15px 0 0;
    }
    
    .member-card {
        border-radius: 10px;
        border: 1px solid #e0e0e0;
        transition: transform 0.2s ease;
    }
    
    .member-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    
    .document-item {
        border-radius: 8px;
        padding: 15px;
        margin-bottom: 10px;
        background: #f8f9fa;
        border-left: 4px solid #007bff;
    }
    
    .status-badge-large {
        font-size: 1.1rem;
        padding: 0.5rem 1.5rem;
        border-radius: 25px;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-primary">
                    <i class="fas fa-users me-2"></i>Detail Tim
                </h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="breadcrumb-item active">{{ $team->school_name }}</li>
                    </ol>
                </nav>
            </div>
            <div>
                <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Team Information Card -->
<div class="row mb-4">
    <div class="col-lg-8">
        <div class="card detail-card">
            <div class="card-header detail-header">
                <h5 class="mb-0"><i class="fas fa-school me-2"></i>Informasi Sekolah</h5>
            </div>
            
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6 class="fw-bold text-muted mb-2">Nama Sekolah</h6>
                        <p class="h5 text-primary">{{ $team->school_name }}</p>
                        
                        <h6 class="fw-bold text-muted mb-2 mt-3">Email Sekolah</h6>
                        <p>{{ $team->email }}</p>
                    </div>
                    <div class="col-md-6">
                        <h6 class="fw-bold text-muted mb-2">Tingkatan</h6>
                        <span class="badge bg-info text-dark fs-6">{{ $team->level }}</span>
                        
                        <h6 class="fw-bold text-muted mb-2 mt-3">Tanggal Pendaftaran</h6>
                        <p>{{ $team->created_at->format('d F Y H:i') }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Status Pendaftaran -->
    <div class="col-lg-4">
        <div class="card detail-card">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Status Pendaftaran</h5>
            </div>
            <div class="card-body text-center">
                @if($team->status == 'pending')
                    <span class="badge bg-warning status-badge-large mb-3">
                        <i class="fas fa-clock me-2"></i>Menunggu Verifikasi
                    </span>
                @elseif($team->status == 'approved')
                    <span class="badge bg-success status-badge-large mb-3">
                        <i class="fas fa-check me-2"></i>Disetujui
                    </span>
                @else
                    <span class="badge bg-danger status-badge-large mb-3">
                        <i class="fas fa-times me-2"></i>Ditolak
                    </span>
                @endif
                
                @if($team->rejection_reason)
                    <div class="alert alert-danger mt-3 text-start">
                        <h6 class="fw-bold">Alasan Penolakan:</h6>
                        <p class="mb-0">{{ $team->rejection_reason }}</p>
                    </div>
                @endif
                <div class="mb-3">
    <strong>Nomor Kelompok:</strong> Kelompok {{ $team->group_number }}
</div>

                
                <div class="mt-3">
                    @if($team->status == 'pending')
                        <form method="POST" action="{{ route('admin.team.approve', $team) }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-success me-2" 
                                    onclick="return confirm('Yakin ingin menyetujui tim ini?')">
                                <i class="fas fa-check me-2"></i>Setujui
                            </button>
                        </form>
                        
                        <button type="button" class="btn btn-danger" 
                                data-bs-toggle="modal" data-bs-target="#rejectModal" 
                                data-team-id="{{ $team->id }}" 
                                data-team-name="{{ $team->school_name }}">
                            <i class="fas fa-times me-2"></i>Tolak
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Team Leader Information -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card detail-card">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0"><i class="fas fa-user-tie me-2"></i>Informasi Ketua Tim</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <h6 class="fw-bold text-muted mb-2">Nama Lengkap</h6>
                        <p class="h6">{{ $team->user->name }}</p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="fw-bold text-muted mb-2">Email</h6>
                        <p>{{ $team->user->email }}</p>
                    </div>
                    <div class="col-md-4">
                        <h6 class="fw-bold text-muted mb-2">No. HP</h6>
                        <p>{{ $team->user->phone ?? 'Tidak tersedia' }}</p>
                    </div>
                </div>

                

<!-- Team Members -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card detail-card">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0"><i class="fas fa-users me-2"></i>Anggota Tim ({{ $team->members->count() }} orang)</h5>
            </div>
            <div class="card-body">
                @if($team->members->count() > 0)
                    <div class="row">
                        @foreach($team->members as $index => $member)
                            <div class="col-md-6 col-lg-4 mb-3">
                                <div class="card member-card">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                                 style="width: 40px; height: 40px;">
                                                {{ $index + 1 }}
                                            </div>
                                            <div>
                                                <h6 class="mb-1 fw-bold">{{ $member->name }}</h6>
                                                <small class="text-muted">{{ $member->competition ?? 'Tidak dipilih' }}</small>
                                            </div>
                                        </div>
                                        <div class="mt-2">
                                            <small class="text-muted">
                                                <i class="fas fa-calendar me-1"></i>{{ $member->birth_date }}
                                            </small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-3">
                        <i class="fas fa-user-slash text-muted mb-2" style="font-size: 2rem;"></i>
                        <p class="text-muted">Belum ada anggota yang ditambahkan</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Documents -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card detail-card">
            <div class="card-header bg-white border-bottom">
                <h5 class="mb-0"><i class="fas fa-file-alt me-2"></i>Dokumen Pendukung</h5>
            </div>
            <div class="card-body">
                @if($team->documents->count() > 0)
                    @foreach($team->documents as $document)
                        <div class="document-item">
                            <div class="d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="mb-1 fw-bold">{{ $document->document_type }}</h6>
                                    <small class="text-muted">
                                        Diupload: {{ $document->created_at->format('d/m/Y H:i') }}
                                    </small>
                                </div>
                                <div>
                                    <a href="{{ Storage::url($document->file_path) }}" 
                                       class="btn btn-sm btn-outline-primary" target="_blank">
                                        <i class="fas fa-eye me-1"></i>Lihat
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="text-center py-3">
                        <i class="fas fa-file-upload text-muted mb-2" style="font-size: 2rem;"></i>
                        <p class="text-muted">Belum ada dokumen yang diupload</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-times-circle me-2"></i>Tolak Pendaftaran Tim</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="rejectForm">
                @csrf
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Anda akan menolak pendaftaran tim <strong id="teamNameReject"></strong>
                    </div>
                    
                    <div class="mb-3">
                        <label for="rejection_reason" class="form-label fw-bold">Alasan Penolakan *</label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" 
                                  rows="4" required placeholder="Jelaskan alasan penolakan..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-ban me-2"></i>Tolak Tim
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const rejectModal = document.getElementById('rejectModal');
    const rejectForm = document.getElementById('rejectForm');
    const teamNameReject = document.getElementById('teamNameReject');
    
    rejectModal.addEventListener('show.bs.modal', function(event) {
        const button = event.relatedTarget;
        const teamId = button.getAttribute('data-team-id');
        const teamName = button.getAttribute('data-team-name');
        
        teamNameReject.textContent = teamName;
        rejectForm.action = `/admin/team/${teamId}/reject`;
    });
});
</script>
@endpush

@endsection
