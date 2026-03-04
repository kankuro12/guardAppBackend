<?php

namespace App\Http\Controllers\Guard;

use App\Http\Controllers\Controller;
use App\Models\Roster;
use App\Models\Attendance;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $guard = Auth::user()->guardProfile;

        if (!$guard) {
            return redirect()->route('login')
                ->withErrors('No guard profile linked to this account.');
        }

        $today = now()->toDateString();

        $rosters = Roster::with(['site', 'shift', 'attendance'])
            ->where('guard_id', $guard->id)
            ->where('date', $today)
            ->where('status', 'scheduled')
            ->get();

        $recentAttendances = Attendance::with(['site', 'shift'])
            ->where('guard_id', $guard->id)
            ->orderByDesc('date')
            ->limit(7)
            ->get();

        return view('guard.dashboard', compact('guard', 'rosters', 'recentAttendances', 'today'));
    }
}
