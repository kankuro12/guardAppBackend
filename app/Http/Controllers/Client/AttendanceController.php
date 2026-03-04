<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $siteIds = Site::where('client_id', Auth::user()->client_id)->pluck('id');

        $query = Attendance::with(['guardRecord.user', 'site', 'shift'])
                    ->whereIn('site_id', $siteIds);

        if ($request->filled('site_id')) {
            $query->where('site_id', $request->site_id);
        }
        if ($request->filled('from')) {
            $query->whereDate('date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('date', '<=', $request->to);
        }

        $attendances = $query->orderByDesc('date')->paginate(25);
        $sites = Site::where('client_id', Auth::user()->client_id)->orderBy('name')->get();

        return view('client.attendance.index', compact('attendances', 'sites'));
    }
}
