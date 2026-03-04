<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        $clients = Client::withCount('sites')
            ->when($request->search, fn($q) => $q->where('company_name', 'like', '%'.$request->search.'%'))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('admin.clients.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'company_name'   => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'phone'          => ['nullable', 'string', 'max:30'],
            'email'          => ['nullable', 'email'],
            'address'        => ['nullable', 'string'],
            'billing_details' => ['nullable', 'string'],
            'status'         => ['required', 'in:active,inactive'],
        ]);

        $org = app('currentOrganization');

        Client::create(array_merge($request->only([
            'company_name', 'contact_person', 'phone', 'email',
            'address', 'billing_details', 'status'
        ]), ['organization_id' => $org->id]));

        return redirect()->route('admin.clients.index', $org->slug)
            ->with('success', 'Client created successfully.');
    }

    public function edit(string $orgSlug, Client $client)
    {
        return view('admin.clients.edit', compact('client'));
    }

    public function update(Request $request, string $orgSlug, Client $client)
    {
        $request->validate([
            'company_name'   => ['required', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string'],
            'phone'          => ['nullable', 'string'],
            'email'          => ['nullable', 'email'],
            'address'        => ['nullable', 'string'],
            'billing_details' => ['nullable', 'string'],
            'status'         => ['required', 'in:active,inactive'],
        ]);

        $client->update($request->only([
            'company_name', 'contact_person', 'phone', 'email',
            'address', 'billing_details', 'status'
        ]));

        return redirect()->route('admin.clients.index', $orgSlug)
            ->with('success', 'Client updated.');
    }

    public function destroy(string $orgSlug, Client $client)
    {
        $client->delete();
        return redirect()->route('admin.clients.index', $orgSlug)
            ->with('success', 'Client deleted.');
    }
}
