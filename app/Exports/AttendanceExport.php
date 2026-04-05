<?php

namespace App\Exports;

use App\Models\Team;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AttendanceExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        // Fetch all teams with their members
        return Team::with('members')->orderBy('group_number')->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'No Kelompok',
            'Sekolah/Instansi',
            'Tingkatan',
            'Nama Anggota',
            'Bidang Lomba',
            'Posisi',
            'Status Kehadiran'
        ];
    }

    public function map($team): array
    {
        $rows = [];
        $no = 1;
        
        foreach ($team->members as $member) {
            $rows[] = [
                $no++,
                $team->group_number,
                $team->school_name,
                $team->level,
                $member->name,
                $member->competition,
                $member->position,
                $member->attendance ? 'Hadir' : 'Tidak Hadir',
            ];
        }

        return $rows;
    }
}
