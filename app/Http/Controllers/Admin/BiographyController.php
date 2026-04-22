<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Biography;
use Illuminate\Support\Facades\Storage;

class BiographyController extends Controller
{
    public function edit()
    {
        $biography = Biography::firstOrCreate([], [
            'name_en' => 'Bonog Thérèse Ornella',
            'name_fr' => 'Bonog Thérèse Ornella',
            'bio_en'  => '',
            'bio_fr'  => '',
        ]);
        return view('admin.biography.edit', compact('biography'));
    }

    public function update(Request $request)
    {
        $biography = Biography::firstOrCreate([]);

        $data = $request->validate([
            'name_en'         => 'required|string|max:255',
            'name_fr'         => 'required|string|max:255',
            'bio_en'          => 'required|string',
            'bio_fr'          => 'required|string',
            'hero_title_en'   => 'required|string|max:255',
            'hero_title_fr'   => 'required|string|max:255',
            'hero_subtitle_en'=> 'required|string|max:255',
            'hero_subtitle_fr'=> 'required|string|max:255',
            'hero_tagline_en' => 'nullable|string|max:255',
            'hero_tagline_fr' => 'nullable|string|max:255',
            'photo'           => 'nullable|image|max:4096',
            'hero_image'      => 'nullable|image|max:4096',
        ]);

        if ($request->hasFile('photo')) {
            if ($biography->photo) Storage::disk('public')->delete($biography->photo);
            $data['photo'] = $request->file('photo')->store('biography', 'public');
        } else {
            unset($data['photo']);
        }

        if ($request->hasFile('hero_image')) {
            if ($biography->hero_image) Storage::disk('public')->delete($biography->hero_image);
            $data['hero_image'] = $request->file('hero_image')->store('biography', 'public');
        } else {
            unset($data['hero_image']);
        }

        $biography->update($data);

        return back()->with('success', 'Biographie mise à jour avec succès.');
    }
}
