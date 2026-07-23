<?php

namespace Tests\Feature;

use App\Mail\PendaftaranConfirmationMail;
use App\Models\Event;
use App\Models\Lomba;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PendaftaranTest extends TestCase
{
    use RefreshDatabase;

    private function seedLomba(): Lomba
    {
        Setting::current();

        $event = Event::query()->create([
            'judul' => 'HUT RI 17 Agustus',
            'tanggal' => now()->toDateString(),
            'deskripsi' => 'Event uji',
            'is_aktif' => true,
        ]);

        return Lomba::query()->create([
            'event_id' => $event->id,
            'nama' => 'Balap Karung',
            'slug' => 'balap-karung',
            'deskripsi' => 'Deskripsi lomba',
            'kuota' => 10,
            'is_open' => true,
        ]);
    }

    public function test_authenticated_user_can_register_for_lomba(): void
    {
        Mail::fake();

        $user = User::factory()->create();
        $lomba = $this->seedLomba();

        $response = $this->actingAs($user)->post(route('pendaftaran.store', $lomba), [
            'nama_peserta' => $user->name,
            'nik' => '3201010101010001',
            'no_hp' => '081234567890',
            'alamat' => 'RT 01',
        ]);

        $response->assertRedirect(route('lombas.show', $lomba));
        $this->assertDatabaseHas('pendaftarans', [
            'user_id' => $user->id,
            'lomba_id' => $lomba->id,
            'status' => 'pending',
        ]);

        Mail::assertSent(PendaftaranConfirmationMail::class);
    }

    public function test_guest_cannot_access_pendaftaran_form(): void
    {
        $lomba = $this->seedLomba();

        $this->get(route('pendaftaran.create', $lomba))
            ->assertRedirect(route('login'));
    }
}
