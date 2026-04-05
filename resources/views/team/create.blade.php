@extends('layouts.app')

@section('title', isset($team) ? 'Edit Tim' : 'Daftar Tim')

@push('styles')
<style>
    .step-indicator {
        display: flex;
        justify-content: space-between;
        margin-bottom: 2rem;
    }
    .step {
        flex: 1;
        text-align: center;
        position: relative;
    }
    .step:not(:last-child):after {
        content: '';
        position: absolute;
        top: 15px;
        right: -50%;
        width: 100%;
        height: 2px;
        background: #dee2e6;
        z-index: -1;
    }
    .step.active:not(:last-child):after {
        background: #dc3545;
    }
    .step-circle {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        background: #dee2e6;
        color: #6c757d;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        margin-bottom: 0.5rem;
    }
    .step.active .step-circle {
        background: #dc3545;
        color: white;
    }
    .member-row {
        background: #f8f9fa;
        border-radius: 10px;
        padding: 1rem;
        margin-bottom: 1rem;
        border: 1px solid #dee2e6;
    }
    .drag-drop-area {
        border: 2px dashed #dee2e6;
        border-radius: 10px;
        padding: 2rem;
        text-align: center;
        transition: all 0.3s ease;
        cursor: pointer;
    }
    .drag-drop-area:hover {
        border-color: #dc3545;
        background: #f8f9fa;
    }
    .drag-drop-area.dragover {
        border-color: #dc3545;
        background: #fff5f5;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <!-- Header -->
        <div class="card card-custom mb-4">
            <div class="card-body p-4 text-center">
                <h2 class="fw-bold text-danger mb-2">
                    <i class="fas fa-users-cog me-2"></i>
                    {{ isset($team) ? 'Edit Tim JUMBARA' : 'Pendaftaran Tim JUMBARA' }}
                </h2>
                <p class="text-muted">Lengkapi semua data dan dokumen yang diperlukan</p>

                <!-- Step Indicator -->
                <div class="step-indicator">
                    <div class="step active">
                        <div class="step-circle">1</div>
                        <small class="fw-bold">Data Tim</small>
                    </div>
                    <div class="step active">
                        <div class="step-circle">2</div>
                        <small class="fw-bold">Data Anggota</small>
                    </div>
                    <div class="step active">
                        <div class="step-circle">3</div>
                        <small class="fw-bold">Upload Dokumen</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form -->
        @if ($errors->any())
<div class="alert alert-danger">
    <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
        <form method="POST" action="{{ isset($team) ? route('team.update', $team) : route('team.store') }}" enctype="multipart/form-data" id="teamForm" novalidate>
            @csrf
            @if(isset($team))
                @method('PUT')
            @endif

            <!-- Data Tim -->
            <div class="card card-custom mb-4">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Data Tim & Pendamping</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold"><i class="fas fa-school me-1"></i>Nama Sekolah *</label>
                            <input type="text" name="school_name" class="form-control @error('school_name') is-invalid @enderror" 
                                   value="{{ old('school_name', $team->school_name ?? '') }}" required placeholder="Masukkan nama sekolah lengkap">
                            @error('school_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold"><i class="fas fa-envelope me-1"></i>Email Tim *</label>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                                   value="{{ old('email', $team->email ?? '') }}" required placeholder="Email resmi sekolah/tim">
                            @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold"><i class="fas fa-user-tie me-1"></i>Nama Pendamping *</label>
                            <input type="text" name="mentor_name" class="form-control @error('mentor_name') is-invalid @enderror" 
                                   value="{{ old('mentor_name', $team->mentor_name ?? '') }}" required placeholder="Nama guru/pembimbing">
                            @error('mentor_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold"><i class="fas fa-phone me-1"></i>No. WhatsApp Pendamping *</label>
                            <input type="tel" name="mentor_phone" class="form-control @error('mentor_phone') is-invalid @enderror" 
                                   value="{{ old('mentor_phone', $team->mentor_phone ?? '') }}" required placeholder="08xxxxxxxxxx">
                            @error('mentor_phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold"><i class="fas fa-layer-group me-1"></i>Tingkatan *</label>
                            <select name="level" class="form-select @error('level') is-invalid @enderror" required>
                                <option value="">Pilih Tingkatan</option>
                                <option value="PMR Mula" {{ old('level', $team->level ?? '') == 'PMR Mula' ? 'selected' : '' }}>PMR Mula</option>
                                <option value="PMR Madya" {{ old('level', $team->level ?? '') == 'PMR Madya' ? 'selected' : '' }}>PMR Madya</option>
                                <option value="PMR Wira" {{ old('level', $team->level ?? '') == 'PMR Wira' ? 'selected' : '' }}>PMR Wira</option>
                                <option value="KSR" {{ old('level', $team->level ?? '') == 'KSR' ? 'selected' : '' }}>KSR</option>
                            </select>
                            @error('level')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>
                </div>
            </div>

            <!-- Data Anggota -->
            <div class="card card-custom mb-4">
                <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-users me-2"></i>Data Anggota Tim (10 Orang)</h5>
                </div>
                <div class="card-body p-4">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Catatan:</strong> Wajib mengisi data 10 anggota tim sesuai persyaratan JUMBARA.
                    </div>

                    <div id="membersContainer">
                        @php
                            $members = old('members', isset($team) ? $team->members : []);
                        @endphp
                        @for($i = 0; $i < 10; $i++)
                        <div class="member-row" data-member="{{ $i + 1 }}">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="fw-bold mb-0 text-primary">
                                    <i class="fas fa-user me-1"></i>Anggota {{ $i + 1 }}
                                </h6>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label">Nama Lengkap *</label>
                                    <input type="text" name="members[{{ $i }}][name]" class="form-control" required placeholder="Nama lengkap anggota" value="{{ $members[$i]['name'] ?? '' }}">
                                                                </div>
                                                                <div class="col-md-3">
                                    <label class="form-label">Pilih Lomba</label>
                                    <select name="members[{{ $i }}][competition]" class="form-control" required>
                                        <option value="">Pilih Lomba</option>
                                        <option value="Peer Leadership" {{ ($members[$i]['competition'] ?? '') == 'Peer Leadership' ? 'selected' : '' }}>Peer Leadership</option>
                                        <option value="Pertolongan Pertama" {{ ($members[$i]['competition'] ?? '') == 'Pertolongan Pertama' ? 'selected' : '' }}>Pertolongan Pertama</option>
                                        <option value="Perawatan Keluarga" {{ ($members[$i]['competition'] ?? '') == 'Perawatan Keluarga' ? 'selected' : '' }}>Perawatan Keluarga</option>
                                        <option value="Story Telling" {{ ($members[$i]['competition'] ?? '') == 'Story Telling' ? 'selected' : '' }}>Story Telling</option>
                                        <option value="Desain Komik" {{ ($members[$i]['competition'] ?? '') == 'Desain Komik' ? 'selected' : '' }}>Desain Komik</option>
                                        <option value="Lomba Cerdas Cermat" {{ ($members[$i]['competition'] ?? '') == 'Lomba Cerdas Cermat' ? 'selected' : '' }}>Lomba Cerdas Cermat</option>
                                    </select>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">NIS/NIM</label>
                                    <input type="text" name="members[{{ $i }}][student_id]" class="form-control" placeholder="NIS/NIM" value="{{ $members[$i]['student_id'] ?? '' }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Tanggal Lahir</label>
                                    <input type="date" name="members[{{ $i }}][birth_date]" class="form-control" value="{{ $members[$i]['birth_date'] ?? '' }}">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">L/P *</label>
                                    <select name="members[{{ $i }}][gender]" class="form-select" required>
                                        <option value="">-</option>
                                        <option value="L" {{ ($members[$i]['gender'] ?? '') == 'L' ? 'selected' : '' }}>L</option>
                                        <option value="P" {{ ($members[$i]['gender'] ?? '') == 'P' ? 'selected' : '' }}>P</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        @endfor
                    </div>
                </div>
            </div>

            <!-- Upload Dokumen -->
            <div class="card card-custom mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="fas fa-cloud-upload-alt me-2"></i>Upload Dokumen</h5>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="form-label fw-bold"><i class="fas fa-file-alt me-1"></i>Surat Tugas *</label>
                            <div class="drag-drop-area" data-input="surat_tugas">
                                <i class="fas fa-upload text-muted mb-2" style="font-size: 2rem;"></i>
                                <p class="mb-2">Klik atau drag & drop file</p>
                                <small class="text-muted">Format: PDF, JPG, PNG (Max: 5MB)</small>
                                <input type="file" name="surat_tugas" class="d-none" accept=".pdf,.jpg,.jpeg,.png" {{ isset($team) ? '' : 'required' }}>
                            </div>
                            <div class="file-preview mt-2" id="preview-surat_tugas">
                                @if(isset($team) && $team->getDocument('surat_tugas'))
                                    <div class="alert alert-info">Dokumen saat ini: {{ $team->getDocument('surat_tugas')->original_name }}</div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold"><i class="fas fa-id-card me-1"></i>KTA/ID Card SIAMO *</label>
                            <div class="drag-drop-area" data-input="kta_idcard">
                                <i class="fas fa-file-archive text-muted mb-2" style="font-size: 2rem;"></i>
                                <p class="mb-2">Upload dalam format ZIP/RAR</p>
                                <small class="text-muted">Semua anggota (Max: 10MB)</small>
                                <input type="file" name="kta_idcard" class="d-none" accept=".zip,.rar,.7z" {{ isset($team) ? '' : 'required' }}>
                            </div>
                            <div class="file-preview mt-2" id="preview-kta_idcard">
                                @if(isset($team) && $team->getDocument('kta_idcard'))
                                    <div class="alert alert-info">Dokumen saat ini: {{ $team->getDocument('kta_idcard')->original_name }}</div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold"><i class="fas fa-images me-1"></i>Foto Peserta *</label>
                            <div class="drag-drop-area" data-input="foto_peserta">
                                <i class="fas fa-file-archive text-muted mb-2" style="font-size: 2rem;"></i>
                                <p class="mb-2">Format: NamaSekolah_NamaPeserta</p>
                                <small class="text-muted">ZIP/RAR semua foto (Max: 20MB)</small>
                                <input type="file" name="foto_peserta" class="d-none" accept=".zip,.rar,.7z" {{ isset($team) ? '' : 'required' }}>
                            </div>
                            <div class="file-preview mt-2" id="preview-foto_peserta">
                                @if(isset($team) && $team->getDocument('foto_peserta'))
                                    <div class="alert alert-info">Dokumen saat ini: {{ $team->getDocument('foto_peserta')->original_name }}</div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold"><i class="fas fa-file-excel me-1"></i>Data Anggota *</label>
                            <div class="drag-drop-area" data-input="data_anggota">
                                <i class="fas fa-file text-muted mb-2" style="font-size: 2rem;"></i>
                                <p class="mb-2">File Excel/Word/PDF</p>
                                <small class="text-muted">Data lengkap anggota (Max: 5MB)</small>
                                <input type="file" name="data_anggota" class="d-none" accept=".pdf,.doc,.docx,.xls,.xlsx" {{ isset($team) ? '' : 'required' }}>
                            </div>
                            <div class="file-preview mt-2" id="preview-data_anggota">
                                @if(isset($team) && $team->getDocument('data_anggota'))
                                    <div class="alert alert-info">Dokumen saat ini: {{ $team->getDocument('data_anggota')->original_name }}</div>
                                @endif
                            </div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold"><i class="fas fa-receipt me-1"></i>Bukti Pembayaran *</label>
                            <div class="drag-drop-area" data-input="bukti_pembayaran">
                                <i class="fas fa-money-check-alt text-muted mb-2" style="font-size: 2rem;"></i>
                                <p class="mb-2">Upload bukti transfer/pembayaran</p>
                                <small class="text-muted">Format: PDF, JPG, PNG (Max: 5MB)</small>
                                <input type="file" name="bukti_pembayaran" class="d-none" accept=".pdf,.jpg,.jpeg,.png" {{ isset($team) ? '' : 'required' }}>
                            </div>
                            <div class="file-preview mt-2" id="preview-bukti_pembayaran">
                                @if(isset($team) && $team->getDocument('bukti_pembayaran'))
                                    <div class="alert alert-info">Dokumen saat ini: {{ $team->getDocument('bukti_pembayaran')->original_name }}</div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="card card-custom">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <small class="text-muted"><i class="fas fa-info-circle me-1"></i>Pastikan semua data sudah benar sebelum submit</small>
                    <button type="submit" class="btn btn-danger btn-lg px-4" id="submitBtn">
                        <i class="fas fa-paper-plane me-2"></i>{{ isset($team) ? 'Update Tim' : 'Daftar Tim' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    function setupFileUpload(inputName, previewId) {
        const fileInput = document.querySelector(`input[name="${inputName}"]`);
        const dropzone = document.querySelector(`[data-input="${inputName}"]`);
        const preview = document.getElementById(previewId);

        if (!fileInput || !dropzone || !preview) return;

        dropzone.addEventListener('click', () => fileInput.click());
        ['dragenter','dragover','dragleave','drop'].forEach(evt =>
            dropzone.addEventListener(evt, e => {e.preventDefault();e.stopPropagation();})
        );
        ['dragenter','dragover'].forEach(evt =>
            dropzone.addEventListener(evt, () => dropzone.classList.add('dragover'))
        );
        ['dragleave','drop'].forEach(evt =>
            dropzone.addEventListener(evt, () => dropzone.classList.remove('dragover'))
        );
        dropzone.addEventListener('drop', e => {
            fileInput.files = e.dataTransfer.files;
            showPreview(fileInput.files);
        });
        fileInput.addEventListener('change', () => showPreview(fileInput.files));

        function showPreview(files) {
            if (files.length > 0) {
                const f = files[0];
                const size = (f.size/1024/1024).toFixed(2);
                preview.innerHTML = `<div class="alert alert-success mb-2">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>${f.name}</strong> (${size} MB) berhasil dipilih
                </div>`;
            }
        }
    }

    setupFileUpload('surat_tugas', 'preview-surat_tugas');
    setupFileUpload('kta_idcard', 'preview-kta_idcard');
    setupFileUpload('foto_peserta', 'preview-foto_peserta');
    setupFileUpload('data_anggota', 'preview-data_anggota');
    setupFileUpload('bukti_pembayaran', 'preview-bukti_pembayaran');

    const form = document.getElementById('teamForm');
    const submitBtn = document.getElementById('submitBtn');
    form.addEventListener('submit', e => {
        let valid = true;
        form.querySelectorAll('[required]').forEach(field => {
            if (!field.value.trim()) {
                field.classList.add('is-invalid');
                valid = false;
            } else {
                field.classList.remove('is-invalid');
            }
        });
        if (!valid) {
            e.preventDefault();
            return;
        }
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
        submitBtn.disabled = true;
    });
});
</script>
@endpush
