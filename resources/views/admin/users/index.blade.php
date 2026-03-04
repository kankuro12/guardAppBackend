@extends('layouts.admin')
@section('title', 'Users')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="fw-bold mb-0">Users</h4>
    <a href="{{ route('admin.users.create', $currentOrg->slug) }}" class="btn btn-primary btn-sm">
        <i class="bi bi-person-plus me-1"></i>Add User
    </a>
</div>

{{-- Filters --}}
<form method="GET" class="row g-2 mb-3">
    <div class="col-auto">
        <select name="role" class="form-select form-select-sm">
            <option value="">All Roles</option>
            <option value="org_admin" @selected(request('role')=='org_admin')>Org Admin</option>
            <option value="admin" @selected(request('role')=='admin')>Admin</option>
            <option value="client" @selected(request('role')=='client')>Client</option>
            <option value="guard" @selected(request('role')=='guard')>Guard</option>
        </select>
    </div>
    <div class="col-auto">
        <input type="text" name="search" class="form-control form-control-sm" placeholder="Name / Email" value="{{ request('search') }}">
    </div>
    <div class="col-auto">
        <button class="btn btn-secondary btn-sm">Filter</button>
        <a href="{{ route('admin.users.index', $currentOrg->slug) }}" class="btn btn-outline-secondary btn-sm">Clear</a>
    </div>
</form>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($user->photo)
                                <img src="{{ Storage::url($user->photo) }}" class="rounded-circle me-2" width="32" height="32" style="object-fit:cover">
                            @else
                                <span class="avatar-sm bg-secondary rounded-circle d-inline-flex align-items-center justify-content-center me-2" style="width:32px;height:32px">
                                    <i class="bi bi-person text-white small"></i>
                                </span>
                            @endif
                            {{ $user->name }}
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>
                            @php
                                $roleBadge = match($user->role) {
                                    'org_admin' => 'bg-purple text-white',
                                    'admin'     => 'bg-primary',
                                    'client'    => 'bg-info text-dark',
                                    'guard'     => 'bg-success',
                                    default     => 'bg-secondary',
                                };
                            @endphp
                            <span class="badge {{ $roleBadge }}" style="{{ $user->role === 'org_admin' ? 'background:#6f42c1' : '' }}">
                                {{ ucfirst(str_replace('_', ' ', $user->role)) }}
                            </span>
                        </td>
                        <td>{{ $user->phone ?? '—' }}</td>
                        <td>
                            <span class="badge {{ $user->status === 'active' ? 'bg-success' : 'bg-secondary' }}">
                                {{ ucfirst($user->status) }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('admin.users.edit', [$currentOrg->slug, $user->id]) }}" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @if($user->id !== auth()->id())
                            <form method="POST" action="{{ route('admin.users.destroy', [$currentOrg->slug, $user->id]) }}" class="d-inline"
                                  onsubmit="return confirm('Delete this user?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">No users found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-3">{{ $users->withQueryString()->links() }}</div>
@endsection
