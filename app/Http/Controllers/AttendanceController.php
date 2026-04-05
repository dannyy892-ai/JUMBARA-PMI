<?php

// app/Http/Controllers/AttendanceController.php
namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;


class AttendanceController extends Controller
{
    public function index()
{
    $user = auth()->user();

    // ambil team ketua
    $team = $user->team;

    // ambil anggota tim
    $members = $team->members;

    return view('absensi.index', compact('members'));
}

   public function store(Request $request)
{
    $today = now()->toDateString();

    foreach ($request->members as $memberId => $status) {

        Attendance::updateOrCreate(
            [
                'team_member_id' => $memberId,
                'date' => $today
            ],
            [
                'status' => $status,
                'check_in_time' => now()->toTimeString()
            ]
        );
    }

    return back()->with('success', 'Absensi berhasil disimpan!');
}

    
}



