<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guard;
use App\Models\Roster;
use App\Models\Shift;
use App\Models\Site;
use Carbon\Carbon;
use Illuminate\Http\Request;

class RosterController extends Controller
{
    public function index(Request $request)
    {
        $date = $request->date ? Carbon::parse($request->date) : Carbon::today();

        $rosters = Roster::with(['guardRecord.user', 'site', 'shift', 'attendance'])
            ->whereDate('date', $date)
            ->when($request->site_id, fn($q) => $q->where('site_id', $request->site_id))
            ->when($request->guard_id, fn($q) => $q->where('guard_id', $request->guard_id))
            ->get();

        $sites  = Site::where('status', 'active')->orderBy('name')->get();
        $guards = Guard::with('user')->where('status', 'active')->get();

        return view('admin.roster.index', compact('rosters', 'sites', 'guards', 'date'));
    }

    public function create()
    {
        $guards = Guard::with('user')->where('status', 'active')->orderBy('id')->get();
        $sites  = Site::where('status', 'active')->orderBy('name')->get();
        $shifts = Shift::orderBy('start_time')->get();
        return view('admin.roster.create', compact('guards', 'sites', 'shifts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'guard_id' => ['required', 'exists:guards,id'],
            'site_id'  => ['required', 'exists:sites,id'],
            'shift_id' => ['required', 'exists:shifts,id'],
            'date'     => ['required', 'date'],
            'status'   => ['required', 'in:scheduled,cancelled'],
        ]);

        $org = app('currentOrganization');

        Roster::updateOrCreate(
            [
                'organization_id' => $org->id,
                'guard_id'        => $request->guard_id,
                'site_id'         => $request->site_id,
                'shift_id'        => $request->shift_id,
                'date'            => $request->date,
            ],
            ['status' => $request->status]
        );

        return redirect()->route('admin.roster.index', ['org_slug' => $org->slug, 'date' => $request->date])
            ->with('success', 'Roster entry saved.');
    }

    public function destroy(string $orgSlug, Roster $roster)
    {
        $roster->delete();
        return back()->with('success', 'Roster entry removed.');
    }

    /**
     * Copy current week's roster to next week.
     */
    public function copyWeek(Request $request)
    {
        $request->validate(['from_date' => ['required', 'date']]);

        $weekStart = Carbon::parse($request->from_date)->startOfWeek();
        $org       = app('currentOrganization');

        $entries = Roster::whereBetween('date', [
            $weekStart, $weekStart->copy()->endOfWeek()
        ])->get();

        $created = 0;
        foreach ($entries as $entry) {
            $newDate = Carbon::parse($entry->date)->addWeek()->toDateString();
            Roster::firstOrCreate([
                'organization_id' => $org->id,
                'guard_id'        => $entry->guard_id,
                'site_id'         => $entry->site_id,
                'shift_id'        => $entry->shift_id,
                'date'            => $newDate,
            ], ['status' => 'scheduled']);
            $created++;
        }

        return back()->with('success', "$created roster entries copied to next week.");
    }
}
