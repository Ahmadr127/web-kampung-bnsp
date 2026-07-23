<?php

namespace App\Http\Controllers;

use App\Models\Lomba;
use App\Models\Setting;
use Illuminate\View\View;

class LombaController extends Controller
{
    public function index(): View
    {
        $setting = Setting::current();
        $lombas = Lomba::query()->with('event')->orderBy('nama')->get();

        return view('lombas.index', compact('lombas', 'setting'));
    }

    public function show(Lomba $lomba): View
    {
        $lomba->load('event');
        $setting = Setting::current();

        return view('lombas.show', compact('lomba', 'setting'));
    }
}
