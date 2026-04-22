<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Music;
use Illuminate\Support\Facades\Storage;

class MusicController extends Controller
{
    public function index()
    {
        $music = Music::orderBy('order')->orderBy('created_at', 'desc')->get();
        return view('admin.music.index', compact('music'));
    }

    public function create()
    {
        return view('admin.music.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title_en'        => 'required|string|max:255',
            'title_fr'        => 'required|string|max:255',
            'description_en'  => 'nullable|string|max:500',
            'description_fr'  => 'nullable|string|max:500',
            'youtube_url'     => 'nullable|url',
            'spotify_url'     => 'nullable|url',
            'apple_music_url' => 'nullable|url',
            'year'            => 'nullable|integer|min:1900|max:2100',
            'order'           => 'nullable|integer',
            'is_featured'     => 'boolean',
            'cover_image'     => 'nullable|image|max:4096',
        ]);

        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('music', 'public');
        }

        Music::create($data);
        return redirect()->route('admin.music.index')->with('success', 'Musique ajoutée avec succès.');
    }

    public function edit(Music $music)
    {
        return view('admin.music.edit', compact('music'));
    }

    public function update(Request $request, Music $music)
    {
        $data = $request->validate([
            'title_en'        => 'required|string|max:255',
            'title_fr'        => 'required|string|max:255',
            'description_en'  => 'nullable|string|max:500',
            'description_fr'  => 'nullable|string|max:500',
            'youtube_url'     => 'nullable|url',
            'spotify_url'     => 'nullable|url',
            'apple_music_url' => 'nullable|url',
            'year'            => 'nullable|integer|min:1900|max:2100',
            'order'           => 'nullable|integer',
            'is_featured'     => 'boolean',
            'cover_image'     => 'nullable|image|max:4096',
        ]);

        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('cover_image')) {
            if ($music->cover_image) Storage::disk('public')->delete($music->cover_image);
            $data['cover_image'] = $request->file('cover_image')->store('music', 'public');
        } else {
            unset($data['cover_image']);
        }

        $music->update($data);
        return redirect()->route('admin.music.index')->with('success', 'Musique mise à jour.');
    }

    public function destroy(Music $music)
    {
        if ($music->cover_image) Storage::disk('public')->delete($music->cover_image);
        $music->delete();
        return back()->with('success', 'Musique supprimée.');
    }
}
