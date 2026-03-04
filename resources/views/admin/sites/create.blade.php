@extends('layouts.admin')
@section('title', 'Add Site')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.sites.index', $currentOrg->slug) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h4 class="fw-bold mb-0">Add Site</h4>
</div>

@if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="card border-0 shadow-sm" style="max-width:700px">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.sites.store', $currentOrg->slug) }}">
        @csrf
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Site Name <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Required Guards</label>
                <input type="number" name="required_guards_count" class="form-control" value="{{ old('required_guards_count', 1) }}" min="1">
            </div>
            <div class="col-md-6">
                <label class="form-label">Client <span class="text-danger">*</span></label>
                <select name="client_id" class="form-select @error('client_id') is-invalid @enderror">
                    <option value="">Select client...</option>
                    @foreach($clients as $c)
                        <option value="{{ $c->id }}" @selected(old('client_id') == $c->id)>{{ $c->company_name }}</option>
                    @endforeach
                </select>
                @error('client_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">Supervisor</label>
                <select name="supervisor_id" class="form-select">
                    <option value="">None</option>
                    @foreach($supervisors as $s)
                        <option value="{{ $s->id }}" @selected(old('supervisor_id') == $s->id)>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2">{{ old('address') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Latitude (optional)</label>
                <input type="number" step="any" name="geo_lat" class="form-control" value="{{ old('geo_lat') }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Longitude (optional)</label>
                <input type="number" step="any" name="geo_lng" class="form-control" value="{{ old('geo_lng') }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active" @selected(old('status','active')==='active')>Active</option>
                    <option value="inactive" @selected(old('status')==='inactive')>Inactive</option>
                </select>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary fw-semibold px-4"><i class="bi bi-check-lg me-2"></i>Create Site</button>
        </div>
        </form>
    </div>
</div>
@endsection
