@extends('layouts.app')

@section('title', 'Manajemen Absensi')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold text-danger">
                    <i class="fas fa-calendar-check me-2"></i>Manajemen Absensi
                </h2>
                <p class="text-muted mb-0">Kelola kehadiran peserta JUMBARA</p>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.attendance.pdf') }}" class="btn btn-danger">
                    <i class="fas fa-file-pdf me-2"></i>Ekspor PDF
                </a>
                <a href="{{ route('admin.attendance.excel') }}" class="btn btn-success">
                    <i class="fas fa-file-excel me-2"></i>Ekspor Excel
                </a>
            </div>
        </div>

        <div class="card shadow-sm border-0">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">No Kelompok</th>
                                <th>Instansi/Sekolah</th>
                                <th>Tingkatan</th>
                                <th>Anggota & Status</th>
                                <th class="pe-4 text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($teams as $team)
                            @php
    $today = \Carbon\Carbon::today()->toDateString();

    $count = $team->members->count();

    $present = $team->members->filter(function($member) use ($today) {
        return $member->attendances
            ->where('date', $today)
            ->where('status', 'hadir')
            ->count() > 0;
    })->count();

    $percent = $count > 0 ? ($present / $count) * 100 : 0;
@endphp
                            <tr>
                                <td class="ps-4 fw-bold">{{ $team->group_number }}</td>
                                <td>{{ $team->school_name }}</td>
                                <td><span class="badge bg-info text-dark">{{ $team->level }}</span></td>
                                <td>
                                    <div class="progress mb-1" style="height: 6px; width: 100px;">
                                        <div class="progress-bar bg-success" style="width: {{ $percent }}%"></div>
                                    </div>
                                    <small class="text-muted">{{ $present }}/{{ $count }} Hadir</small>
                                </td>
                                <td class="pe-4 text-end">
                                    <button class="btn btn-sm btn-pmi px-3 rounded-pill"
                                        data-bs-toggle="modal"
                                        data-bs-target="#detailModal{{ $team->id }}">
                                        <i class="fas fa-eye me-1"></i>Detail
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ============================================================ --}}
{{-- Modal definitions are OUTSIDE the table to avoid HTML errors --}}
{{-- ============================================================ --}}
@foreach($teams as $team)
<div class="modal fade" id="detailModal{{ $team->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-0 bg-danger text-white py-4" style="border-radius: 20px 20px 0 0;">
                <div class="d-flex align-items-center">
                    <i class="fas fa-users-cog fa-2x me-3"></i>
                    <div>
                        <h5 class="modal-title fw-bold mb-0">Detail Tim: {{ $team->school_name }}</h5>
                        <small class="opacity-75">Kelompok {{ $team->group_number }} | {{ $team->level }}</small>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr class="text-uppercase small fw-bold text-secondary">
                                <th class="ps-4 py-3" width="5%">No</th>
                                <th width="30%">Nama Peserta</th>
                                <th width="25%">Bidang</th>
                                <th width="20%">Posisi</th>
                                <th class="pe-4 text-center" width="20%">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($team->members as $idx => $member)
                            @php
                                $todayDate = \Carbon\Carbon::today()->toDateString();
                                $attendanceRecord = $member->attendances->where('date', $todayDate)->first();
                                $status = $attendanceRecord ? strtolower($attendanceRecord->status) : 'belum_absen';
                            @endphp
                            <tr>
                                <td class="ps-4">{{ $idx + 1 }}</td>
                                <td class="fw-bold">{{ $member->name }}</td>
                                <td>{{ $member->competition ?? '-' }}</td>
                                <td>{{ $member->position ?? '-' }}</td>
                                <td class="pe-4 text-center">
                                    <select class="form-select form-select-sm d-inline-block w-auto rounded-pill border-0 shadow-sm
                                        {{ $status == 'hadir' ? 'bg-success text-white' : ($status == 'izin' ? 'bg-warning text-dark' : ($status == 'alpha' ? 'bg-danger text-white' : 'bg-secondary text-white')) }}" 
                                        onchange="updateAttendanceStatus(this, {{ $member->id }})" style="min-width: 100px;">
                                        <option value="belum_absen" class="bg-white text-dark" {{ $status == 'belum_absen' ? 'selected' : '' }}>Belum Absen</option>
                                        <option value="hadir" class="bg-white text-dark" {{ $status == 'hadir' ? 'selected' : '' }}>Hadir</option>
                                        <option value="izin" class="bg-white text-dark" {{ $status == 'izin' ? 'selected' : '' }}>Izin</option>
                                        <option value="alpha" class="bg-white text-dark" {{ $status == 'alpha' ? 'selected' : '' }}>Alpha</option>
                                    </select>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-0 p-3">
                <small class="text-muted me-auto"><i class="fas fa-info-circle me-1"></i>Klik status untuk mengubah kehadiran secara langsung.</small>
                <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endforeach

<script>
function updateAttendanceStatus(select, memberId) {
    const origStatus = select.getAttribute('data-original') || select.value;
    select.setAttribute('data-original', origStatus);
    select.disabled = true;

    fetch('{{ route('admin.attendance.member.update', ['member' => ':id']) }}'.replace(':id', memberId), {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ status: select.value })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            select.className = 'form-select form-select-sm d-inline-block w-auto rounded-pill border-0 shadow-sm';
            if (data.status === 'hadir') select.classList.add('bg-success', 'text-white');
            else if (data.status === 'izin') select.classList.add('bg-warning', 'text-dark');
            else if (data.status === 'alpha') select.classList.add('bg-danger', 'text-white');
            else select.classList.add('bg-secondary', 'text-white');
            
            select.setAttribute('data-original', data.status);
        } else {
            select.value = origStatus;
            alert('Gagal mengubah status.');
        }
    })
    .catch(() => { 
        select.value = origStatus; 
        alert('Koneksi gagal.'); 
    })
    .finally(() => { 
        select.disabled = false; 
    });
}
</script>
@endsection
