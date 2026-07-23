@extends('layouts.app')

@section('title', 'Daftar Lomba')

@section('content')
    <section class="mx-auto max-w-6xl px-4 py-12">
        <p class="text-sm font-semibold uppercase tracking-widest text-merah">Kompetisi</p>
        <h1 class="font-display text-5xl text-hijau md:text-6xl">Semua Lomba</h1>
        <p class="mt-2 max-w-2xl text-hijau/70">Pilih lomba yang ingin diikuti, lalu daftar setelah masuk dengan akun peserta.</p>

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($lombas as $lomba)
                <article class="overflow-hidden rounded-md border border-hijau/10 bg-white/80">
                    <div class="aspect-[16/10] bg-hijau/10">
                        @if ($lomba->gambar)
                            <img src="{{ asset('storage/'.$lomba->gambar) }}" alt="{{ $lomba->nama }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full items-center justify-center bg-gradient-to-br from-merah to-hijau">
                                <span class="font-display text-3xl text-white">{{ $lomba->nama }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="p-5">
                        <h2 class="font-display text-3xl text-hijau">{{ $lomba->nama }}</h2>
                        <p class="mt-2 line-clamp-3 text-sm text-hijau/70">{{ $lomba->deskripsi }}</p>
                        <a href="{{ route('lombas.show', $lomba) }}" class="btn-primary mt-4 !py-2 text-xs">Lihat & Daftar</a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endsection
