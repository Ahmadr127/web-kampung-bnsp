<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePendaftaranRequest;
use App\Models\Lomba;
use App\Models\Pendaftaran;
use App\Models\Setting;
use App\Services\RegistrationNotifier;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PendaftaranController extends Controller
{
    public function __construct(
        private readonly RegistrationNotifier $notifier,
    ) {}

    public function create(Lomba $lomba): View|RedirectResponse
    {
        if (! $lomba->canRegister()) {
            return redirect()
                ->route('lombas.show', $lomba)
                ->with('error', 'Pendaftaran untuk lomba ini sudah ditutup atau kuota penuh.');
        }

        $existing = Pendaftaran::query()
            ->where('user_id', auth()->id())
            ->where('lomba_id', $lomba->id)
            ->first();

        if ($existing) {
            return redirect()
                ->route('lombas.show', $lomba)
                ->with('error', 'Anda sudah mendaftar pada lomba ini.');
        }

        $setting = Setting::current();

        return view('pendaftaran.create', compact('lomba', 'setting'));
    }

    public function store(StorePendaftaranRequest $request, Lomba $lomba): RedirectResponse
    {
        if (! $lomba->canRegister()) {
            return redirect()
                ->route('lombas.show', $lomba)
                ->with('error', 'Pendaftaran untuk lomba ini sudah ditutup atau kuota penuh.');
        }

        $pendaftaran = Pendaftaran::query()->create([
            'user_id' => $request->user()->id,
            'lomba_id' => $lomba->id,
            'nama_peserta' => $request->validated('nama_peserta'),
            'nik' => $request->validated('nik'),
            'no_hp' => $request->validated('no_hp'),
            'alamat' => $request->validated('alamat'),
            'status' => 'pending',
        ]);

        $this->notifier->notify($pendaftaran);
        $waUrl = $this->notifier->whatsappUrl($pendaftaran);

        return redirect()
            ->route('lombas.show', $lomba)
            ->with('success', 'Pendaftaran berhasil dikirim. Cek email Anda untuk konfirmasi.')
            ->with('whatsapp_url', $waUrl);
    }
}
