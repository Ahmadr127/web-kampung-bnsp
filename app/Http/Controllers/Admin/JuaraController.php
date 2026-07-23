<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Juara;
use App\Models\Lomba;
use App\Models\Pendaftaran;
use App\Services\CertificatePdfService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class JuaraController extends Controller
{
    public function __construct(
        private readonly CertificatePdfService $certificatePdfService,
    ) {}

    public function index(): View
    {
        $juaras = Juara::query()
            ->with(['lomba', 'pendaftaran'])
            ->orderBy('lomba_id')
            ->orderBy('peringkat')
            ->paginate(15);

        return view('admin.juaras.index', compact('juaras'));
    }

    public function create(): View
    {
        $lombas = Lomba::query()->orderBy('nama')->get();
        $pendaftarans = Pendaftaran::query()
            ->with('lomba')
            ->where('status', 'diterima')
            ->latest()
            ->get();

        return view('admin.juaras.create', compact('lombas', 'pendaftarans'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);

        if (! empty($validated['pendaftaran_id'])) {
            $pendaftaran = Pendaftaran::query()->find($validated['pendaftaran_id']);
            if ($pendaftaran) {
                $validated['nama_juara'] = $validated['nama_juara'] ?: $pendaftaran->nama_peserta;
                $validated['lomba_id'] = $pendaftaran->lomba_id;
            }
        }

        Juara::query()->create($validated);

        return redirect()
            ->route('admin.juaras.index')
            ->with('success', 'Data juara berhasil ditambahkan.');
    }

    public function edit(Juara $juara): View
    {
        $lombas = Lomba::query()->orderBy('nama')->get();
        $pendaftarans = Pendaftaran::query()
            ->with('lomba')
            ->where('status', 'diterima')
            ->latest()
            ->get();

        return view('admin.juaras.edit', compact('juara', 'lombas', 'pendaftarans'));
    }

    public function update(Request $request, Juara $juara): RedirectResponse
    {
        $validated = $this->validatedData($request);

        if (! empty($validated['pendaftaran_id'])) {
            $pendaftaran = Pendaftaran::query()->find($validated['pendaftaran_id']);
            if ($pendaftaran) {
                $validated['nama_juara'] = $validated['nama_juara'] ?: $pendaftaran->nama_peserta;
                $validated['lomba_id'] = $pendaftaran->lomba_id;
            }
        }

        $juara->update($validated);

        return redirect()
            ->route('admin.juaras.index')
            ->with('success', 'Data juara berhasil diperbarui.');
    }

    public function destroy(Juara $juara): RedirectResponse
    {
        $juara->delete();

        return redirect()
            ->route('admin.juaras.index')
            ->with('success', 'Data juara dihapus.');
    }

    public function exportPdf(Juara $juara): Response
    {
        return $this->certificatePdfService->download($juara);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request): array
    {
        return $request->validate([
            'lomba_id' => ['required', 'exists:lombas,id'],
            'pendaftaran_id' => ['nullable', 'exists:pendaftarans,id'],
            'nama_juara' => ['required', 'string', 'max:255'],
            'peringkat' => ['required', 'integer', 'min:1', 'max:10'],
            'keterangan' => ['nullable', 'string', 'max:255'],
        ]);
    }
}
