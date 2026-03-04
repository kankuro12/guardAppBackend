<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Guard;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $users = User::with('clientRecord')
            ->when($request->role, fn($q) => $q->where('role', $request->role))
            ->when($request->search, fn($q) => $q->where('name', 'like', '%'.$request->search.'%')
                ->orWhere('email', 'like', '%'.$request->search.'%'))
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        $clients = Client::where('status', 'active')->orderBy('company_name')->get();
        return view('admin.users.create', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'unique:users,email'],
            'password'  => ['required', 'min:8'],
            'role'      => ['required', 'in:org_admin,admin,client,guard'],
            'phone'     => ['nullable', 'string'],
            'status'    => ['required', 'in:active,inactive'],
            'client_id' => ['nullable', 'exists:clients,id'],
        ]);

        $org = app('currentOrganization');

        $user = User::create([
            'organization_id' => $org->id,
            'name'            => $request->name,
            'email'           => $request->email,
            'password'        => Hash::make($request->password),
            'role'            => $request->role,
            'phone'           => $request->phone,
            'status'          => $request->status,
            'client_id'       => $request->client_id,
        ]);

        // If guard role, create guard record too
        if ($request->role === 'guard') {
            Guard::create([
                'organization_id' => $org->id,
                'user_id'         => $user->id,
                'status'          => 'active',
            ]);
        }

        return redirect()->route('admin.users.index', $org->slug)
            ->with('success', 'User created successfully.');
    }

    public function edit(string $orgSlug, User $user)
    {
        $clients = Client::where('status', 'active')->orderBy('company_name')->get();
        return view('admin.users.edit', compact('user', 'clients'));
    }

    public function update(Request $request, string $orgSlug, User $user)
    {
        $request->validate([
            'name'      => ['required', 'string', 'max:255'],
            'email'     => ['required', 'email', 'unique:users,email,'.$user->id],
            'role'      => ['required', 'in:org_admin,admin,client,guard'],
            'phone'     => ['nullable', 'string'],
            'status'    => ['required', 'in:active,inactive,terminated'],
            'client_id' => ['nullable', 'exists:clients,id'],
            'password'  => ['nullable', 'min:8'],
        ]);

        $data = $request->only('name', 'email', 'role', 'phone', 'status', 'client_id');
        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index', $orgSlug)
            ->with('success', 'User updated.');
    }

    public function destroy(string $orgSlug, User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'You cannot delete your own account.');
        }
        $user->delete();
        return redirect()->route('admin.users.index', $orgSlug)->with('success', 'User deleted.');
    }
}
