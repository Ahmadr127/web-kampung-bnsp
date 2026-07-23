<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Juara;
use App\Models\Lomba;
use App\Models\Pendaftaran;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'lomba' => Lomba::query()->count(),
            'pendaftaran' => Pendaftaran::query()->count(),
            'pending' => Pendaftaran::query()->where('status', 'pending')->count(),
            'juara' => Juara::query()->count(),
        ];

        $recent = Pendaftaran::query()
            ->with(['user', 'lomba'])
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent'));
    }
}
