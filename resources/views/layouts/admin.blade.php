<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') — Panel Admin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=bebas-neue:400|source-sans-3:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-krem">
    <div class="flex min-h-screen">
        <aside class="hidden w-64 shrink-0 bg-hijau text-white md:flex md:flex-col">
            <div class="border-b border-white/10 px-5 py-5">
                <p class="font-display text-2xl leading-none">Admin Panel</p>
                <p class="mt-1 text-xs text-white/60">{{ auth()->user()->name }}</p>
            </div>
            <nav class="flex-1 space-y-1 p-3">
                <a href="{{ route('admin.dashboard') }}" class="admin-sidebar-link {{ request()->routeIs('admin.dashboard') ? 'admin-sidebar-link-active' : '' }}">Dashboard</a>
                <a href="{{ route('admin.settings.edit') }}" class="admin-sidebar-link {{ request()->routeIs('admin.settings.*') ? 'admin-sidebar-link-active' : '' }}">Konten Publik</a>
                <a href="{{ route('admin.events.index') }}" class="admin-sidebar-link {{ request()->routeIs('admin.events.*') ? 'admin-sidebar-link-active' : '' }}">Event</a>
                <a href="{{ route('admin.lombas.index') }}" class="admin-sidebar-link {{ request()->routeIs('admin.lombas.*') ? 'admin-sidebar-link-active' : '' }}">Lomba</a>
                <a href="{{ route('admin.pendaftarans.index') }}" class="admin-sidebar-link {{ request()->routeIs('admin.pendaftarans.*') ? 'admin-sidebar-link-active' : '' }}">Pendaftaran</a>
                <a href="{{ route('admin.juaras.index') }}" class="admin-sidebar-link {{ request()->routeIs('admin.juaras.*') ? 'admin-sidebar-link-active' : '' }}">Juara & Sertifikat</a>
                <a href="{{ route('home') }}" class="admin-sidebar-link">Lihat Website</a>
            </nav>
            <div class="border-t border-white/10 p-3">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="admin-sidebar-link w-full text-left">Keluar</button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex items-center justify-between border-b border-hijau/10 bg-white/80 px-4 py-3 backdrop-blur md:px-6">
                <div>
                    <h1 class="font-display text-2xl text-hijau">@yield('heading', 'Dashboard')</h1>
                    <p class="text-xs text-hijau/50">@yield('subheading', 'Kelola data lomba kampung')</p>
                </div>
                <a href="{{ route('home') }}" class="btn-secondary text-xs md:hidden">Website</a>
            </header>

            @if (session('success') || session('error'))
                <div class="space-y-2 px-4 pt-4 md:px-6">
                    @if (session('success'))
                        <div class="flash-success">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="flash-error">{{ session('error') }}</div>
                    @endif
                </div>
            @endif

            <div class="flex-1 p-4 md:p-6">
                @yield('content')
            </div>
        </div>
    </div>
</body>
</html>
