<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncidentController extends Controller
{
    private function clientSiteIds()
    {
        return Site::where('client_id', Auth::user()->client_id)->pluck('id');
    }

    public function index(Request $request)
    {
        $siteIds = $this->clientSiteIds();

        $query = Incident::with(['site', 'guardRecord.user'])
                    ->whereIn('site_id', $siteIds);

        if ($request->filled('severity')) {
            $query->where('severity', $request->severity);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('site_id')) {
            $query->where('site_id', $request->site_id);
        }

        $incidents = $query->orderByDesc('occurred_at')->paginate(20);
        $sites     = Site::whereIn('id', $siteIds)->orderBy('name')->get();

        return view('client.incidents.index', compact('incidents', 'sites'));
    }
}
