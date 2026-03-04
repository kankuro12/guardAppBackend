<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Site;
use App\Models\User;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function index(Request $request)
    {
        $sites = Site::with('client', 'supervisor')
            ->withCount('guards')
            ->when($request->search, fn($q) => $q->where('name', 'like', '%'.$request->search.'%'))
            ->when($request->client_id, fn($q) => $q->where('client_id', $request->client_id))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $clients = Client::orderBy('company_name')->get();
        return view('admin.sites.index', compact('sites', 'clients'));
    }

    public function create()
    {
        $clients = Client::where('status', 'active')->orderBy('company_name')->get();
        $supervisors = User::whereIn('role', ['org_admin', 'admin'])->orderBy('name')->get();
        return view('admin.sites.create', compact('clients', 'supervisors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'                 => ['required', 'string', 'max:255'],
            'client_id'            => ['required', 'exists:clients,id'],
            'supervisor_id'        => ['nullable', 'exists:users,id'],
            'address'              => ['nullable', 'string'],
            'geo_lat'              => ['nullable', 'numeric'],
            'geo_lng'              => ['nullable', 'numeric'],
            'required_guards_count' => ['required', 'integer', 'min:1'],
            'status'               => ['required', 'in:active,inactive'],
        ]);

        $org = app('currentOrganization');

        Site::create(array_merge($request->only([
            'name', 'client_id', 'supervisor_id', 'address',
            'geo_lat', 'geo_lng', 'required_guards_count', 'status'
        ]), ['organization_id' => $org->id]));

        return redirect()->route('admin.sites.index', $org->slug)
            ->with('success', 'Site created successfully.');
    }

    public function edit(string $orgSlug, Site $site)
    {
        $clients     = Client::where('status', 'active')->orderBy('company_name')->get();
        $supervisors = User::whereIn('role', ['org_admin', 'admin'])->orderBy('name')->get();
        return view('admin.sites.edit', compact('site', 'clients', 'supervisors'));
    }

    public function update(Request $request, string $orgSlug, Site $site)
    {
        $request->validate([
            'name'                 => ['required', 'string', 'max:255'],
            'client_id'            => ['required', 'exists:clients,id'],
            'supervisor_id'        => ['nullable', 'exists:users,id'],
            'address'              => ['nullable', 'string'],
            'geo_lat'              => ['nullable', 'numeric'],
            'geo_lng'              => ['nullable', 'numeric'],
            'required_guards_count' => ['required', 'integer', 'min:1'],
            'status'               => ['required', 'in:active,inactive'],
        ]);

        $site->update($request->only([
            'name', 'client_id', 'supervisor_id', 'address',
            'geo_lat', 'geo_lng', 'required_guards_count', 'status'
        ]));

        return redirect()->route('admin.sites.index', $orgSlug)
            ->with('success', 'Site updated.');
    }

    public function destroy(string $orgSlug, Site $site)
    {
        $site->delete();
        return redirect()->route('admin.sites.index', $orgSlug)
            ->with('success', 'Site deleted.');
    }
}
