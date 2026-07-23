<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Lomba;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@kampung.test'],
            [
                'name' => 'Administrator',
                'password' => 'password',
                'role' => 'admin',
                'phone' => '081234567890',
            ]
        );

        User::query()->updateOrCreate(
            ['email' => 'user@kampung.test'],
            [
                'name' => 'Peserta Demo',
                'password' => 'password',
                'role' => 'user',
                'phone' => '081298765432',
            ]
        );

        Setting::query()->updateOrCreate(
            ['id' => 1],
            [
                'nama_kampung' => 'Kampung Kalimurni',
                'deskripsi' => 'Kampung Kalimurni adalah komunitas yang merayakan HUT RI setiap 17 Agustus dengan semangat gotong royong, kebersamaan, dan kompetisi sehat antar warga.',
                'alamat' => 'Jl. Kalimurni Raya No. 17, RT 01/RW 02',
                'whatsapp' => '6281234567890',
                'email_kontak' => 'panitia@kampungkalimurni.test',
            ]
        );

        $event = Event::query()->updateOrCreate(
            ['judul' => 'HUT RI 17 Agustus'],
            [
                'tanggal' => now()->year.'-08-17',
                'deskripsi' => 'Rangkaian lomba tradisional memperingati Hari Kemerdekaan Republik Indonesia. Seluruh warga kampung diundang untuk berpartisipasi.',
                'is_aktif' => true,
            ]
        );

        $lombas = [
            [
                'nama' => 'Balap Karung',
                'deskripsi' => 'Lomba klasik berlari dengan karung. Cocok untuk anak-anak dan remaja. Persiapkan stamina dan keseimbangan!',
                'kuota' => 40,
            ],
            [
                'nama' => 'Makan Kerupuk',
                'deskripsi' => 'Siapa cepat makan kerupuk tanpa tangan, dialah juaranya. Lomba seru untuk segala usia.',
                'kuota' => 30,
            ],
            [
                'nama' => 'Panjat Pinang',
                'deskripsi' => 'Tantangan memanjat batang pinang yang dioles minyak untuk meraih hadiah di puncak.',
                'kuota' => 20,
            ],
            [
                'nama' => 'Balap Kelereng',
                'deskripsi' => 'Lomba membawa kelereng dengan sendok di mulut menuju garis finish tanpa menjatuhkan.',
                'kuota' => 35,
            ],
            [
                'nama' => 'Tarik Tambang',
                'deskripsi' => 'Kompetisi kekuatan dan kekompakan tim. Daftar sebagai perwakilan RT/RW Anda.',
                'kuota' => 16,
            ],
        ];

        foreach ($lombas as $item) {
            Lomba::query()->updateOrCreate(
                ['slug' => Str::slug($item['nama'])],
                [
                    'event_id' => $event->id,
                    'nama' => $item['nama'],
                    'deskripsi' => $item['deskripsi'],
                    'kuota' => $item['kuota'],
                    'is_open' => true,
                ]
            );
        }
    }
}
