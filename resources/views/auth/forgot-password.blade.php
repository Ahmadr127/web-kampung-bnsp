@extends('layouts.app')

@section('title', 'Lupa Password')

@section('content')
    <section class="mx-auto flex min-h-[70vh] max-w-5xl flex-col justify-center px-4 py-12">
        <div class="grid gap-6 lg:grid-cols-2">
            <div class="rounded-md border border-hijau/10 bg-white/80 p-6 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-widest text-merah">Autentikasi</p>
                <h1 class="font-display text-4xl text-hijau">Lupa Password</h1>
                <p class="mt-2 text-sm text-hijau/70">Masukkan email Anda untuk menerima PIN 6 digit.</p>

                <form method="POST" action="{{ route('password.send') }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label class="label-field" for="email-request">Email</label>
                        <input id="email-request" name="email" type="email" value="{{ old('email') }}" class="input-field" required>
                        @error('email') <p class="mt-1 text-xs text-merah">{{ $message }}</p> @enderror
                    </div>
                    <button type="submit" class="btn-primary w-full">Kirim PIN</button>
                </form>
            </div>

            <div class="rounded-md border border-hijau/10 bg-white/80 p-6 shadow-sm">
                <p class="text-sm font-semibold uppercase tracking-widest text-merah">Reset Password</p>
                <h2 class="font-display text-3xl text-hijau">Masukkan PIN</h2>
                <p class="mt-2 text-sm text-hijau/70">Gunakan PIN yang dikirimkan ke email Anda.</p>

                <form method="POST" action="{{ route('password.reset') }}" class="mt-6 space-y-4">
                    @csrf
                    <div>
                        <label class="label-field" for="email-reset">Email</label>
                        <input id="email-reset" name="email" type="email" value="{{ old('email') }}" class="input-field" required>
                    </div>
                    <div>
                        <label class="label-field" for="pin">PIN 6 digit</label>
                        <input id="pin" name="pin" type="text" inputmode="numeric" maxlength="6" class="input-field" required>
                        @error('pin') <p class="mt-1 text-xs text-merah">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label-field" for="password">Password Baru</label>
                        <input id="password" name="password" type="password" class="input-field" required>
                        <button type="button" class="password-toggle" data-password-toggle="password">Lihat</button>
                        @error('password') <p class="mt-1 text-xs text-merah">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="label-field" for="password_confirmation">Konfirmasi Password</label>
                        <input id="password_confirmation" name="password_confirmation" type="password" class="input-field" required>
                        <button type="button" class="password-toggle" data-password-toggle="password_confirmation">Lihat</button>
                    </div>
                    <button type="submit" class="btn-primary w-full">Simpan Password Baru</button>
                </form>
            </div>
        </div>
    </section>
@endsection
