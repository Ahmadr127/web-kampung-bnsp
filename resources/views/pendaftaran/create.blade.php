@extends('layouts.app')

@section('title', 'Daftar '.$lomba->nama)

@section('content')
    <section class="mx-auto max-w-2xl px-4 py-12">
        <p class="text-sm font-semibold uppercase tracking-widest text-merah">Form Pendaftaran</p>
        <h1 class="font-display text-5xl text-hijau">{{ $lomba->nama }}</h1>
        <p class="mt-2 text-hijau/70">Isi data peserta dengan benar. Konfirmasi akan dikirim ke email akun Anda.</p>

        <form method="POST" action="{{ route('pendaftaran.store', $lomba) }}" class="mt-8 space-y-4 rounded-md border border-hijau/10 bg-white/80 p-6">
            @csrf

            <div>
                <label class="label-field" for="nama_peserta">Nama Peserta</label>
                <input id="nama_peserta" name="nama_peserta" type="text" value="{{ old('nama_peserta', auth()->user()->name) }}" class="input-field" required>
                @error('nama_peserta') <p class="mt-1 text-xs text-merah">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="label-field" for="nik">NIK (opsional)</label>
                <input id="nik" name="nik" type="text" value="{{ old('nik') }}" class="input-field">
                @error('nik') <p class="mt-1 text-xs text-merah">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="label-field" for="no_hp">No. HP</label>
                <input id="no_hp" name="no_hp" type="text" value="{{ old('no_hp', auth()->user()->phone) }}" class="input-field" required>
                @error('no_hp') <p class="mt-1 text-xs text-merah">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="label-field" for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" rows="3" class="input-field">{{ old('alamat') }}</textarea>
                @error('alamat') <p class="mt-1 text-xs text-merah">{{ $message }}</p> @enderror
            </div>

            @error('lomba_unique') <p class="text-xs text-merah">{{ $message }}</p> @enderror

            <div class="flex flex-wrap gap-3 pt-2">
                <button type="submit" class="btn-primary">Kirim Pendaftaran</button>
                <a href="{{ route('lombas.show', $lomba) }}" class="btn-secondary">Batal</a>
            </div>
        </form>
    </section>
@endsection
