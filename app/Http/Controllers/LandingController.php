<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Lomba;
use App\Models\Setting;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $setting = Setting::current();
        $event = Event::aktif();
        $lombas = Lomba::query()
            ->with('event')
            ->when($event, fn ($q) => $q->where('event_id', $event->id))
            ->orderBy('nama')
            ->get();

        return view('landing.index', compact('setting', 'event', 'lombas'));
    }
}
