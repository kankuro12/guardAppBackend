@extends('layouts.admin')
@section('title', 'Reports')

@section('content')
<h4 class="fw-bold mb-4">Reports & Exports</h4>

<div class="row g-4">
    {{-- Daily Attendance --}}
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-1"><i class="bi bi-calendar-check me-2 text-primary"></i>Daily Attendance Report</h6>
                <p class="text-muted small mb-3">Export attendance records filtered by date range and site.</p>
                <form method="GET" action="{{ route('admin.reports.daily-attendance', $currentOrg->slug) }}">
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label small">From <span class="text-danger">*</span></label>
                            <input type="date" name="from" class="form-control form-control-sm" required value="{{ now()->startOfMonth()->toDateString() }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label small">To <span class="text-danger">*</span></label>
                            <input type="date" name="to" class="form-control form-control-sm" required value="{{ now()->toDateString() }}">
                        </div>
                        <div class="col-12">
                            <label class="form-label small">Site (optional)</label>
                            <select name="site_id" class="form-select form-select-sm">
                                <option value="">All Sites</option>
                                @foreach(\App\Models\Site::orderBy('name')->get() as $s)
                                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 mt-1">
                            <button type="submit" class="btn btn-sm btn-primary w-100">
                                <i class="bi bi-download me-1"></i>Export CSV
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Monthly Summary --}}
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-1"><i class="bi bi-bar-chart me-2 text-success"></i>Monthly Summary</h6>
                <p class="text-muted small mb-3">Guard-wise attendance summary for a given month.</p>
                <form method="GET" action="{{ route('admin.reports.monthly-summary', $currentOrg->slug) }}">
                    <div class="row g-2">
                        <div class="col-12">
                            <label class="form-label small">Month <span class="text-danger">*</span></label>
                            <input type="month" name="month" class="form-control form-control-sm" required value="{{ now()->format('Y-m') }}">
                        </div>
                        <div class="col-12 mt-1">
                            <button type="submit" class="btn btn-sm btn-success w-100">
                                <i class="bi bi-download me-1"></i>Export CSV
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Incident Log --}}
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="fw-bold mb-1"><i class="bi bi-exclamation-triangle me-2 text-danger"></i>Incident Log</h6>
                <p class="text-muted small mb-3">Export filtered incident records.</p>
                <form method="GET" action="{{ route('admin.reports.incident-log', $currentOrg->slug) }}">
                    <div class="row g-2">
                        <div class="col-6">
                            <label class="form-label small">From</label>
                            <input type="date" name="from" class="form-control form-control-sm" value="{{ now()->startOfMonth()->toDateString() }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label small">To</label>
                            <input type="date" name="to" class="form-control form-control-sm" value="{{ now()->toDateString() }}">
                        </div>
                        <div class="col-6">
                            <label class="form-label small">Severity</label>
                            <select name="severity" class="form-select form-select-sm">
                                <option value="">All</option>
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label small">Site</label>
                            <select name="site_id" class="form-select form-select-sm">
                                <option value="">All Sites</option>
                                @foreach(\App\Models\Site::orderBy('name')->get() as $s)
                                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 mt-1">
                            <button type="submit" class="btn btn-sm btn-danger w-100">
                                <i class="bi bi-download me-1"></i>Export CSV
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
