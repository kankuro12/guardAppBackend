<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Incident;
use App\Models\IncidentComment;
use App\Models\Site;
use Illuminate\Http\Request;

class IncidentController extends Controller
{
    public function index(Request $request)
    {
        $incidents = Incident::with(['site', 'guardRecord.user'])
            ->when($request->site_id, fn($q) => $q->where('site_id', $request->site_id))
            ->when($request->severity, fn($q) => $q->where('severity', $request->severity))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->from, fn($q) => $q->whereDate('occurred_at', '>=', $request->from))
            ->when($request->to, fn($q) => $q->whereDate('occurred_at', '<=', $request->to))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $sites = Site::orderBy('name')->get();

        return view('admin.incidents.index', compact('incidents', 'sites'));
    }

    public function show(string $orgSlug, Incident $incident)
    {
        $incident->load('site', 'guardRecord.user', 'photos', 'comments.user');
        return view('admin.incidents.show', compact('incident'));
    }

    public function addComment(Request $request, string $orgSlug, Incident $incident)
    {
        $request->validate(['comment' => ['required', 'string', 'max:1000']]);

        IncidentComment::create([
            'incident_id' => $incident->id,
            'user_id'     => auth()->id(),
            'comment'     => $request->comment,
        ]);

        return back()->with('success', 'Comment added.');
    }

    public function resolve(string $orgSlug, Incident $incident)
    {
        $incident->update(['status' => 'resolved']);
        return back()->with('success', 'Incident marked as resolved.');
    }
}
