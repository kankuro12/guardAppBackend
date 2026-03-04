<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Guard;
use App\Models\Site;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $attendances = Attendance::with(['guardRecord.user', 'site', 'shift'])
            ->when($request->date, fn($q) => $q->whereDate('date', $request->date))
            ->when($request->site_id, fn($q) => $q->where('site_id', $request->site_id))
            ->when($request->guard_id, fn($q) => $q->where('guard_id', $request->guard_id))
            ->when($request->punch_status, fn($q) => $q->where('punch_status', $request->punch_status))
            ->latest('date')
            ->paginate(20)
            ->withQueryString();

        $sites  = Site::where('status', 'active')->orderBy('name')->get();
        $guards = Guard::with('user')->where('status', 'active')->get();

        return view('admin.attendance.index', compact('attendances', 'sites', 'guards'));
    }
}
