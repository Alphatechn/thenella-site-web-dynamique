<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Music;
use App\Models\Gallery;
use App\Models\Achievement;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'music'      => Music::count(),
            'gallery'    => Gallery::count(),
            'achievements' => Achievement::count(),
            'bookings'   => Booking::count(),
            'pending'    => Booking::where('status', 'pending')->count(),
            'confirmed'  => Booking::where('status', 'confirmed')->count(),
        ];

        $recentBookings = Booking::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentBookings'));
    }
}
