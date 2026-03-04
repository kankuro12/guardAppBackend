<?php

namespace App\Http\Controllers\Guard;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use App\Models\IncidentPhoto;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class IncidentController extends Controller
{
    public function create()
    {
        $guard = Auth::user()->guardProfile;
        $sites = Site::whereHas('guards', fn($q) => $q->where('guard_id', $guard->id))
                     ->orderBy('name')
                     ->get();

        return view('guard.incidents.create', compact('sites'));
    }

    public function store(Request $request)
    {
        $guard = Auth::user()->guardProfile;
        $org   = app('currentOrganization');

        $request->validate([
            'site_id'     => 'required|exists:sites,id',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
            'occurred_at' => 'required|date',
            'severity'    => 'required|in:low,medium,high',
            'photos.*'    => 'nullable|image|max:4096',
        ]);

        $incident = Incident::create([
            'organization_id' => $org->id,
            'site_id'         => $request->site_id,
            'guard_id'        => $guard->id,
            'title'           => $request->title,
            'description'     => $request->description,
            'occurred_at'     => $request->occurred_at,
            'severity'        => $request->severity,
            'status'          => 'open',
        ]);

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $photo) {
                $path = $photo->store("{$org->slug}/incidents", 'public');
                IncidentPhoto::create([
                    'incident_id' => $incident->id,
                    'photo_path'  => $path,
                ]);
            }
        }

        return redirect()->route('guard.dashboard', $org->slug)
            ->with('success', 'Incident reported successfully.');
    }
}
