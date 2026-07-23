@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    <section class="relative overflow-hidden">
        <div class="absolute inset-0">
            @if ($setting->banner)
                <img src="{{ asset('storage/'.$setting->banner) }}" alt="Banner {{ $setting->nama_kampung }}" class="h-full w-full object-cover">
            @else
                <div class="h-full w-full bg-[linear-gradient(135deg,#8a0c16_0%,#c1121f_40%,#1b4332_100%)]"></div>
            @endif
            <div class="absolute inset-0 bg-gradient-to-r from-hijau/90 via-hijau/70 to-merah/40"></div>
        </div>

        <div class="relative mx-auto flex min-h-[78vh] max-w-6xl flex-col justify-end px-4 pb-16 pt-28 text-white">
            <p class="mb-3 text-sm uppercase tracking-[0.25em] text-white/70 animate-[fadeUp_0.8s_ease]">Event 17 Agustus</p>
            <h1 class="font-display max-w-3xl text-6xl leading-none md:text-8xl animate-[fadeUp_1s_ease]">
                {{ $setting->nama_kampung }}
            </h1>
            <p class="mt-4 max-w-xl text-base text-white/85 md:text-lg animate-[fadeUp_1.2s_ease]">
                {{ $setting->deskripsi }}
            </p>
            <div class="mt-8 flex flex-wrap gap-3 animate-[fadeUp_1.4s_ease]">
                <a href="{{ route('lombas.index') }}" class="btn-primary">Lihat Lomba</a>
                @guest
                    <a href="{{ route('register') }}" class="btn-secondary !border-white/30 !bg-white/10 !text-white hover:!bg-white/20">Buat Akun Peserta</a>
                @endguest
            </div>
        </div>
    </section>

    @if ($event)
        <section class="mx-auto max-w-6xl px-4 py-14">
            <div class="grid gap-8 md:grid-cols-[1.2fr_1fr] md:items-end">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-widest text-merah">Event Aktif</p>
                    <h2 class="font-display mt-2 text-5xl text-hijau md:text-6xl">{{ $event->judul }}</h2>
                    <p class="mt-3 max-w-2xl text-hijau/75">{{ $event->deskripsi }}</p>
                </div>
                <div class="rounded-md border border-hijau/10 bg-white/70 p-6">
                    <p class="text-sm text-hijau/60">Tanggal pelaksanaan</p>
                    <p class="font-display mt-1 text-4xl text-merah">{{ $event->tanggal->translatedFormat('d F Y') }}</p>
                    <p class="mt-2 text-sm text-hijau/70">{{ $setting->alamat }}</p>
                </div>
            </div>
        </section>
    @endif

    <section class="mx-auto max-w-6xl px-4 pb-16">
        <div class="mb-8 flex items-end justify-between gap-4">
            <div>
                <p class="text-sm font-semibold uppercase tracking-widest text-merah">Daftar Lomba</p>
                <h2 class="font-display text-5xl text-hijau">Pilih & Daftar</h2>
            </div>
            <a href="{{ route('lombas.index') }}" class="btn-secondary hidden sm:inline-flex">Semua Lomba</a>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($lombas as $lomba)
                <article class="group overflow-hidden rounded-md border border-hijau/10 bg-white/80 transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="aspect-[16/10] overflow-hidden bg-hijau/10">
                        @if ($lomba->gambar)
                            <img src="{{ asset('storage/'.$lomba->gambar) }}" alt="{{ $lomba->nama }}" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        @else
                            <div class="flex h-full items-center justify-center bg-gradient-to-br from-merah/80 to-hijau">
                                <span class="font-display text-4xl text-white">{{ $lomba->nama }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="p-5">
                        <h3 class="font-display text-3xl text-hijau">{{ $lomba->nama }}</h3>
                        <p class="mt-2 line-clamp-3 text-sm text-hijau/70">{{ $lomba->deskripsi }}</p>
                        <div class="mt-4 flex items-center justify-between gap-3">
                            <span class="text-xs text-hijau/50">Sisa kuota: {{ $lomba->sisaKuota() }}</span>
                            <a href="{{ route('lombas.show', $lomba) }}" class="btn-primary !px-3 !py-2 text-xs">Detail</a>
                        </div>
                    </div>
                </article>
            @empty
                <p class="text-hijau/60">Belum ada lomba yang ditampilkan.</p>
            @endforelse
        </div>
    </section>

    <style>
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
@endsection
