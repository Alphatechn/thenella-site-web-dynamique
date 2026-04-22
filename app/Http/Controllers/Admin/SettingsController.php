<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;

class SettingsController extends Controller
{
    private array $keys = [
        'contact_email','contact_phone','contact_city',
        'footer_text_en','footer_text_fr',
        'facebook_url','instagram_url','youtube_url','tiktok_url',
        'meta_title','meta_description',
    ];

    public function edit()
    {
        $settings = [];
        foreach ($this->keys as $key) {
            $settings[$key] = Setting::get($key, '');
        }
        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'contact_email'   => 'nullable|email',
            'contact_phone'   => 'nullable|string|max:50',
            'contact_city'    => 'nullable|string|max:100',
            'footer_text_en'  => 'nullable|string|max:500',
            'footer_text_fr'  => 'nullable|string|max:500',
            'facebook_url'    => 'nullable|url',
            'instagram_url'   => 'nullable|url',
            'youtube_url'     => 'nullable|url',
            'tiktok_url'      => 'nullable|url',
            'meta_title'      => 'nullable|string|max:70',
            'meta_description'=> 'nullable|string|max:160',
        ]);

        foreach ($data as $key => $value) {
            Setting::set($key, $value);
        }

        return back()->with('success', 'Paramètres enregistrés.');
    }
}
