<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guard;
use App\Models\Site;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class GuardController extends Controller
{
    public function index(Request $request)
    {
        $query = Guard::with('user', 'sites')
            ->when($request->search, fn($q) => $q->whereHas('user', fn($u) =>
                $u->where('name', 'like', '%'.$request->search.'%')
            ))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest();

        $guards = $query->paginate(15)->withQueryString();
        return view('admin.guards.index', compact('guards'));
    }

    public function create()
    {
        $sites = Site::where('status', 'active')->orderBy('name')->get();
        return view('admin.guards.create', compact('sites'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'email'           => ['required', 'email', 'unique:users,email'],
            'password'        => ['required', 'min:8'],
            'phone'           => ['nullable', 'string', 'max:20'],
            'photo'           => ['nullable', 'image', 'max:2048'],
            'employee_code'   => ['nullable', 'string', 'max:50'],
            'id_proof_type'   => ['nullable', 'string'],
            'id_proof_number' => ['nullable', 'string'],
            'emergency_contact' => ['nullable', 'string'],
            'joining_date'    => ['nullable', 'date'],
            'status'          => ['required', 'in:active,inactive,terminated'],
            'site_ids'        => ['nullable', 'array'],
            'site_ids.*'      => ['exists:sites,id'],
        ]);

        $org = app('currentOrganization');
        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')
                ->store($org->slug . '/guards', 'public');
        }

        DB::transaction(function () use ($request, $org, $photoPath) {
            $user = User::create([
                'organization_id' => $org->id,
                'name'            => $request->name,
                'email'           => $request->email,
                'password'        => Hash::make($request->password),
                'phone'           => $request->phone,
                'photo'           => $photoPath,
                'role'            => 'guard',
                'status'          => $request->status,
            ]);

            $guard = Guard::create([
                'organization_id'   => $org->id,
                'user_id'           => $user->id,
                'employee_code'     => $request->employee_code,
                'id_proof_type'     => $request->id_proof_type,
                'id_proof_number'   => $request->id_proof_number,
                'emergency_contact' => $request->emergency_contact,
                'joining_date'      => $request->joining_date,
                'status'            => $request->status,
            ]);

            if ($request->site_ids) {
                $guard->sites()->sync(collect($request->site_ids)->mapWithKeys(fn($id) => [
                    $id => ['organization_id' => $org->id, 'assigned_date' => now()->toDateString()]
                ]));
            }
        });

        return redirect()->route('admin.guards.index', $org->slug)
            ->with('success', 'Guard created successfully.');
    }

    public function show(string $orgSlug, Guard $guard)
    {
        $guard->load(['user', 'sites.client', 'attendances' => fn($q) => $q->latest()->take(10), 'incidents']);
        return view('admin.guards.show', compact('guard'));
    }

    public function edit(string $orgSlug, Guard $guard)
    {
        $guard->load('user', 'sites');
        $sites = Site::where('status', 'active')->orderBy('name')->get();
        return view('admin.guards.edit', compact('guard', 'sites'));
    }

    public function update(Request $request, string $orgSlug, Guard $guard)
    {
        $request->validate([
            'name'            => ['required', 'string', 'max:255'],
            'email'           => ['required', 'email', 'unique:users,email,'.$guard->user_id],
            'phone'           => ['nullable', 'string', 'max:20'],
            'photo'           => ['nullable', 'image', 'max:2048'],
            'employee_code'   => ['nullable', 'string'],
            'id_proof_type'   => ['nullable', 'string'],
            'id_proof_number' => ['nullable', 'string'],
            'emergency_contact' => ['nullable', 'string'],
            'joining_date'    => ['nullable', 'date'],
            'status'          => ['required', 'in:active,inactive,terminated'],
            'site_ids'        => ['nullable', 'array'],
        ]);

        $org = app('currentOrganization');
        $photoPath = $guard->user->photo;

        if ($request->hasFile('photo')) {
            if ($photoPath) Storage::disk('public')->delete($photoPath);
            $photoPath = $request->file('photo')->store($org->slug . '/guards', 'public');
        }

        DB::transaction(function () use ($request, $guard, $org, $photoPath) {
            $guard->user->update([
                'name'   => $request->name,
                'email'  => $request->email,
                'phone'  => $request->phone,
                'photo'  => $photoPath,
                'status' => $request->status,
            ]);

            $guard->update([
                'employee_code'     => $request->employee_code,
                'id_proof_type'     => $request->id_proof_type,
                'id_proof_number'   => $request->id_proof_number,
                'emergency_contact' => $request->emergency_contact,
                'joining_date'      => $request->joining_date,
                'status'            => $request->status,
            ]);

            $guard->sites()->sync(collect($request->site_ids ?? [])->mapWithKeys(fn($id) => [
                $id => ['organization_id' => $org->id, 'assigned_date' => now()->toDateString()]
            ]));
        });

        return redirect()->route('admin.guards.index', $org->slug)
            ->with('success', 'Guard updated successfully.');
    }

    public function destroy(string $orgSlug, Guard $guard)
    {
        $guard->user->delete(); // cascades to guard record
        return redirect()->route('admin.guards.index', $orgSlug)
            ->with('success', 'Guard deleted.');
    }
}
