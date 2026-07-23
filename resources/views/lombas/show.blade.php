@extends('layouts.app')

@section('title', $lomba->nama)

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-12">
        <a href="{{ route('lombas.index') }}" class="btn-ghost !px-0">← Kembali ke daftar lomba</a>

        <div class="mt-6 grid gap-8 lg:grid-cols-2">
            <div class="overflow-hidden rounded-md border border-hijau/10 bg-white/80">
                <div class="aspect-[16/11] bg-hijau/10">
                    @if ($lomba->gambar)
                        <img src="{{ asset('storage/'.$lomba->gambar) }}" alt="{{ $lomba->nama }}" class="h-full w-full object-cover">
                    @else
                        <div class="flex h-full items-center justify-center bg-gradient-to-br from-merah to-hijau">
                            <span class="font-display text-5xl text-white">{{ $lomba->nama }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-merah">{{ $lomba->event?->judul }}</p>
                <h1 class="font-display mt-2 text-5xl text-hijau md:text-6xl">{{ $lomba->nama }}</h1>
                <p class="mt-4 text-hijau/75">{{ $lomba->deskripsi }}</p>

                <dl class="mt-6 grid grid-cols-2 gap-4 text-sm">
                    <div class="rounded-md border border-hijau/10 bg-white/70 p-4">
                        <dt class="text-hijau/50">Kuota</dt>
                        <dd class="font-semibold text-hijau">{{ $lomba->kuota }} peserta</dd>
                    </div>
                    <div class="rounded-md border border-hijau/10 bg-white/70 p-4">
                        <dt class="text-hijau/50">Sisa kuota</dt>
                        <dd class="font-semibold text-hijau">{{ $lomba->sisaKuota() }}</dd>
                    </div>
                    <div class="rounded-md border border-hijau/10 bg-white/70 p-4">
                        <dt class="text-hijau/50">Status</dt>
                        <dd class="font-semibold {{ $lomba->canRegister() ? 'text-hijau-soft' : 'text-merah' }}">
                            {{ $lomba->canRegister() ? 'Pendaftaran dibuka' : 'Pendaftaran ditutup' }}
                        </dd>
                    </div>
                </dl>

                <div class="mt-8 flex flex-wrap gap-3">
                    @if ($lomba->canRegister())
                        @auth
                            <a href="{{ route('pendaftaran.create', $lomba) }}" class="btn-primary">Daftar Lomba Ini</a>
                        @else
                            <a href="{{ route('login') }}" class="btn-primary">Masuk untuk Daftar</a>
                            <a href="{{ route('register') }}" class="btn-secondary">Buat Akun</a>
                        @endauth
                    @endif
                    @if ($setting->whatsapp)
                        <a href="{{ $setting->whatsappLink('Halo, saya ingin bertanya tentang lomba '.$lomba->nama) }}" target="_blank" rel="noopener" class="btn-secondary">Tanya via WhatsApp</a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
