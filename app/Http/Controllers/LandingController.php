<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Event;
use App\Models\EventDivision;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $events = Event::with('divisions')
            ->withCount('applications')
            ->where('is_active', true)
            ->orderByDesc('registration_start')
            ->take(6)
            ->get();

        $activeEventIds = Event::where('is_active', true)->pluck('id');

        $stats = [
            'active_events' => $activeEventIds->count(),
            'total_divisions' => EventDivision::whereIn('event_id', $activeEventIds)->count(),
            'total_applications' => Application::whereIn('event_id', $activeEventIds)->count(),
        ];

        return view('landing', compact('events', 'stats'));
    }
}
