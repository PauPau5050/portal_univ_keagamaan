<?php

namespace App\Http\Controllers;

use App\Models\ReligiousEvent;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AgendaController extends Controller
{
    /**
     * Menampilkan daftar publik agenda kajian dengan pencarian, filter, dan pagination.
     */
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'category', 'status', 'date']);

        $events = ReligiousEvent::query()
            ->filter($filters)
            ->orderByRaw("CASE status WHEN 'ongoing' THEN 1 WHEN 'upcoming' THEN 2 ELSE 3 END")
            ->orderBy('event_date')
            ->orderBy('start_time')
            ->paginate(6)
            ->withQueryString();

        $categories = ReligiousEvent::query()
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');

        $hasActiveFilters = collect($filters)->filter(fn ($v) => filled($v))->isNotEmpty();

        return view('agenda.index', [
            'events' => $events,
            'categories' => $categories,
            'filters' => $filters,
            'hasActiveFilters' => $hasActiveFilters,
        ]);
    }

    /**
     * Menampilkan detail lengkap satu agenda kajian beserta agenda terkait.
     */
    public function show(ReligiousEvent $religiousEvent): View
    {
        $relatedEvents = ReligiousEvent::query()
            ->whereKeyNot($religiousEvent->id)
            ->orderByRaw('CASE WHEN category = ? THEN 0 ELSE 1 END', [$religiousEvent->category])
            ->orderByRaw("CASE status WHEN 'ongoing' THEN 1 WHEN 'upcoming' THEN 2 ELSE 3 END")
            ->orderBy('event_date')
            ->limit(3)
            ->get();

        return view('agenda.show', [
            'event' => $religiousEvent,
            'relatedEvents' => $relatedEvents,
        ]);
    }
}
