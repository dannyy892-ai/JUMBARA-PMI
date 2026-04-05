@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="max-w-4xl mx-auto">
        <!-- Header dengan Status -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold text-gray-800">Detail Tim: {{ $team->school_name }}</h1>
                <div class="flex items-center space-x-2">
                   @if($team->group_number)
                    <p class="text-lg font-semibold">Nomor Kelompok: {{ $team->group_number }}</p>
                    @endif
                    @if($team->qr_code_path)
                    <img src="{{ asset('storage/'.$team->qr_code_path) }}" alt="QR {{ $team->school_name }}" class="w-48 h-48 mt-2">
                    @endif
                
                @if($team->status === 'pending')
                        <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-medium">
                            🕒 Menunggu Verifikasi
                        </span>
                    @elseif($team->status === 'approved')
                        <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">
                            ✅ Disetujui
                        </span>
                    @elseif($team->status === 'rejected')
                        <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-medium">
                            ❌ Ditolak
                        </span>
                    @endif
                </div>
            </div>
        </div>



        <!-- Informasi Tim -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">📋 Informasi Tim</h2>
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Sekolah</label>
                    <p class="text-gray-900 font-semibold">{{ $team->school_name }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Email</label>
                    <p class="text-gray-900">{{ $team->email }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Pendamping</label>
                    <p class="text-gray-900">{{ $team->advisor_name }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">No WA Pendamping</label>
                    <p class="text-gray-900">{{ $team->advisor_phone }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Tingkatan</label>
                    <p class="text-gray-900 font-semibold">{{ ucwords($team->level) }}</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Jumlah Anggota</label>
                    <p class="text-gray-900">{{ $team->teamMembers->count() }} orang</p>
                </div>
            </div>
        </div>

        <!-- Daftar Anggota -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">👥 Daftar Anggota Tim</h2>
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">No</th>
                            <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Nama</th>
    <th class="px-4 py-2 text-left text-sm font-medium text-gray-700">Lomba</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($team->teamMembers as $index => $member)
                        <tr class="border-t border-gray-200">
                            <td class="px-4 py-2 text-gray-600">{{ $index + 1 }}</td>
                            <td class="px-4 py-2 text-gray-900 font-medium">{{ $member->name }}</td>
                            <td class="px-4 py-2">
                                <span class="px-2 py-1 bg-primary text-white rounded text-xs font-medium">{{ $member->competition ?? 'Tidak dipilih' }}</span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Dokumen -->
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">📁 Dokumen Pendaftaran</h2>
            <div class="grid md:grid-cols-2 gap-4">
                @foreach($team->documents as $document)
                <div class="border rounded-lg p-4 hover:bg-gray-50">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="font-medium text-gray-900">{{ ucwords(str_replace('_', ' ', $document->type)) }}</h3>
                            <p class="text-sm text-gray-500">{{ $document->original_name }}</p>
                        </div>
                        <a href="{{ Storage::url($document->file_path) }}" 
                           target="_blank"
                           class="text-blue-600 hover:text-blue-800">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- QR Code (jika sudah approved) -->
        @if($team->status === 'approved')
        <div class="bg-white rounded-lg shadow-md p-6 mb-6 text-center">
            <h2 class="text-xl font-semibold text-gray-800 mb-4">📋 Absensi Manual</h2>
            <p class="text-sm text-gray-600">
                Ketua tim dapat melakukan absensi manual melalui dashboard.
            </p>
            <a href="{{ route('dashboard') }}" class="btn btn-primary mt-3">
                Ke Dashboard Absensi
            </a>
        </div>
        @endif


        <!-- Catatan Admin (jika ada) -->
        @if($team->admin_notes)
        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6 mb-6">
            <h3 class="text-lg font-medium text-blue-800 mb-2">📝 Catatan dari Admin</h3>
            <p class="text-blue-700">{{ $team->admin_notes }}</p>
        </div>
        @endif

        <!-- Tombol Aksi -->
        <div class="flex justify-between items-center">
            <a href="{{ route('dashboard') }}" 
               class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600 transition">
                ← Kembali ke Dashboard
            </a>
            
            @if($team->status === 'pending' || $team->status === 'rejected')
            <a href="{{ route('team.edit', $team->id) }}" 
               class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 transition">
                ✏️ Edit Tim
            </a>
            @endif
        </div>
    </div>
</div>

@endsection