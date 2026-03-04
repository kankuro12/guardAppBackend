@extends('layouts.admin')
@section('title', 'Add User')

@section('content')
<div class="d-flex align-items-center mb-4 gap-2">
    <a href="{{ route('admin.users.index', $currentOrg->slug) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h4 class="fw-bold mb-0">Add User</h4>
</div>

<div class="card border-0 shadow-sm" style="max-width:640px">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.users.store', $currentOrg->slug) }}" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name') }}" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email') }}" required>
                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Password <span class="text-danger">*</span></label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone') }}">
                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Role <span class="text-danger">*</span></label>
                    <select name="role" id="roleSelect" class="form-select @error('role') is-invalid @enderror" required>
                        <option value="">Select role…</option>
                        <option value="admin" @selected(old('role')=='admin')>Admin</option>
                        <option value="client" @selected(old('role')=='client')>Client</option>
                        <option value="guard" @selected(old('role')=='guard')>Guard</option>
                    </select>
                    @error('role')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="active" @selected(old('status','active')=='active')>Active</option>
                        <option value="inactive" @selected(old('status')=='inactive')>Inactive</option>
                    </select>
                </div>

                {{-- Client only --}}
                <div class="col-12" id="clientField" style="display:none">
                    <label class="form-label">Linked Client</label>
                    <select name="client_id" class="form-select">
                        <option value="">— None —</option>
                        @foreach(\App\Models\Client::orderBy('company_name')->get() as $c)
                            <option value="{{ $c->id }}" @selected(old('client_id')==$c->id)>{{ $c->company_name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label">Photo</label>
                    <input type="file" name="photo" class="form-control" accept="image/*">
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary">Create User</button>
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
        clientField.style.display = roleSelect.value === 'client' ? '' : 'none';
    }
    roleSelect.addEventListener('change', toggleClient);
    toggleClient();
</script>
@endpush
@endsection
