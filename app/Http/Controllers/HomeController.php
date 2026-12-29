<?php

namespace App\Http\Controllers;

use App\Models\ReligiousEvent;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Menampilkan halaman Beranda Publik beserta highlight agenda dari database.
     */
    public function index(): View
    {
        $highlightEvents = ReligiousEvent::query()
            ->orderByRaw("CASE status WHEN 'ongoing' THEN 1 WHEN 'upcoming' THEN 2 ELSE 3 END")
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->limit(4)
            ->get();

        $totalUpcoming = ReligiousEvent::query()
            ->where('status', ReligiousEvent::STATUS_UPCOMING)
            ->count();

        return view('home', [
            'highlightEvents' => $highlightEvents,
            'totalUpcoming' => $totalUpcoming,
        ]);
    }
}
