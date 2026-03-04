<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Guard;
use App\Models\Incident;
use App\Models\Roster;
use App\Models\Site;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today()->toDateString();

        $totalActiveGuards = Guard::where('status', 'active')->count();

        $onDutyNow = Attendance::whereDate('date', $today)
            ->whereNotNull('check_in_at')
            ->whereNull('check_out_at')
            ->distinct('guard_id')
            ->count('guard_id');

        // Sites that have roster today but no check-in
        $scheduledSiteIds = Roster::whereDate('date', $today)
            ->where('status', 'scheduled')
            ->pluck('site_id')->unique();

        $attendedSiteIds = Attendance::whereDate('date', $today)
            ->pluck('site_id')->unique();

        $missingSites = $scheduledSiteIds->diff($attendedSiteIds)->count();

        $openIncidents = Incident::where('status', 'open')->count();

        $activeSites = Site::where('status', 'active')->count();

        $recentIncidents = Incident::with(['site', 'guardRecord.user'])
            ->latest()
            ->take(5)
            ->get();

        $todayAttendance = Attendance::with(['guardRecord.user', 'site', 'shift'])
            ->whereDate('date', $today)
            ->latest()
            ->take(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalActiveGuards', 'onDutyNow', 'missingSites',
            'openIncidents', 'activeSites', 'recentIncidents', 'todayAttendance'
        ));
    }
}
