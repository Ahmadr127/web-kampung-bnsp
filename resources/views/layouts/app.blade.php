<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Pendaftaran Lomba') — {{ $setting->nama_kampung ?? config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bebas-neue:400|source-sans-3:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    <header class="sticky top-0 z-40 border-b border-hijau/10 bg-krem/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-3">
            <a href="{{ route('home') }}" class="group flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-md bg-merah text-white shadow-sm transition group-hover:scale-105">
                    <span class="font-display text-xl leading-none">17</span>
                </span>
                <span>
                    <span class="font-display block text-2xl leading-none text-merah">{{ $setting->nama_kampung ?? 'Kampung' }}</span>
                    <span class="text-xs text-hijau/60">Pendaftaran Lomba 17 Agustus</span>
                </span>
            </a>

            <nav class="hidden items-center gap-1 md:flex">
                <a href="{{ route('home') }}" class="btn-ghost">Beranda</a>
                <a href="{{ route('lombas.index') }}" class="btn-ghost">Lomba</a>
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="btn-ghost">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="btn-ghost">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-primary">Daftar Akun</a>
                @endauth
            </nav>

            <details class="relative md:hidden">
                <summary class="list-none cursor-pointer rounded-md border border-hijau/15 bg-white px-3 py-2 text-sm font-medium">Menu</summary>
                <div class="absolute right-0 mt-2 w-48 rounded-md border border-hijau/10 bg-white p-2 shadow-lg">
                    <a href="{{ route('home') }}" class="block rounded px-3 py-2 text-sm hover:bg-krem">Beranda</a>
                    <a href="{{ route('lombas.index') }}" class="block rounded px-3 py-2 text-sm hover:bg-krem">Lomba</a>
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="block rounded px-3 py-2 text-sm hover:bg-krem">Admin</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="block w-full rounded px-3 py-2 text-left text-sm hover:bg-krem">Keluar</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="block rounded px-3 py-2 text-sm hover:bg-krem">Masuk</a>
                        <a href="{{ route('register') }}" class="block rounded px-3 py-2 text-sm hover:bg-krem">Daftar</a>
                    @endauth
                </div>
            </details>
        </div>
    </header>

    @if (session('success') || session('error') || session('whatsapp_url'))
        <div class="mx-auto max-w-6xl space-y-2 px-4 pt-4">
            @if (session('success'))
                <div class="flash-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="flash-error">{{ session('error') }}</div>
            @endif
            @if (session('whatsapp_url'))
                <div class="flash-success flex flex-wrap items-center justify-between gap-3">
                    <span>Hubungi panitia via WhatsApp untuk konfirmasi lebih lanjut.</span>
                    <a href="{{ session('whatsapp_url') }}" target="_blank" rel="noopener" class="btn-primary">Chat WhatsApp</a>
                </div>
            @endif
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-hijau/10 bg-hijau text-white">
        <div class="mx-auto flex max-w-6xl flex-col gap-4 px-4 py-8 md:flex-row md:items-center md:justify-between">
            <div>
                <p class="font-display text-2xl">{{ $setting->nama_kampung ?? 'Kampung' }}</p>
                <p class="text-sm text-white/70">{{ $setting->alamat ?? '' }}</p>
            </div>
            <div class="flex flex-wrap gap-3 text-sm">
                @if (!empty($setting?->email_kontak))
                    <a href="mailto:{{ $setting->email_kontak }}" class="text-white/80 hover:text-white">{{ $setting->email_kontak }}</a>
                @endif
                @if (!empty($setting?->whatsapp))
                    <a href="{{ $setting->whatsappLink('Halo panitia, saya ingin bertanya tentang lomba.') }}" target="_blank" rel="noopener" class="text-white/80 hover:text-white">WhatsApp Panitia</a>
                @endif
            </div>
        </div>
    </footer>
</body>
</html>
