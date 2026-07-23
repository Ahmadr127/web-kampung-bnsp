<?php

namespace App\Services;

use App\Mail\PendaftaranConfirmationMail;
use App\Models\Pendaftaran;
use App\Models\Setting;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

/**
 * Service notifikasi pendaftaran: email + tautan WhatsApp panitia.
 */
class RegistrationNotifier
{
    public function notify(Pendaftaran $pendaftaran): void
    {
        $pendaftaran->loadMissing(['user', 'lomba']);
        $setting = Setting::current();

        try {
            Mail::to($pendaftaran->user->email)
                ->send(new PendaftaranConfirmationMail($pendaftaran, $setting));
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim email konfirmasi pendaftaran.', [
                'pendaftaran_id' => $pendaftaran->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    public function whatsappUrl(Pendaftaran $pendaftaran): ?string
    {
        $setting = Setting::current();
        $pendaftaran->loadMissing('lomba');

        $message = sprintf(
            'Halo Panitia %s, saya %s baru mendaftar lomba %s.',
            $setting->nama_kampung,
            $pendaftaran->nama_peserta,
            $pendaftaran->lomba->nama
        );

        return $setting->whatsappLink($message);
    }
}
