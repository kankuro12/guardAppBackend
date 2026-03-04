<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\Guard;
use App\Models\Incident;
use App\Models\Site;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index()
    {
        return view('admin.reports.index');
    }

    public function dailyAttendance(Request $request): StreamedResponse
    {
        $request->validate([
            'from' => ['required', 'date'],
            'to'   => ['required', 'date', 'after_or_equal:from'],
        ]);

        $query = Attendance::with(['guardRecord.user', 'site', 'shift'])
            ->whereBetween('date', [$request->from, $request->to])
            ->when($request->site_id, fn($q) => $q->where('site_id', $request->site_id))
            ->orderBy('date')->orderBy('site_id');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Date', 'Guard', 'Employee Code', 'Site', 'Shift', 'Check In', 'Check Out', 'Status']);
            foreach ($query->cursor() as $row) {
                fputcsv($out, [
                    $row->date->format('Y-m-d'),
                    $row->guardRecord->user->name ?? '',
                    $row->guardRecord->employee_code ?? '',
                    $row->site->name ?? '',
                    $row->shift->name ?? '',
                    $row->check_in_at?->format('H:i'),
                    $row->check_out_at?->format('H:i'),
                    $row->punch_status,
                ]);
            }
            fclose($out);
        }, 'daily-attendance-' . $request->from . '-' . $request->to . '.csv');
    }

    public function monthlySummary(Request $request): StreamedResponse
    {
        $request->validate([
            'month' => ['required', 'date_format:Y-m'],
        ]);

        [$year, $month] = explode('-', $request->month);

        $guards = Guard::with('user')->where('status', 'active')->get();

        return response()->streamDownload(function () use ($guards, $year, $month) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Guard', 'Employee Code', 'Total Days', 'Present', 'Late', 'Absent/Missed']);
            foreach ($guards as $guard) {
                $att = Attendance::where('guard_id', $guard->id)
                    ->whereYear('date', $year)
                    ->whereMonth('date', $month)
                    ->get();
                fputcsv($out, [
                    $guard->user->name ?? '',
                    $guard->employee_code ?? '',
                    $att->count(),
                    $att->whereIn('punch_status', ['on_time', 'early'])->count(),
                    $att->where('punch_status', 'late')->count(),
                    $att->where('punch_status', 'missed')->count(),
                ]);
            }
            fclose($out);
        }, 'monthly-summary-' . $request->month . '.csv');
    }

    public function incidentLog(Request $request): StreamedResponse
    {
        $query = Incident::with(['site', 'guardRecord.user'])
            ->when($request->from, fn($q) => $q->whereDate('occurred_at', '>=', $request->from))
            ->when($request->to, fn($q) => $q->whereDate('occurred_at', '<=', $request->to))
            ->when($request->severity, fn($q) => $q->where('severity', $request->severity))
            ->when($request->site_id, fn($q) => $q->where('site_id', $request->site_id))
            ->orderByDesc('occurred_at');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Date/Time', 'Title', 'Site', 'Guard', 'Severity', 'Status']);
            foreach ($query->cursor() as $row) {
                fputcsv($out, [
                    $row->occurred_at->format('Y-m-d H:i'),
                    $row->title,
                    $row->site->name ?? '',
                    $row->guardRecord->user->name ?? '',
                    $row->severity,
                    $row->status,
                ]);
            }
            fclose($out);
        }, 'incidents-' . now()->format('Y-m-d') . '.csv');
    }
}
