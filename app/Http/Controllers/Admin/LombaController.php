<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Lomba;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LombaController extends Controller
{
    public function index(): View
    {
        $lombas = Lomba::query()->with('event')->orderBy('nama')->paginate(10);

        return view('admin.lombas.index', compact('lombas'));
    }

    public function create(): View
    {
        $events = Event::query()->orderByDesc('tanggal')->get();

        return view('admin.lombas.create', compact('events'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);

        if ($request->hasFile('gambar')) {
            $validated['gambar'] = $request->file('gambar')->store('lombas', 'public');
        }

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['nama']);
        }

        Lomba::query()->create($validated);

        return redirect()
            ->route('admin.lombas.index')
            ->with('success', 'Lomba berhasil ditambahkan.');
    }

    public function edit(Lomba $lomba): View
    {
        $events = Event::query()->orderByDesc('tanggal')->get();

        return view('admin.lombas.edit', compact('lomba', 'events'));
    }

    public function update(Request $request, Lomba $lomba): RedirectResponse
    {
        $validated = $this->validatedData($request, $lomba);

        if ($request->hasFile('gambar')) {
            if ($lomba->gambar) {
                Storage::disk('public')->delete($lomba->gambar);
            }
            $validated['gambar'] = $request->file('gambar')->store('lombas', 'public');
        }

        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['nama']);
        }

        $lomba->update($validated);

        return redirect()
            ->route('admin.lombas.index')
            ->with('success', 'Lomba berhasil diperbarui.');
    }

    public function destroy(Lomba $lomba): RedirectResponse
    {
        if ($lomba->gambar) {
            Storage::disk('public')->delete($lomba->gambar);
        }

        $lomba->delete();

        return redirect()
            ->route('admin.lombas.index')
            ->with('success', 'Lomba berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatedData(Request $request, ?Lomba $lomba = null): array
    {
        $validated = $request->validate([
            'event_id' => ['required', 'exists:events,id'],
            'nama' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:lombas,slug,'.($lomba?->id ?? 'NULL')],
            'deskripsi' => ['nullable', 'string'],
            'kuota' => ['required', 'integer', 'min:1'],
            'is_open' => ['nullable', 'boolean'],
            'gambar' => ['nullable', 'image', 'max:4096'],
        ]);

        $validated['is_open'] = $request->boolean('is_open');
        unset($validated['gambar']);

        return $validated;
    }
}
