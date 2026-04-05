<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class AdminAttendanceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (auth()->user()->role !== 'admin') {
                abort(403);
            }
            return $next($request);
        });
    }

    public function index()
    {
        $teams = Team::where('status', 'approved')->with(['members', 'members.attendances'])->orderBy('group_number')->get();
        return view('admin.attendance.index', compact('teams'));
    }

    public function exportPdf()
    {
        $teams = Team::where('status', 'approved')->with(['members', 'members.attendances'])->orderBy('group_number')->get();
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.attendance.pdf', compact('teams'));
        return $pdf->download('absensi-jumbara.pdf');
    }

    public function exportExcel()
    {
        $teams = Team::where('status', 'approved')->with(['members', 'members.attendances'])->orderBy('group_number')->get();
        
        $filename = "absensi-jumbara-" . date('Y-m-d') . ".xls";
        
        $html = view('admin.attendance.excel', compact('teams'))->render();

        return Response::make($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    public function updateTeamAttendance(Request $request, Team $team)
    {
        $team->update(['attendance' => $request->attendance]);
        return response()->json(['success' => true, 'attendance' => $team->attendance]);
        
    }

    public function updateMemberAttendance(Request $request, $memberId)
    {
        $today = now()->toDateString();
        
        $attendance = \App\Models\Attendance::updateOrCreate(
            [
                'team_member_id' => $memberId,
                'date' => $today
            ],
            [
                'status' => $request->status,
                'check_in_time' => now()->toTimeString()
            ]
        );

        $member = \App\Models\TeamMember::findOrFail($memberId);
        $member->update(['attendance' => $request->status === 'hadir' ? 1 : 0]);
        
        return response()->json(['success' => true, 'status' => $attendance->status]);
    }
}

