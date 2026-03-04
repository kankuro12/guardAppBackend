<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $shifts = Shift::latest()->paginate(20);
        return view('admin.shifts.index', compact('shifts'));
    }

    public function create()
    {
        return view('admin.shifts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'          => ['required', 'string', 'max:100'],
            'start_time'    => ['required', 'date_format:H:i'],
            'end_time'      => ['required', 'date_format:H:i'],
            'grace_minutes' => ['required', 'integer', 'min:0', 'max:120'],
        ]);

        $org = app('currentOrganization');

        Shift::create(array_merge(
            $request->only('name', 'start_time', 'end_time', 'grace_minutes'),
            ['organization_id' => $org->id]
        ));

        return redirect()->route('admin.shifts.index', $org->slug)
            ->with('success', 'Shift created.');
    }

    public function edit(string $orgSlug, Shift $shift)
    {
        return view('admin.shifts.edit', compact('shift'));
    }

    public function update(Request $request, string $orgSlug, Shift $shift)
    {
        $request->validate([
            'name'          => ['required', 'string', 'max:100'],
            'start_time'    => ['required', 'date_format:H:i'],
            'end_time'      => ['required', 'date_format:H:i'],
            'grace_minutes' => ['required', 'integer', 'min:0', 'max:120'],
        ]);

        $shift->update($request->only('name', 'start_time', 'end_time', 'grace_minutes'));

        return redirect()->route('admin.shifts.index', $orgSlug)->with('success', 'Shift updated.');
    }

    public function destroy(string $orgSlug, Shift $shift)
    {
        $shift->delete();
        return redirect()->route('admin.shifts.index', $orgSlug)->with('success', 'Shift deleted.');
    }
}
