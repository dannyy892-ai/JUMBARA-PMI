<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManagerStatic as Image; // <--- ini yang penting
use Illuminate\Support\Facades\Response;


class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!Auth::user()->isAdmin()) {
                abort(403, 'Akses ditolak. Hanya admin yang dapat mengakses halaman ini.');
            }
            return $next($request);
        });
    }



    public function panel()
    {
        return view('admin.panel');
    }

    public function dashboard()
    {
        $teams = Team::with(['user', 'members', 'documents'])->latest()->get();
        $latest_teams = Team::with(['user', 'members'])->latest()->take(10)->get();
        
        $stats = [
            'total_teams' => $teams->count(),
            'pending' => $teams->where('status', 'pending')->count(),
            'approved' => $teams->where('status', 'approved')->count(),
            'rejected' => $teams->where('status', 'rejected')->count(),
        ];
        
        return view('admin.dashboard', compact('teams', 'stats', 'latest_teams'));
    }

    public function show(Team $team)
    {
        $team->load(['user', 'members', 'documents']);
        return view('admin.team-detail', compact('team'));
    }

    public function approve(Team $team)
    {
        $team->update([
            'status' => 'approved',
            'rejection_reason' => null
        ]);

        return back()->with('success', 'Tim berhasil disetujui!');
    }

    

    public function reject(Request $request, Team $team)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500'
        ]);

        $team->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason
        ]);

        return back()->with('success', 'Tim berhasil ditolak!');
    }
}

