@extends('layouts.app')

@section('title', 'Dashboard Ketua')

@section('content')
<style>
/* ---------- UI Upgrades ---------- */

/* Cards - Fixed for hero background readability */
.card.card-custom {
    position: relative;
    z-index: 2;
    background: rgba(255, 255, 255, 0.95) !important;
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-radius: 1rem;
    border: 1px solid rgba(255, 255, 255, 0.3);
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    overflow: hidden;
    margin-top: 1.5rem;
}
.card.card-custom:hover {
    transform: translateY(-8px) scale(1.02);
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.18);
    background: rgba(255, 255, 255, 0.98) !important;
}

/* Override gradient backgrounds to be transparent - let card handle contrast */
.bg-gradient-primary, .bg-gradient-success, .bg-gradient-warning, .bg-gradient-danger {
    background: transparent !important;
}

/* Card text contrast */
.card-custom h6 {
    color: #212529 !important;
    font-weight: 700 !important;
}
.card-custom p, .card-custom .text-muted {
    color: #495057 !important;
}
.card-custom .badge {
    opacity: 1 !important;
    font-weight: 600;
}

/* Icon background */
.card-icon {
    background: rgba(255, 255, 255, 0.85) !important;
    backdrop-filter: blur(8px);
}

/* Accent header */
.dashboard-header {
    padding-bottom: 1rem;
    border-bottom: 1px solid rgba(0,0,0,0.06);
    margin-bottom: 1.25rem;
}
.dashboard-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: #c82333; /* soft red */
    display: flex;
    align-items: center;
    gap: .6rem;
}
.dashboard-subtitle {
    margin-top: .15rem;
    color: #6c757d;
    font-size: .95rem;
}





/* Absensi Button modern */
.btn-absen {
    background: linear-gradient(90deg,#2dd36f,#10b981);
    color: #fff;
    border: 0;
    padding: .65rem 1.1rem;
    font-weight: 600;
    box-shadow: 0 6px 16px rgba(16,185,129,0.12);
    transition: transform 0.18s ease, box-shadow 0.18s ease;
}
.btn-absen:hover {
    transform: translateY(-4px);
    box-shadow: 0 14px 30px rgba(16,185,129,0.14);
}
.btn-absen:active {
    transform: translateY(-1px);
}

/* Modal upgrades */
.modal-content {
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: 0 18px 50px rgba(22,28,45,0.12);
}
.modal-header.sticky, .modal-footer.sticky {
    position: sticky;
    z-index: 10;
    background: #fff;
}
.modal-header.sticky { top: 0; border-bottom: 1px solid rgba(0,0,0,0.06); }
.modal-footer.sticky { bottom: 0; border-top: 1px solid rgba(0,0,0,0.06); }

/* Table modern */
.table-hover tbody tr {
    transition: background-color 0.18s ease, transform 0.15s ease;
}
.table-hover tbody tr:hover {
    background-color: rgba(13,110,253,0.03);
    transform: translateY(-2px);
}
.table-striped tbody tr:nth-of-type(odd) {
    background-color: rgba(0,0,0,0.01);
}

/* Badges for competition */
.badge-competition {
    background: linear-gradient(90deg,#0ea5e9,#3b82f6);
    color: #fff;
    font-weight: 600;
}

/* Status toggle buttons */
.status-btn {
    min-width: 78px;
    transition: box-shadow 0.18s ease, transform 0.12s ease;
    border-radius: .65rem;
    font-weight: 600;
}
.status-btn.active {
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    transform: translateY(-2px);
    color: #fff;
}
.status-hadir { background: #16a34a; border-color: #16a34a; color:#fff; }
.status-izin  { background: #f59e0b; border-color: #f59e0b; color:#000; }
.status-alpha { background: #ef4444; border-color: #ef4444; color:#fff; }

/* Row highlight by status */
.row-hadir { background: rgba(16,185,129,0.06) !important; }
.row-izin  { background: rgba(245,158,11,0.05) !important; }
.row-alpha { background: rgba(239,68,68,0.04) !important; }

/* Small utilities */
.member-name { font-weight: 600; }
.modal-body { padding: 1.5rem; }
.modal-footer .btn { min-width: 120px; }

/* Responsive tweaks */
@media (max-width: 767.98px) {
    .dashboard-title { font-size: 1.35rem; }
    .card-icon { width:52px; height:52px; font-size:1.1rem; }
    .btn-absen { width:100%; }
    .status-btn { min-width: 64px; padding: .35rem .5rem; font-size:.85rem; }
}
</style>

<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4 dashboard-header">
            <div>
                <h2 class="dashboard-title">
                    <i class="fas fa-tachometer-alt me-2" style="font-size:1.15em; color: #c82333;"></i>
                    Dashboard Ketua Tim
                </h2>
                <p class="dashboard-subtitle mb-0">Selamat datang, {{ $user->name }}!</p>
            </div>
        </div>
    </div>
</div>

@if(!$team)
    <!-- Belum Ada Tim Terdaftar -->
    <div class="row g-3">
        <div class="col-12">
            <div class="card card-custom p-4 bg-gradient-primary">
                <div class="card-body p-4 text-center">
                    <div class="mb-4">
                        <div class="card-icon bg-white text-primary shadow-sm">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>

                    <h4 class="fw-bold mb-2">Belum Ada Tim Terdaftar</h4>
                    <p class="text-muted mb-3">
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

                    <a href="{{ route('team.create') }}" class="btn btn-pmi btn-lg rounded-pill">
                        <i class="fas fa-plus me-2"></i>Daftarkan Tim Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
@else
    <!-- Tim Sudah Terdaftar -->
    <div class="row g-3 mt-4">
        <!-- Status Card -->
        <div class="col-md-4 col-12">
            <div class="card card-custom p-3 bg-gradient-warning h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        @if($team->status == 'pending')
                            <div class="card-icon bg-gradient-warning text-warning">
                                <i class="fas fa-clock"></i>
                            </div>
                        @elseif($team->status == 'approved')
                            <div class="card-icon bg-gradient-success text-success">
                                <i class="fas fa-check-circle"></i>
                            </div>
                        @else
                            <div class="card-icon bg-gradient-danger text-danger">
                                <i class="fas fa-times-circle"></i>
                            </div>
                        @endif
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="fw-bold mb-1">Status Pendaftaran</h6>
                        @if($team->status == 'pending')
                            <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                        @elseif($team->status == 'approved')
                            <span class="badge bg-success">Disetujui</span>
                        @else
                            <span class="badge bg-danger">Ditolak</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Info Tim -->
        <div class="col-md-4 col-12">
            <div class="card card-custom p-3 bg-gradient-primary h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="card-icon bg-white text-primary shadow-sm">
                            <i class="fas fa-school"></i>
                        </div>
                    </div>
                    <div class="flex-grow-1 ms-3">
                        <h6 class="fw-bold mb-1">Sekolah</h6>
                        <p class="mb-0 text-muted">{{ $team->school_name }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kategori -->
        <div class="col-md-4 col-12">
            <div class="card card-custom p-3 bg-gradient-primary h-100">
                <div class="d-flex align-items-center">
                    <div class="flex-shrink-0">
                        <div class="card-icon bg-white text-info shadow-sm">
                            <i class="fas fa-layer-group"></i>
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

    <!-- Detail Tim -->
    <div class="row g-3 mt-2">
        <div class="col-12">
            <div class="card card-custom">
                <div class="card-header bg-white py-3">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h5 class="fw-bold mb-0">
                                <i class="fas fa-info-circle me-2"></i>Detail Tim
                            </h5>
                        </div>
                        <div class="text-end text-muted small">
                            ID: <strong>{{ $team->id ?? '-' }}</strong>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row gy-3">
                        <div class="col-md-6">
                            <table class="table table-borderless mb-0">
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
                            <table class="table table-borderless mb-0">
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
                        <div class="alert alert-danger mt-3">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>Alasan Penolakan:</strong><br>
                            {{ $team->rejection_reason }}
                            <div class="mt-3">
                                <a href="{{ route('team.create') }}" class="btn btn-danger">
                                    <i class="fas fa-edit me-2"></i>Edit Pendaftaran
                                </a>
                            </div>
                        </div>
                    @endif

                    @if($team->status == 'approved')
                        <div class="alert alert-success mt-3">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Selamat!</strong> Tim Anda telah disetujui. Jangan lupa untuk mempersiapkan diri sebelum acara.
                        </div>

                        <!-- Tombol Absensi Hari Ini -->
                        <div class="text-center mt-4">
                            <button type="button" class="btn btn-absen rounded-pill" data-bs-toggle="modal" data-bs-target="#modalAbsensi" id="openAbsensiBtn">
                                <i class="fas fa-clipboard-check me-2"></i>Absensi Hari Ini
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Absensi Bootstrap 5 -->
    @if(isset($team) && $team->status == 'approved')
    <div class="modal fade" id="modalAbsensi" tabindex="-1" aria-labelledby="modalAbsensiLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <form action="{{ route('absensi.store') }}" method="POST" id="formAbsensi">
                @csrf
                <div class="modal-content">
                    <div class="modal-header sticky">
                        <div>
                            <h5 class="modal-title d-flex align-items-center" id="modalAbsensiLabel">
                                <i class="fas fa-calendar-check me-2"></i>Absensi Tim - {{ now()->format('d/m/Y') }}
                            </h5>
                            <div class="small text-muted">Pastikan status benar sebelum menyimpan</div>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <!-- Counter -->
                            <div class="small text-end me-2">
                                <div id="counterHadirs" class="fw-bold">Hadir: 0 / {{ count($members) }}</div>
                            </div>

                            <!-- Batch action buttons (frontend only) -->
                            <div class="btn-group me-2" role="group" aria-label="batch-actions">
                                <button type="button" class="btn btn-sm btn-outline-success" id="allHadirsBtn">Semua Hadir</button>
                                <button type="button" class="btn btn-sm btn-outline-danger" id="allAlphaBtn">Semua Alpha</button>
                            </div>

                            <button type="button" class="btn btn-light btn-sm" data-bs-dismiss="modal" aria-label="Close">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>

                    <div class="modal-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-striped align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="min-width: 240px;">Nama Anggota</th>
                                        <th style="min-width: 160px;">Lomba</th>
                                        <th style="min-width: 260px;">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="membersTableBody">
                                    @foreach($members as $member)
                                    <tr id="row_{{ $member->id }}" class="row-hadir">
                                        <td>
                                            <div class="member-name">{{ $member->name }}</div>
                                            <div class="small text-muted">{{ $member->role ?? '' }}</div>
                                        </td>
                                        <td>
                                            <span class="badge badge-competition">{{ $member->competition ?? 'N/A' }}</span>
                                        </td>
                                        <td>
                                            <input type="hidden" name="members[{{ $member->id }}]" id="status_{{ $member->id }}" value="hadir">
                                            <div class="btn-group" role="group" aria-label="status-group-{{ $member->id }}">
                                                <button type="button" class="btn status-btn status-hadir active" onclick="setStatus({{ $member->id }}, 'hadir', this)">
                                                    Hadir
                                                </button>
                                                <button type="button" class="btn status-btn status-izin" onclick="setStatus({{ $member->id }}, 'izin', this)">
                                                    Izin
                                                </button>
                                                <button type="button" class="btn status-btn status-alpha" onclick="setStatus({{ $member->id }}, 'tidak_hadir', this)">
                                                    Alpha
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="modal-footer sticky">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success">
                            <i class="fas fa-save me-2"></i>Simpan Absensi
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endif

    <script>
    // UI logic only - does not change backend routes/logic
    document.addEventListener('DOMContentLoaded', function () {
        // Initialize counts
        updateCounter();

        // Bind batch buttons
        const allHadirsBtn = document.getElementById('allHadirsBtn');
        const allAlphaBtn = document.getElementById('allAlphaBtn');

        if (allHadirsBtn) {
            allHadirsBtn.addEventListener('click', function () {
                document.querySelectorAll('input[id^="status_"]').forEach(input => {
                    const id = input.id.replace('status_', '');
                    const btn = document.querySelector('#row_' + id + ' .status-hadir');
                    if (btn) btn.click();
                });
            });
        }
        if (allAlphaBtn) {
            allAlphaBtn.addEventListener('click', function () {
                document.querySelectorAll('input[id^="status_"]').forEach(input => {
                    const id = input.id.replace('status_', '');
                    const btn = document.querySelector('#row_' + id + ' .status-alpha');
                    if (btn) btn.click();
                });
            });
        }

        // When modal opens, recalc
        const openBtn = document.getElementById('openAbsensiBtn');
        if (openBtn) {
            openBtn.addEventListener('click', function () {
                // small delay to ensure DOM updated
                setTimeout(updateCounter, 80);
            });
        }
    });

    function setStatus(memberId, status, clickedBtn) {
        // Update hidden input
        const hidden = document.getElementById('status_' + memberId);
        if (!hidden) return;
        // Map 'tidak_hadir' to value kept as original
        hidden.value = status;

        // Update button states - reset all in group
        const group = clickedBtn.closest('.btn-group');
        const buttons = group.querySelectorAll('button');

        buttons.forEach(btn => {
            btn.classList.remove('active');
            // remove outlines and rely on custom classes
            btn.classList.remove('btn-outline-secondary');
        });

        // Activate clicked button
        clickedBtn.classList.add('active');

        // Update row highlight
        const row = document.getElementById('row_' + memberId);
        if (row) {
            row.classList.remove('row-hadir','row-izin','row-alpha');
            if (status === 'hadir') {
                row.classList.add('row-hadir');
                // ensure Hadir button has proper classes
                // (we keep static classes on buttons, .active controls visual emphasis)
            } else if (status === 'izin') {
                row.classList.add('row-izin');
            } else if (status === 'tidak_hadir') {
                row.classList.add('row-alpha');
            }
        }

        // Update counter
        updateCounter();
    }

    function updateCounter() {
        const total = document.querySelectorAll('input[id^="status_"]').length;
        let hadir = 0;
        document.querySelectorAll('input[id^="status_"]').forEach(input => {
            if (input.value === 'hadir') hadir++;
        });
        const counter = document.getElementById('counterHadirs');
        if (counter) counter.textContent = 'Hadir: ' + hadir + ' / ' + total;
    }
    </script>
@endif
@endsection
