<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Site;
use Illuminate\Support\Facades\Auth;

class SiteController extends Controller
{
    private function clientSites()
    {
        return Site::where('client_id', Auth::user()->client_id);
    }

    public function index()
    {
        $sites = $this->clientSites()
                      ->withCount('guards')
                      ->with('client')
                      ->orderBy('name')
                      ->paginate(20);

        return view('client.sites.index', compact('sites'));
    }

    public function show($orgSlug, $id)
    {
        $site = $this->clientSites()
                     ->with(['guards.user', 'shift'])
                     ->findOrFail($id);

        return view('client.sites.show', compact('site'));
    }
}
