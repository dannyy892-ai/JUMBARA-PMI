<!DOCTYPE html>
<html>
<head>
    <title>Laporan Absensi JUMBARA</title>
    <style>
        body { font-family: sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { text-align: center; margin-bottom: 30px; }
        .footer { position: fixed; bottom: 0; width: 100%; text-align: right; font-size: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN ABSENSI PESERTA JUMBARA</h2>
        <div class="title">DAFTAR HADIR PESERTA JUMBARA</div>
        <div>PMI KOTA SEMARANG</div>
        <div style="font-size: 10px;">Tanggal Cetak: {{ date('d/m/Y H:i') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kelompok</th>
                <th>Sekolah/Instansi</th>
                <th>Nama Peserta</th>
                <th>Bidang</th>
                <th>Kehadiran</th>
            </tr>
        </thead>
        <tbody>
            @php 
                $no = 1;
                $todayDate = \Carbon\Carbon::today()->toDateString();
            @endphp
            @foreach($teams as $team)
                @foreach($team->members as $member)
                @php
                    $attendanceRecord = $member->attendances->where('date', $todayDate)->first();
                    $status = $attendanceRecord ? ucfirst($attendanceRecord->status) : 'Belum Absen';
                @endphp
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $team->group_number }}</td>
                    <td>{{ $team->school_name }}</td>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->competition }}</td>
                    <td>{{ $status }}</td>
                </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ date('d/m/Y H:i:s') }}
    </div>
</body>
</html>
