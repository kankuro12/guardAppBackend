@extends('layouts.admin')
@section('title', 'Edit User')

@section('content')
<div class="d-flex align-items-center mb-4 gap-2">
    <a href="{{ route('admin.users.index', $currentOrg->slug) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h4 class="fw-bold mb-0">Edit User — {{ $user->name }}</h4>
</div>

<div class="card border-0 shadow-sm" style="max-width:640px">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.users.update', [$currentOrg->slug, $user->id]) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">New Password <small class="text-muted">(leave blank to keep)</small></label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $user->phone) }}">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Role <span class="text-danger">*</span></label>
                    <select name="role" id="roleSelect" class="form-select @error('role') is-invalid @enderror" required
                            @if($user->role === 'org_admin') disabled @endif>
                        <option value="org_admin" @selected(old('role',$user->role)==='org_admin')>Org Admin</option>
                        <option value="admin" @selected(old('role',$user->role)==='admin')>Admin</option>
                        <option value="client" @selected(old('role',$user->role)==='client')>Client</option>
                        <option value="guard" @selected(old('role',$user->role)==='guard')>Guard</option>
                    </select>
                    @if($user->role === 'org_admin')
                        <input type="hidden" name="role" value="org_admin">
                    @endif
                    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" @selected(old('status',$user->status)==='active')>Active</option>
                        <option value="inactive" @selected(old('status',$user->status)==='inactive')>Inactive</option>
                    </select>
                </div>

                {{-- Client only --}}
                <div class="col-12" id="clientField" style="display:none">
                    <label class="form-label">Linked Client</label>
                    <select name="client_id" class="form-select">
                        <option value="">— None —</option>
                        @foreach(\App\Models\Client::orderBy('company_name')->get() as $c)
                            <option value="{{ $c->id }}" @selected(old('client_id',$user->client_id)==$c->id)>{{ $c->company_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Photo</label>
                    @if($user->photo)
                        <div class="mb-2">
                            <img src="{{ Storage::url($user->photo) }}" width="80" height="80" class="rounded-circle object-fit-cover border">
                        </div>
                    @endif
                    <input type="file" name="photo" class="form-control" accept="image/*">
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary">Save Changes</button>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    const roleSelect = document.getElementById('roleSelect');
    const clientField = document.getElementById('clientField');
    function toggleClient() {
        clientField.style.display = (roleSelect && roleSelect.value === 'client') ? '' : 'none';
    }
    if (roleSelect) roleSelect.addEventListener('change', toggleClient);
    toggleClient();
</script>
@endpush
@endsection
