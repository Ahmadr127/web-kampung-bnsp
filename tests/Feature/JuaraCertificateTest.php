<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Juara;
use App\Models\Lomba;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class JuaraCertificateTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_export_juara_certificate_pdf(): void
    {
        Setting::current();

        $admin = User::factory()->admin()->create();
        $event = Event::query()->create([
            'judul' => 'HUT RI 17 Agustus',
            'tanggal' => now()->toDateString(),
            'deskripsi' => 'Event uji',
            'is_aktif' => true,
        ]);
        $lomba = Lomba::query()->create([
            'event_id' => $event->id,
            'nama' => 'Makan Kerupuk',
            'slug' => 'makan-kerupuk',
            'deskripsi' => 'Deskripsi',
            'kuota' => 20,
            'is_open' => true,
        ]);
        $juara = Juara::query()->create([
            'lomba_id' => $lomba->id,
            'nama_juara' => 'Budi Santoso',
            'peringkat' => 1,
            'keterangan' => 'Juara utama',
        ]);

        $response = $this->actingAs($admin)
            ->get(route('admin.juaras.sertifikat', $juara));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', $response->headers->get('content-type'));
    }

    public function test_landing_page_shows_kampung_name(): void
    {
        Setting::query()->create([
            'nama_kampung' => 'Kampung Kalimurni',
            'deskripsi' => 'Deskripsi kampung',
            'whatsapp' => '6281234567890',
            'email_kontak' => 'panitia@test.test',
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Kampung Kalimurni');
    }
}
