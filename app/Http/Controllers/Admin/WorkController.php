<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Work;

class WorkController extends Controller
{
    // Show all works in admin panel
    public function index()
    {
        $works = Work::all();
        return view('admin.work.index', compact('works'));
    }

    // Show form to create new work
    public function create()
    {
        return view('admin.work.create');
    }

    // Store new work
    public function store(Request $request)
    {
        $request->validate([
            'icon' => 'required|string',
            'number' => 'required|string',
            'title' => 'required|string',
            'description' => 'required|string',
        ]);

        Work::create($request->all());

        return redirect()->route('admin.work.index')->with('success', 'Work added successfully!');
    }

    // Show form to edit work
    public function edit(Work $work)
    {
        return view('admin.work.edit', compact('work'));
    }

    // Update work
    public function update(Request $request, Work $work)
    {
        $request->validate([
            'icon' => 'required|string',
            'number' => 'required|string',
            'title' => 'required|string',
            'description' => 'required|string',
        ]);

        $work->update($request->all());

        return redirect()->route('admin.work.index')->with('success', 'Work updated successfully!');
    }

    // Delete work
    public function destroy(Work $work)
    {
        $work->delete();
        return redirect()->route('admin.work.index')->with('success', 'Work deleted successfully!');
    }
}
