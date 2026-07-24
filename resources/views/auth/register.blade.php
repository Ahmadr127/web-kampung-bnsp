@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
    <section class="mx-auto flex min-h-[70vh] max-w-md flex-col justify-center px-4 py-12">
        <p class="text-sm font-semibold uppercase tracking-widest text-merah">Autentikasi</p>
        <h1 class="font-display text-5xl text-hijau">Daftar</h1>
        <p class="mt-2 text-sm text-hijau/70">Akun baru otomatis berrole peserta (user).</p>

        <form method="POST" action="{{ route('register') }}" class="mt-8 space-y-4 rounded-md border border-hijau/10 bg-white/80 p-6">
            @csrf
            <div>
                <label class="label-field" for="name">Nama</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" class="input-field" required>
                @error('name') <p class="mt-1 text-xs text-merah">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label-field" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" class="input-field" required>
                @error('email') <p class="mt-1 text-xs text-merah">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label-field" for="phone">No. HP (opsional)</label>
                <input id="phone" name="phone" type="text" value="{{ old('phone') }}" class="input-field">
                @error('phone') <p class="mt-1 text-xs text-merah">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label-field" for="password">Password</label>
                <input id="password" name="password" type="password" class="input-field" required>
                <button type="button" class="password-toggle" data-password-toggle="password">Lihat</button>
                @error('password') <p class="mt-1 text-xs text-merah">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label-field" for="password_confirmation">Konfirmasi Password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" class="input-field" required>
                <button type="button" class="password-toggle" data-password-toggle="password_confirmation">Lihat</button>
            </div>
            <button type="submit" class="btn-primary w-full">Buat Akun</button>
        </form>

        <p class="mt-4 text-center text-sm text-hijau/70">
            <a href="{{ route('password.request') }}" class="font-semibold text-merah hover:underline">Lupa password?</a>
        </p>

        <p class="mt-2 text-center text-sm text-hijau/70">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="font-semibold text-merah hover:underline">Masuk</a>
        </p>
    </section>
@endsection
