<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReligiousEventRequest;
use App\Models\ReligiousEvent;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReligiousEventController extends Controller
{
    /**
     * Menampilkan dashboard CRUD agenda kajian beserta statistik dan filter.
     */
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'category', 'status']);

        $events = ReligiousEvent::query()
            ->filter($filters)
            ->orderByDesc('event_date')
            ->orderBy('start_time')
            ->paginate(10)
            ->withQueryString();

        $stats = [
            'total' => ReligiousEvent::count(),
            'upcoming' => ReligiousEvent::where('status', ReligiousEvent::STATUS_UPCOMING)->count(),
            'ongoing' => ReligiousEvent::where('status', ReligiousEvent::STATUS_ONGOING)->count(),
            'completed' => ReligiousEvent::where('status', ReligiousEvent::STATUS_COMPLETED)->count(),
        ];

        $categories = collect(ReligiousEvent::CATEGORIES)
            ->merge(ReligiousEvent::query()->distinct()->pluck('category'))
            ->unique()
            ->sort()
            ->values();

        return view('admin.events.index', [
            'events' => $events,
            'stats' => $stats,
            'categories' => $categories,
            'filters' => $filters,
        ]);
    }

    /**
     * Menampilkan halaman form tambah agenda kajian.
     */
    public function create(): View
    {
        return view('admin.events.create', [
            'event' => new ReligiousEvent(['status' => ReligiousEvent::STATUS_UPCOMING]),
            'categories' => ReligiousEvent::CATEGORIES,
        ]);
    }

    /**
     * Menyimpan agenda kajian baru ke database.
     */
    public function store(ReligiousEventRequest $request): RedirectResponse
    {
        ReligiousEvent::create($request->validated());

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Agenda kajian baru berhasil ditambahkan.');
    }

    /**
     * Menampilkan halaman form ubah agenda kajian.
     */
    public function edit(ReligiousEvent $religiousEvent): View
    {
        return view('admin.events.edit', [
            'event' => $religiousEvent,
            'categories' => ReligiousEvent::CATEGORIES,
        ]);
    }

    /**
     * Memperbarui data agenda kajian di database.
     */
    public function update(ReligiousEventRequest $request, ReligiousEvent $religiousEvent): RedirectResponse
    {
        $religiousEvent->update($request->validated());

        return redirect()
            ->route('admin.events.index')
            ->with('success', 'Perubahan agenda kajian berhasil disimpan.');
    }

    /**
     * Menghapus agenda kajian dari database.
     */
    public function destroy(ReligiousEvent $religiousEvent): RedirectResponse
    {
        $title = $religiousEvent->title;
        $religiousEvent->delete();

        return redirect()
            ->route('admin.events.index')
            ->with('success', "Agenda kajian \"{$title}\" berhasil dihapus.");
    }
}
