<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Achievement;

class AchievementController extends Controller
{
    public function index()
    {
        $achievements = Achievement::orderBy('order')->get();
        return view('admin.achievements.index', compact('achievements'));
    }

    public function create()
    {
        return view('admin.achievements.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title_en'       => 'required|string|max:255',
            'title_fr'       => 'required|string|max:255',
            'description_en' => 'nullable|string|max:500',
            'description_fr' => 'nullable|string|max:500',
            'icon'           => 'required|string|max:100',
            'order'          => 'nullable|integer',
        ]);

        Achievement::create($data);
        return redirect()->route('admin.achievements.index')->with('success', 'Réalisation ajoutée.');
    }

    public function edit(Achievement $achievement)
    {
        return view('admin.achievements.edit', compact('achievement'));
    }

    public function update(Request $request, Achievement $achievement)
    {
        $data = $request->validate([
            'title_en'       => 'required|string|max:255',
            'title_fr'       => 'required|string|max:255',
            'description_en' => 'nullable|string|max:500',
            'description_fr' => 'nullable|string|max:500',
            'icon'           => 'required|string|max:100',
            'order'          => 'nullable|integer',
        ]);

        $achievement->update($data);
        return redirect()->route('admin.achievements.index')->with('success', 'Réalisation mise à jour.');
    }

    public function destroy(Achievement $achievement)
    {
        $achievement->delete();
        return back()->with('success', 'Réalisation supprimée.');
    }
}
