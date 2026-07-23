<x-mail::message>
# Konfirmasi Pendaftaran Lomba

Halo **{{ $pendaftaran->nama_peserta }}**,

Pendaftaran Anda pada lomba **{{ $pendaftaran->lomba->nama }}** di **{{ $setting->nama_kampung }}** telah kami terima.

**Status:** {{ ucfirst($pendaftaran->status) }}  
**No. HP:** {{ $pendaftaran->no_hp }}

Panitia akan meninjau data Anda. Untuk pertanyaan, hubungi WhatsApp panitia di nomor yang tertera di website.

<x-mail::button :url="config('app.url')">
Kunjungi Website
</x-mail::button>

Terima kasih,<br>
Panitia {{ $setting->nama_kampung }}
</x-mail::message>
