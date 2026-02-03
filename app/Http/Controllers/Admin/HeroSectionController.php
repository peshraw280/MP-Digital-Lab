

<?php


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HeroSection;


class HeroSectionController extends Controller
{
    public function edit()
    {
        $hero = HeroSection::firstOrCreate([]);

        return view('admin.hero.edit', compact('hero'));
    }

  public function update(Request $request)
{
    // Get the first hero section, or create it if it doesn't exist
    $hero = HeroSection::firstOrCreate([]);

    // Validate the request
    $request->validate([
        'subtitle' => 'nullable|string',
        'description' => 'nullable|string',
        'button_one_text' => 'nullable|string',
        'button_one_link' => 'nullable|string',
        'button_two_text' => 'nullable|string',
        'button_two_link' => 'nullable|string',
    ]);

    // Update only the fields we want
    $hero->update($request->only([
        'subtitle',
        'description',
        'button_one_text',
        'button_one_link',
        'button_two_text',
        'button_two_link',
    ]));

    return redirect()->back()->with('success', 'Hero section updated successfully!');
}
}