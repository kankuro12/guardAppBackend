@extends('layouts.admin')
@section('title', 'Edit Site')

@section('content')
<div class="d-flex align-items-center gap-2 mb-4">
    <a href="{{ route('admin.sites.index', $currentOrg->slug) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i></a>
    <h4 class="fw-bold mb-0">Edit Site — {{ $site->name }}</h4>
</div>

@if($errors->any())
    <div class="alert alert-danger"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
@endif

<div class="card border-0 shadow-sm" style="max-width:700px">
    <div class="card-body">
        <form method="POST" action="{{ route('admin.sites.update', [$currentOrg->slug, $site]) }}">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-8">
                <label class="form-label">Site Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name', $site->name) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Required Guards</label>
                <input type="number" name="required_guards_count" class="form-control" value="{{ old('required_guards_count', $site->required_guards_count) }}" min="1">
            </div>
            <div class="col-md-6">
                <label class="form-label">Client</label>
                <select name="client_id" class="form-select">
                    @foreach($clients as $c)
                        <option value="{{ $c->id }}" @selected(old('client_id', $site->client_id) == $c->id)>{{ $c->company_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Supervisor</label>
                <select name="supervisor_id" class="form-select">
                    <option value="">None</option>
                    @foreach($supervisors as $s)
                        <option value="{{ $s->id }}" @selected(old('supervisor_id', $site->supervisor_id) == $s->id)>{{ $s->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <label class="form-label">Address</label>
                <textarea name="address" class="form-control" rows="2">{{ old('address', $site->address) }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label">Latitude</label>
                <input type="number" step="any" name="geo_lat" class="form-control" value="{{ old('geo_lat', $site->geo_lat) }}">
            </div>
            <div class="col-md-6">
                <label class="form-label">Longitude</label>
                <input type="number" step="any" name="geo_lng" class="form-control" value="{{ old('geo_lng', $site->geo_lng) }}">
            </div>
            <div class="col-md-4">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="active" @selected(old('status',$site->status)==='active')>Active</option>
                    <option value="inactive" @selected(old('status',$site->status)==='inactive')>Inactive</option>
                </select>
            </div>
        </div>
        <div class="mt-4">
            <button type="submit" class="btn btn-primary fw-semibold px-4"><i class="bi bi-check-lg me-2"></i>Save Changes</button>
        </div>
        </form>
    </div>
</div>
@endsection
