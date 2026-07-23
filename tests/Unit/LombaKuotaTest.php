<?php

namespace Tests\Unit;

use App\Models\Event;
use App\Models\Lomba;
use App\Models\Pendaftaran;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LombaKuotaTest extends TestCase
{
    use RefreshDatabase;

    public function test_sisa_kuota_and_can_register(): void
    {
        $event = Event::query()->create([
            'judul' => 'Event',
            'tanggal' => now()->toDateString(),
            'is_aktif' => true,
        ]);

        $lomba = Lomba::query()->create([
            'event_id' => $event->id,
            'nama' => 'Tarik Tambang',
            'slug' => 'tarik-tambang',
            'kuota' => 2,
            'is_open' => true,
        ]);

        $user = User::factory()->create();

        Pendaftaran::query()->create([
            'user_id' => $user->id,
            'lomba_id' => $lomba->id,
            'nama_peserta' => 'A',
            'no_hp' => '081',
            'status' => 'diterima',
        ]);

        $this->assertSame(1, $lomba->fresh()->sisaKuota());
        $this->assertTrue($lomba->fresh()->canRegister());
    }
}
