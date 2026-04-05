@extends('layouts.app')

@section('title', 'Admin Dashboard')

@push('styles')
<style>
    .stats-card {
        border-radius: 15px;
        border: none;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        transition: transform 0.3s ease;
    }
    
    .stats-card:hover {
        transform: translateY(-5px);
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(220, 53, 69, 0.05);
    }
    
    .status-badge {
        font-size: 0.75rem;
        padding: 0.375rem 0.75rem;
        border-radius: 25px;
    }
</style>
@endpush

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-danger">
                    <i class="fas fa-users-cog me-2"></i>Admin Dashboard
                </h2>
                <p class="text-muted mb-0">Kelola pendaftaran tim JUMBARA</p>
            </div>
            <div>
                <button class="btn btn-outline-primary" onclick="location.reload()">
                    <i class="fas fa-sync-alt me-2"></i>Refresh
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stats-card bg-white text-primary border-start border-primary border-5 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="fw-bold mb-1">{{ $stats['total_teams'] }}</h3>
                        <p class="mb-0">Total Tim</p>
                    </div>
                    <div class="bg-primary bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-users" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stats-card bg-white text-warning border-start border-warning border-5 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="fw-bold mb-1">{{ $stats['pending'] }}</h3>
                        <p class="mb-0">Menunggu Verifikasi</p>
                    </div>
                    <div class="bg-warning bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-clock" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stats-card bg-white text-success border-start border-success border-5 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="fw-bold mb-1">{{ $stats['approved'] }}</h3>
                        <p class="mb-0">Disetujui</p>
                    </div>
                    <div class="bg-success bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-check-circle" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-3 mb-3">
        <div class="card stats-card bg-white text-danger border-start border-danger border-5 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h3 class="fw-bold mb-1">{{ $stats['rejected'] }}</h3>
                        <p class="mb-0">Ditolak</p>
                    </div>
                    <div class="bg-danger bg-opacity-10 rounded-circle p-3">
                        <i class="fas fa-times-circle" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Recap 10 Teams -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card shadow-sm border-0 bg-light">
            <div class="card-header bg-danger text-white py-3">
                <h5 class="mb-0 font-weight-bold">
                    <i class="fas fa-history me-2"></i>Rekap 10 Tim Terakhir
                </h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="bg-white">
                            <tr>
                                <th class="ps-3">No</th>
                                <th>Instansi/Sekolah</th>
                                <th>Tingkatan</th>
                                <th>Anggota</th>
                                <th>Status</th>
                                <th class="pe-3">Waktu Daftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($latest_teams as $index => $lt)
                            <tr>
                                <td class="ps-3">{{ $index + 1 }}</td>
                                <td class="fw-bold">{{ $lt->school_name }}</td>
                                <td>{{ $lt->level }}</td>
                                <td>{{ $lt->members->count() }} orang</td>
                                <td>
                                    <span class="badge {{ $lt->status == 'approved' ? 'bg-success' : ($lt->status == 'rejected' ? 'bg-danger' : 'bg-warning') }} text-white">
                                        {{ ucfirst($lt->status) }}
                                    </span>
                                </td>
                                <td class="pe-3">{{ $lt->created_at->diffForHumans() }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-3 text-muted">Belum ada tim terdaftar</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="card card-custom">
            <div class="card-header bg-white py-3 border-bottom">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="fw-bold mb-0">
                        <i class="fas fa-list me-2"></i>Daftar Tim Terdaftar
                    </h5>
                    <div class="d-flex gap-2">
                        <select class="form-select form-select-sm" id="statusFilter" style="width: auto;">
                            <option value="">Semua Status</option>
                            <option value="pending">Menunggu Verifikasi</option>
                            <option value="approved">Disetujui</option>
                            <option value="rejected">Ditolak</option>
                        </select>
                        <select class="form-select form-select-sm" id="levelFilter" style="width: auto;">
                            <option value="">Semua Tingkatan</option>
                            <option value="PMR Mula">PMR Mula</option>
                            <option value="PMR Madya">PMR Madya</option>
                            <option value="PMR Wira">PMR Wira</option>
                            <option value="KSR">KSR</option>
                        </select>
                    </div>
                </div>
            </div>
            
            <div class="card-body p-0">
                @if($teams->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="teamsTable">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Sekolah</th>
                                <th>Ketua Tim</th>
                                <th>Tingkatan</th>
                                <th>Anggota</th>
                                <th>Tanggal Daftar</th>
                                <th>Status</th>
                                <th class="pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($teams as $index => $team)
                            <tr data-status="{{ $team->status }}" data-level="{{ $team->level }}">
                                <td class="ps-4 fw-bold">{{ $index + 1 }}</td>
                                <td>
                                    <div>
                                        <div class="fw-bold text-primary">{{ $team->school_name }}</div>
                                        <small class="text-muted">{{ $team->email }}</small>
                                    </div>
                                </td>
                                <td>
                                    <div>
                                        <div class="fw-bold">{{ $team->user->name }}</div>
                                        <small class="text-muted">{{ $team->user->email }}</small>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info text-dark">{{ $team->level }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-secondary">{{ $team->member_count }} orang</span>
                                </td>
                                <td>
                                    <div>
                                        <div>{{ $team->created_at->format('d/m/Y') }}</div>
                                        <small class="text-muted">{{ $team->created_at->format('H:i') }}</small>
                                    </div>
                                </td>
                                <td>
                                    @if($team->status == 'pending')
                                        <span class="badge bg-warning status-badge">
                                            <i class="fas fa-clock me-1"></i>Menunggu
                                        </span>
                                    @elseif($team->status == 'approved')
                                        <span class="badge bg-success status-badge">
                                            <i class="fas fa-check me-1"></i>Disetujui
                                        </span>
                                    @else
                                        <span class="badge bg-danger status-badge">
                                            <i class="fas fa-times me-1"></i>Ditolak
                                        </span>
                                    @endif
                                </td>
                                <td class="pe-4">
                                    <div class="dropdown">
                                        <button class="btn btn-sm btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                            <i class="fas fa-cog me-1"></i>Aksi
                                        </button>
                                        <ul class="dropdown-menu">
                                            <li>
                                                <a class="dropdown-item" href="{{ route('admin.team.show', $team) }}">
                                                    <i class="fas fa-eye me-2"></i>Lihat Detail
                                                </a>
                                            </li>
                                            @if($team->status == 'pending')
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <form method="POST" action="{{ route('admin.team.approve', $team) }}" class="d-inline">
                                                    @csrf
                                                    <button type="submit" class="dropdown-item text-success" 
                                                            onclick="return confirm('Yakin ingin menyetujui tim ini?')">
                                                        <i class="fas fa-check me-2"></i>Setujui
                                                    </button>
                                                </form>
                                            </li>
                                            <li>
                                                <button class="dropdown-item text-danger" data-bs-toggle="modal" 
                                                        data-bs-target="#rejectModal" data-team-id="{{ $team->id }}"
                                                        data-team-name="{{ $team->school_name }}">
                                                    <i class="fas fa-times me-2"></i>Tolak
                                                </button>
                                            </li>
                                            @endif
                                        </ul>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <div class="text-center py-5">
                    <i class="fas fa-inbox text-muted mb-3" style="font-size: 3rem;"></i>
                    <h5 class="text-muted">Belum ada tim yang terdaftar</h5>
                    <p class="text-muted">Tim yang mendaftar akan muncul di sini</p>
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
                <h5 class="modal-title">
                    <i class="fas fa-times-circle me-2"></i>Tolak Pendaftaran Tim
                </h5>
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
                        <label for="rejection_reason" class="form-label fw-bold">
                            Alasan Penolakan *
                        </label>
                        <textarea class="form-control" id="rejection_reason" name="rejection_reason" 
                                  rows="4" required placeholder="Jelaskan alasan penolakan..."></textarea>
                        <div class="form-text">
                            Alasan ini akan dikirim ke ketua tim via email
                        </div>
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
    // Filter functionality
    const statusFilter = document.getElementById('statusFilter');
    const levelFilter = document.getElementById('levelFilter');
    const tableRows = document.querySelectorAll('#teamsTable tbody tr');
    
    function filterTable() {
        const statusValue = statusFilter.value;
        const levelValue = levelFilter.value;
        
        tableRows.forEach(row => {
            const rowStatus = row.getAttribute('data-status');
            const rowLevel = row.getAttribute('data-level');
            
            const statusMatch = !statusValue || rowStatus === statusValue;
            const levelMatch = !levelValue || rowLevel === levelValue;
            
            if (statusMatch && levelMatch) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }
    
    statusFilter.addEventListener('change', filterTable);
    levelFilter.addEventListener('change', filterTable);
    
    // Reject modal functionality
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
    
    // Clear form when modal is closed
    rejectModal.addEventListener('hidden.bs.modal', function() {
        document.getElementById('rejection_reason').value = '';
    });
    
    // Auto refresh every 30 seconds
    setInterval(function() {
        // Only refresh if no modal is open
        if (!document.querySelector('.modal.show')) {
            location.reload();
        }
    }, 30000);
});
</script>
@endpush
@endsection