<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'nama_kampung',
    'deskripsi',
    'logo',
    'banner',
    'alamat',
    'whatsapp',
    'email_kontak',
])]
class Setting extends Model
{
    /**
     * Ambil pengaturan kampung (singleton record).
     */
    public static function current(): self
    {
        return static::query()->firstOrCreate(
            ['id' => 1],
            [
                'nama_kampung' => 'Kampung Kalimurni',
                'deskripsi' => 'Kampung Kalimurni menyelenggarakan lomba 17 Agustus setiap tahun.',
                'alamat' => 'Jl. Kalimurni Raya No. 17',
                'whatsapp' => '6281234567890',
                'email_kontak' => 'panitia@kampungkalimurni.test',
            ]
        );
    }

    public function whatsappLink(?string $message = null): ?string
    {
        if (! $this->whatsapp) {
            return null;
        }

        $number = preg_replace('/[^0-9]/', '', $this->whatsapp);
        $url = 'https://wa.me/'.$number;

        if ($message) {
            $url .= '?text='.urlencode($message);
        }

        return $url;
    }
}
