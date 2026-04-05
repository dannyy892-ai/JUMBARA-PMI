<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function edit()
{
    $team = auth()->user()->team; // atau cara lain mendapatkan data tim
    return view('dashboard.edit', compact('team'));
}
public function update(Request $request)
{
    $team = auth()->user()->team;

    $team->update([
        'school_name' => $request->school_name,
        // tambahkan field lainnya
    ]);

    return redirect()->route('dashboard')->with('success', 'Data berhasil diperbarui.');
}


public function index()
{
    $user = Auth::user();
    
    // Redirect admins to admin dashboard (based on role attribute only)
    if (isset($user->role) && $user->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    
    $team = $user->team;
    $members = $team ? $team->members : collect();

    $today = now()->toDateString();

    // ambil absensi hari ini
    $attendances = Attendance::whereIn('team_member_id', $members->pluck('id'))
        ->where('date', $today)
        ->get()
        ->keyBy('team_member_id');

    return view('dashboard.ketua', compact(
        'user',
        'team',
        'members',
        'attendances'
    ));
}
}