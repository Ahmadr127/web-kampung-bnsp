<?php

namespace App\Services;

use App\Models\Juara;
use App\Models\Setting;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

/**
 * Service OOP untuk generate sertifikat juara lomba (library DomPDF).
 */
class CertificatePdfService
{
    /**
     * Generate dan unduh PDF sertifikat juara.
     */
    public function download(Juara $juara): Response
    {
        $juara->loadMissing('lomba.event');
        $setting = Setting::current();

        $pdf = Pdf::loadView('pdf.sertifikat', [
            'juara' => $juara,
            'setting' => $setting,
        ])->setPaper('a4', 'landscape');

        $filename = 'sertifikat-'.$juara->peringkat.'-'.str($juara->nama_juara)->slug().'.pdf';

        return $pdf->download($filename);
    }
}
