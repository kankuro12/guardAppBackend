<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Site;
use App\Models\Attendance;
use App\Models\Incident;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user     = Auth::user();
        $clientId = $user->client_id;

        $siteIds = Site::where('client_id', $clientId)->pluck('id');

        $sitesCount   = $siteIds->count();
        $onDutyToday  = Attendance::whereIn('site_id', $siteIds)
                            ->whereDate('date', today())
                            ->whereNotNull('check_in_at')
                            ->whereNull('check_out_at')
                            ->count();
        $openIncidents = Incident::whereIn('site_id', $siteIds)
                            ->where('status', 'open')
                            ->count();

        $recentIncidents = Incident::with(['site', 'guardRecord.user'])
                            ->whereIn('site_id', $siteIds)
                            ->orderByDesc('occurred_at')
                            ->limit(5)
                            ->get();

        return view('client.dashboard', compact(
            'sitesCount', 'onDutyToday', 'openIncidents', 'recentIncidents'
        ));
    }
}
