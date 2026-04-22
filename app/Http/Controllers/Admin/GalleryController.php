<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $items = Gallery::orderBy('order')->get();
        return view('admin.gallery.index', compact('items'));
    }

    public function create()
    {
        return view('admin.gallery.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'caption_en' => 'nullable|string|max:255',
            'caption_fr' => 'nullable|string|max:255',
            'type'       => 'required|in:photo,video',
            'order'      => 'nullable|integer',
            'image'      => 'required|image|max:8192',
        ]);

        $data['image'] = $request->file('image')->store('gallery', 'public');
        Gallery::create($data);

        return redirect()->route('admin.gallery.index')->with('success', 'Photo ajoutée.');
    }

    public function edit(Gallery $gallery)
    {
        return view('admin.gallery.edit', compact('gallery'));
    }

    public function update(Request $request, Gallery $gallery)
    {
        $data = $request->validate([
            'caption_en' => 'nullable|string|max:255',
            'caption_fr' => 'nullable|string|max:255',
            'type'       => 'required|in:photo,video',
            'order'      => 'nullable|integer',
            'image'      => 'nullable|image|max:8192',
        ]);

        if ($request->hasFile('image')) {
            if ($gallery->image) Storage::disk('public')->delete($gallery->image);
            $data['image'] = $request->file('image')->store('gallery', 'public');
        } else {
            unset($data['image']);
        }

        $gallery->update($data);
        return redirect()->route('admin.gallery.index')->with('success', 'Photo mise à jour.');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->image) Storage::disk('public')->delete($gallery->image);
        $gallery->delete();
        return back()->with('success', 'Photo supprimée.');
    }
}
