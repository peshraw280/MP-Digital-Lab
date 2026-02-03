<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AboutSection;

class AboutSectionController extends Controller
{
    public function edit()
    {
        $about = AboutSection::firstOrCreate([]);
        return view('admin.about.edit', compact('about'));
    }

    public function update(Request $request)
    {
        $about = AboutSection::firstOrCreate([]);

        $request->validate([
            'title' => 'nullable|string',
            'subtitle' => 'nullable|string',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
        ]);

        $about->update($request->only([
            'title', 'subtitle', 'description', 'icon'
        ]));

        return redirect()->back()->with('success', 'About section updated successfully!');
    }
}
