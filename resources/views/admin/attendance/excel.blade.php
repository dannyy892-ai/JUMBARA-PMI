<table>
    <thead style="background-color: #f2f2f2;">
        <tr>
            <th style="border: 1px solid #000; padding: 5px;">No</th>
            <th style="border: 1px solid #000; padding: 5px;">No Kelompok</th>
            <th style="border: 1px solid #000; padding: 5px;">Sekolah/Instansi</th>
            <th style="border: 1px solid #000; padding: 5px;">Tingkatan</th>
            <th style="border: 1px solid #000; padding: 5px;">Nama Peserta</th>
            <th style="border: 1px solid #000; padding: 5px;">Bidang Lomba</th>
            <th style="border: 1px solid #000; padding: 5px;">Posisi</th>
            <th style="border: 1px solid #000; padding: 5px;">Status Kehadiran</th>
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
                <td style="border: 1px solid #000; padding: 5px;">{{ $no++ }}</td>
                <td style="border: 1px solid #000; padding: 5px;">{{ $team->group_number }}</td>
                <td style="border: 1px solid #000; padding: 5px;">{{ $team->school_name }}</td>
                <td style="border: 1px solid #000; padding: 5px;">{{ $team->level }}</td>
                <td style="border: 1px solid #000; padding: 5px;">{{ $member->name }}</td>
                <td style="border: 1px solid #000; padding: 5px;">{{ $member->competition }}</td>
                <td style="border: 1px solid #000; padding: 5px;">{{ $member->position }}</td>
                <td style="border: 1px solid #000; padding: 5px;">{{ $status }}</td>
            </tr>
            @endforeach
        @endforeach
    </tbody>
</table>
