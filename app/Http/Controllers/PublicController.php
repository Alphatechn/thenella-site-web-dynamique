<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Biography;
use App\Models\Music;
use App\Models\Gallery;
use App\Models\Achievement;
use App\Models\SocialLink;
use App\Models\Booking;
use App\Models\Setting;

class PublicController extends Controller
{
    public function index()
    {
        $biography    = Biography::first();
        $music        = Music::orderBy('order')->orderBy('created_at', 'desc')->get();
        $gallery      = Gallery::orderBy('order')->get();
        $achievements = Achievement::orderBy('order')->get();
        $socialLinks  = SocialLink::with('items')->orderBy('order')->get();

        $settings = [
            'contact_email' => Setting::get('contact_email', 'contact@thenellaministries.com'),
            'contact_phone' => Setting::get('contact_phone', '+237 XXX XXX XXX'),
            'contact_city'  => Setting::get('contact_city', 'Douala, Cameroun'),
            'footer_text_en'=> Setting::get('footer_text_en', '© 2024 THENELLA Ministries. All rights reserved.'),
            'footer_text_fr'=> Setting::get('footer_text_fr', '© 2024 Ministères THENELLA. Tous droits réservés.'),
        ];

        return view('public.index', compact(
            'biography','music','gallery','achievements','socialLinks','settings'
        ));
    }

    public function booking(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email',
            'phone'      => 'nullable|string|max:30',
            'event_type' => 'required|string',
            'message'    => 'nullable|string|max:2000',
        ]);

        Booking::create($validated);

        return back()->with('success', true)->with('booked_name', $validated['name']);
    }
}
