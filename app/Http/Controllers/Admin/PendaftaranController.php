<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lomba;
use App\Models\Pendaftaran;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function index(Request $request): View
    {
        $query = Pendaftaran::query()->with(['user', 'lomba'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('lomba_id')) {
            $query->where('lomba_id', $request->integer('lomba_id'));
        }

        $pendaftarans = $query->paginate(15)->withQueryString();
        $lombas = Lomba::query()->orderBy('nama')->get();

        return view('admin.pendaftarans.index', compact('pendaftarans', 'lombas'));
    }

    public function updateStatus(Request $request, Pendaftaran $pendaftaran): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,diterima,ditolak'],
        ]);

        $pendaftaran->update($validated);

        return back()->with('success', 'Status pendaftaran diperbarui.');
    }

    public function destroy(Pendaftaran $pendaftaran): RedirectResponse
    {
        $pendaftaran->delete();

        return back()->with('success', 'Data pendaftaran dihapus.');
    }
}
