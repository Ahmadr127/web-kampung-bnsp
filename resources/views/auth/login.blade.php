@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <section class="mx-auto flex min-h-[70vh] max-w-md flex-col justify-center px-4 py-12">
        <p class="text-sm font-semibold uppercase tracking-widest text-merah">Autentikasi</p>
        <h1 class="font-display text-5xl text-hijau">Masuk</h1>
        <p class="mt-2 text-sm text-hijau/70">Gunakan akun peserta atau admin untuk melanjutkan.</p>

        <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-4 rounded-md border border-hijau/10 bg-white/80 p-6">
            @csrf
            <div>
                <label class="label-field" for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" class="input-field" required autofocus>
                @error('email') <p class="mt-1 text-xs text-merah">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="label-field" for="password">Password</label>
                <input id="password" name="password" type="password" class="input-field" required>
                <button type="button" class="password-toggle" data-password-toggle="password">Lihat</button>
            </div>
            <label class="flex items-center gap-2 text-sm text-hijau/70">
                <input type="checkbox" name="remember" class="rounded border-hijau/30">
                Ingat saya
            </label>
            <button type="submit" class="btn-primary w-full">Masuk</button>
        </form>

        <p class="mt-4 text-center text-sm text-hijau/70">
            <a href="{{ route('password.request') }}" class="font-semibold text-merah hover:underline">Lupa password?</a>
        </p>

        <p class="mt-2 text-center text-sm text-hijau/70">
            Belum punya akun?
            <a href="{{ route('register') }}" class="font-semibold text-merah hover:underline">Daftar</a>
        </p>
    </section>
@endsection
