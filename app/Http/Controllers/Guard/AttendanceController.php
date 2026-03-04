<?php

namespace App\Http\Controllers\Guard;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Roster;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index()
    {
        $guard = Auth::user()->guardProfile;

        $attendances = Attendance::with(['site', 'shift'])
            ->where('guard_id', $guard->id)
            ->orderByDesc('date')
            ->paginate(20);

        return view('guard.attendance.index', compact('attendances'));
    }

    public function checkIn(Request $request)
    {
        $guard = Auth::user()->guardProfile;

        $request->validate([
            'roster_id' => 'required|exists:rosters,id',
            'latitude'  => 'nullable|numeric',
            'longitude' => 'nullable|numeric',
        ]);

        $roster = Roster::with('shift')->findOrFail($request->roster_id);

        // Prevent duplicate check-in
        $existing = Attendance::where('roster_id', $roster->id)->first();
        if ($existing && $existing->check_in_at) {
            return redirect()->back()->withErrors('Already checked in for this shift.');
        }

        // Determine punch status
        $shiftStart = now()->startOfDay()->setTimeFromTimeString($roster->shift->start_time);
        $graceEnd   = (clone $shiftStart)->addMinutes($roster->shift->grace_minutes ?? 0);
        $now        = now();

        $punchStatus = 'on_time';
        if ($now->gt($graceEnd)) {
            $punchStatus = 'late';
        }

        $attendance = Attendance::updateOrCreate(
            ['roster_id' => $roster->id],
            [
                'organization_id' => $guard->organization_id,
                'guard_id'        => $guard->id,
                'site_id'         => $roster->site_id,
                'shift_id'        => $roster->shift_id,
                'date'            => $roster->date,
                'check_in_at'     => $now,
                'ip_address'      => $request->ip(),
                'latitude'        => $request->latitude,
                'longitude'       => $request->longitude,
                'device_info'     => $request->userAgent(),
                'punch_status'    => $punchStatus,
            ]
        );

        return redirect()->route('guard.dashboard', app('currentOrganization')->slug)
            ->with('success', 'Checked in successfully at ' . $now->format('H:i'));
    }

    public function checkOut(Request $request)
    {
        $guard = Auth::user()->guardProfile;

        $request->validate([
            'attendance_id' => 'required|exists:attendances,id',
        ]);

        $attendance = Attendance::where('id', $request->attendance_id)
            ->where('guard_id', $guard->id)
            ->firstOrFail();

        if ($attendance->check_out_at) {
            return redirect()->back()->withErrors('Already checked out for this shift.');
        }

        $attendance->update(['check_out_at' => now()]);

        return redirect()->route('guard.dashboard', app('currentOrganization')->slug)
            ->with('success', 'Checked out successfully at ' . now()->format('H:i'));
    }
}
