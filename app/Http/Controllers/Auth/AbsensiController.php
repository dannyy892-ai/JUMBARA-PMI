<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Team;

class AbsensiController extends Controller
{
    public function index()
    {
        $teams = Team::all();
        return view('admin.absensi', compact('teams'));
    }

    public function showQr($id)
    {
        $team = Team::findOrFail($id);

        // Link QR akan mengarah ke route scan.absensi
        $qrLink = route('scan.absensi', $team->id);

        return view('admin.qr', compact('team', 'qrLink'));
    }

    public function scanAbsensi($id)
    {
        $team = Team::findOrFail($id);

        // Update kehadiran otomatis
        $team->attendance = 'hadir';
        $team->save();

        return view('admin.scan-success', compact('team'));
    }

    public function scan($token)
{
    $team = Team::where('qr_token', $token)->first();

    if (!$team) {
        return response()->json(['message' => 'QR tidak valid'], 404);
    }

    if ($team->status_absen === 'hadir') {
        return view('absensi.already', compact('team'));
    }

    $team->update(['status_absen' => 'hadir']);

    return view('absensi.success', compact('team'));
}

public function scanPage()
{
    return view('admin.absensi-scan');
}

public function markAttendance(Request $request)
{
    $token = $request->input('token');

    $team = \App\Models\Team::where('qr_token', $token)->first();

    if (!$team) {
        return response()->json(['success' => false, 'message' => 'QR tidak valid']);
    }

    if ($team->status_absen === 'hadir') {
        return response()->json(['success' => false, 'message' => 'Tim sudah absen sebelumnya']);
    }

    $team->status_absen = 'hadir';
    $team->save();

    return response()->json(['success' => true, 'message' => 'Absensi berhasil', 'team' => $team]);
}


}
