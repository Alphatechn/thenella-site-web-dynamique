<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SocialLink;
use App\Models\SocialLinkItem;

class SocialLinkController extends Controller
{
    public function index()
    {
        $links = SocialLink::with('items')->orderBy('order')->get();
        return view('admin.social-links.index', compact('links'));
    }

    public function create()
    {
        return view('admin.social-links.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'platform'       => 'required|string|max:50',
            'label_en'       => 'required|string|max:255',
            'label_fr'       => 'required|string|max:255',
            'description_en' => 'nullable|string|max:500',
            'description_fr' => 'nullable|string|max:500',
            'url'            => 'required|url',
            'icon'           => 'required|string|max:100',
            'order'          => 'nullable|integer',
            // Sous-liens
            'items'          => 'nullable|array',
            'items.*.label_en' => 'required_with:items|string|max:255',
            'items.*.label_fr' => 'required_with:items|string|max:255',
            'items.*.url'      => 'required_with:items|url',
            'items.*.icon'     => 'nullable|string|max:100',
        ]);

        $link = SocialLink::create($data);

        if (!empty($data['items'])) {
            foreach ($data['items'] as $i => $item) {
                $link->items()->create([
                    'label_en' => $item['label_en'],
                    'label_fr' => $item['label_fr'],
                    'url'      => $item['url'],
                    'icon'     => $item['icon'] ?? 'fas fa-play-circle',
                    'order'    => $i,
                ]);
            }
        }

        return redirect()->route('admin.social-links.index')->with('success', 'Lien social ajouté.');
    }

    public function edit(SocialLink $socialLink)
    {
        $socialLink->load('items');
        return view('admin.social-links.edit', compact('socialLink'));
    }

    public function update(Request $request, SocialLink $socialLink)
    {
        $data = $request->validate([
            'platform'       => 'required|string|max:50',
            'label_en'       => 'required|string|max:255',
            'label_fr'       => 'required|string|max:255',
            'description_en' => 'nullable|string|max:500',
            'description_fr' => 'nullable|string|max:500',
            'url'            => 'required|url',
            'icon'           => 'required|string|max:100',
            'order'          => 'nullable|integer',
            'items'          => 'nullable|array',
            'items.*.label_en' => 'required_with:items|string|max:255',
            'items.*.label_fr' => 'required_with:items|string|max:255',
            'items.*.url'      => 'required_with:items|url',
            'items.*.icon'     => 'nullable|string|max:100',
        ]);

        $socialLink->update($data);
        $socialLink->items()->delete();

        if (!empty($data['items'])) {
            foreach ($data['items'] as $i => $item) {
                $socialLink->items()->create([
                    'label_en' => $item['label_en'],
                    'label_fr' => $item['label_fr'],
                    'url'      => $item['url'],
                    'icon'     => $item['icon'] ?? 'fas fa-play-circle',
                    'order'    => $i,
                ]);
            }
        }

        return redirect()->route('admin.social-links.index')->with('success', 'Lien social mis à jour.');
    }

    public function destroy(SocialLink $socialLink)
    {
        $socialLink->items()->delete();
        $socialLink->delete();
        return back()->with('success', 'Lien social supprimé.');
    }
}
