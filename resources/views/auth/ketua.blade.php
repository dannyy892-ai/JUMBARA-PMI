@extends('layouts.app')

@section('title', 'Dashboard Ketua')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-danger">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard Ketua Tim
                </h2>
                <p class="text-muted mb-0">Selamat datang, {{ $user->name }}!</p>
            </div>
        </div>
    </div>
</div>

@if(!$team)
    <!-- Belum Ada Tim Terdaftar -->
    <div class="row">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-body p-5 text-center">
                    <div class="mb-4">
                        <i class="fas fa-users text-muted" style="font-size: 4rem;"></i>
                    </div>
                    
                    <h4 class="fw-bold mb-3">Belum Ada Tim Terdaftar</h4>
                    <p class="text-muted mb-4">
                        Anda belum mendaftarkan tim untuk mengikuti JUMBARA. 
                        Silakan klik tombol di bawah untuk memulai pendaftaran tim Anda.
                    </p>
                    
                    <div class="alert alert-info text-start">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Yang perlu disiapkan:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Data lengkap sekolah dan pendamping</li>
                            <li>Data 10 anggota tim</li>
                            <li>Surat tugas dari sekolah</li>
                            <li>KTA/ID Card SIAMO semua anggota</li>
                            <li>Foto semua peserta</li>
                            <li>Bukti pembayaran</li>
                        </ul>
                    </div>
                    
                    <a href="#" class="btn btn-pmi btn-lg">
                        <i class="fas fa-plus me-2"></i>Daftarkan Tim Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
@else
    <!-- Tim Sudah Terdaftar -->
    <div class="row">
        <!-- Status Card -->
        <div class="col-md-4 mb-4">
            <div class="card card-custom h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            @if($team->status == 'pending')
                                <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-clock text-warning" style="font-size: 1.5rem;"></i>
                                </div>
                            @elseif($team->status == 'approved')
                                <div class="bg-success bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-check-circle text-success" style="font-size: 1.5rem;"></i>
                                </div>
                            @else
                                <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                                    <i class="fas fa-times-circle text-danger" style="font-size: 1.5rem;"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="fw-bold mb-1">Status Pendaftaran</h6>
                            @if($team->status == 'pending')
                                <span class="badge bg-warning">Menunggu Verifikasi</span>
                            @elseif($team->status == 'approved')
                                <span class="badge bg-success">Disetujui</span>
                            @else
                                <span class="badge bg-danger">Ditolak</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Info Tim -->
        <div class="col-md-4 mb-4">
            <div class="card card-custom h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-school text-primary" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="fw-bold mb-1">Sekolah</h6>
                            <p class="mb-0 text-muted">{{ $team->school_name }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Kategori -->
        <div class="col-md-4 mb-4">
            <div class="card card-custom h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <div class="bg-info bg-opacity-10 rounded-circle p-3">
                                <i class="fas fa-layer-group text-info" style="font-size: 1.5rem;"></i>
                            </div>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h6 class="fw-bold mb-1">Kategori</h6>
                            <p class="mb-0 text-muted">{{ $team->level }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Tim -->
    <div class="row">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header bg-white py-3">
                    <h5 class="fw-bold mb-0">
                        <i class="fas fa-info-circle me-2"></i>Detail Tim
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" style="width: 150px;">Nama Sekolah:</td>
                                    <td>{{ $team->school_name }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Email Tim:</td>
                                    <td>{{ $team->email }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Nama Pendamping:</td>
                                    <td>{{ $team->mentor_name }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">No. WA Pendamping:</td>
                                    <td>{{ $team->mentor_phone }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td class="fw-bold" style="width: 150px;">Tingkatan:</td>
                                    <td><span class="badge bg-primary">{{ $team->level }}</span></td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Jumlah Anggota:</td>
                                    <td>{{ $team->member_count }} orang</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Tanggal Daftar:</td>
                                    <td>{{ $team->created_at->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bold">Status:</td>
                                    <td>
                                        @if($team->status == 'pending')
                                            <span class="badge bg-warning">Menunggu Verifikasi</span>
                                        @elseif($team->status == 'approved')
                                            <span class="badge bg-success">Disetujui</span>
                                        @else
                                            <span class="badge bg-danger">Ditolak</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>

                    @if($team->status == 'rejected' && $team->rejection_reason)
                        <div class="alert alert-danger">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Alasan Penolakan:</strong><br>
                            {{ $team->rejection_reason }}
                        </div>
                    @endif

                    @if($team->status == 'approved')
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Selamat!</strong> Tim Anda telah disetujui. QR Code untuk absensi akan dikirimkan melalui email.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endif
@endsection