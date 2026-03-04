@extends('layouts.admin')
@section('title', 'Add Guard')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.guards.index', $currentOrg->slug) }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left"></i>
    </a>
    <h4 class="fw-bold mb-0">Add New Guard</h4>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
    </div>
@endif

<form method="POST" action="{{ route('admin.guards.store', $currentOrg->slug) }}" enctype="multipart/form-data">
@csrf
<div class="row g-4">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white fw-semibold py-3">Account Information</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Full Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select @error('status') is-invalid @enderror">
                            @foreach(['active','inactive','terminated'] as $s)
                                <option value="{{ $s }}" @selected(old('status','active') === $s)>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Photo</label>
                        <input type="file" name="photo" class="form-control" accept="image/*">
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold py-3">Guard Details</div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Employee Code</label>
                        <input type="text" name="employee_code" class="form-control" value="{{ old('employee_code') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Joining Date</label>
                        <input type="date" name="joining_date" class="form-control" value="{{ old('joining_date') }}">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">ID Proof Type</label>
                        <select name="id_proof_type" class="form-select">
                            <option value="">Select...</option>
                            @foreach(['Aadhar','Passport','Driver License','Voter ID','PAN Card','Other'] as $t)
                                <option value="{{ $t }}" @selected(old('id_proof_type') === $t)>{{ $t }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">ID Proof Number</label>
                        <input type="text" name="id_proof_number" class="form-control" value="{{ old('id_proof_number') }}">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Emergency Contact</label>
                        <input type="text" name="emergency_contact" class="form-control" value="{{ old('emergency_contact') }}" placeholder="Name & Phone">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white fw-semibold py-3">Assign to Sites</div>
            <div class="card-body" style="max-height:400px;overflow-y:auto">
                @forelse($sites as $site)
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" name="site_ids[]"
                               value="{{ $site->id }}" id="site_{{ $site->id }}"
                               @checked(in_array($site->id, old('site_ids', [])))>
                        <label class="form-check-label" for="site_{{ $site->id }}">
                            {{ $site->name }}
                            <span class="text-muted small d-block">{{ $site->client->company_name ?? '' }}</span>
                        </label>
                    </div>
                @empty
                    <p class="text-muted small">No active sites available.</p>
                @endforelse
            </div>
        </div>

        <div class="d-grid mt-3">
            <button type="submit" class="btn btn-primary btn-lg fw-semibold">
                <i class="bi bi-check-lg me-2"></i>Create Guard
            </button>
        </div>
    </div>
</div>
</form>
@endsection
