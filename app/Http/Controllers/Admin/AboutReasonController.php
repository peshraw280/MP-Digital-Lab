<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AboutReason;

class AboutReasonController extends Controller
{
    public function index()
    {
        $reasons = AboutReason::all();
        return view('admin.about.reasons.index', compact('reasons'));
    }

    public function create()
    {
        return view('admin.about.reasons.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'icon' => 'required|string',
            'title' => 'required|string',
            'description' => 'required|string',
        ]);

        AboutReason::create($request->all());

        return redirect()->route('admin.about.reasons.index')->with('success', 'Reason added successfully!');
    }

    public function edit(AboutReason $reason)
    {
        return view('admin.about.reasons.edit', compact('reason'));
    }

    public function update(Request $request, AboutReason $reason)
    {
        $request->validate([
            'icon' => 'required|string',
            'title' => 'required|string',
            'description' => 'required|string',
        ]);

        $reason->update($request->all());

        return redirect()->route('admin.about.reasons.index')->with('success', 'Reason updated successfully!');
    }

    public function destroy(AboutReason $reason)
    {
        $reason->delete();
        return redirect()->route('admin.about.reasons.index')->with('success', 'Reason deleted successfully!');
    }
}
