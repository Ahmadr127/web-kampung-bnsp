@extends('layouts.admin')

@section('heading', 'Dashboard')
@section('subheading', 'Ringkasan data aplikasi')
@section('title', 'Dashboard')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-md border border-hijau/10 bg-white p-5">
            <p class="text-xs uppercase tracking-wide text-hijau/50">Lomba</p>
            <p class="font-display mt-1 text-4xl text-hijau">{{ $stats['lomba'] }}</p>
        </div>
        <div class="rounded-md border border-hijau/10 bg-white p-5">
            <p class="text-xs uppercase tracking-wide text-hijau/50">Pendaftaran</p>
            <p class="font-display mt-1 text-4xl text-hijau">{{ $stats['pendaftaran'] }}</p>
        </div>
        <div class="rounded-md border border-hijau/10 bg-white p-5">
            <p class="text-xs uppercase tracking-wide text-hijau/50">Pending</p>
            <p class="font-display mt-1 text-4xl text-merah">{{ $stats['pending'] }}</p>
        </div>
        <div class="rounded-md border border-hijau/10 bg-white p-5">
            <p class="text-xs uppercase tracking-wide text-hijau/50">Juara</p>
            <p class="font-display mt-1 text-4xl text-hijau">{{ $stats['juara'] }}</p>
        </div>
    </div>

    <div class="mt-8 overflow-hidden rounded-md border border-hijau/10 bg-white">
        <div class="border-b border-hijau/10 px-5 py-3">
            <h2 class="font-semibold text-hijau">Pendaftaran terbaru</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full text-left text-sm">
                <thead class="bg-krem text-hijau/60">
                    <tr>
                        <th class="px-4 py-3 font-medium">Peserta</th>
                        <th class="px-4 py-3 font-medium">Lomba</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3 font-medium">Waktu</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recent as $item)
                        <tr class="border-t border-hijau/5">
                            <td class="px-4 py-3">{{ $item->nama_peserta }}</td>
                            <td class="px-4 py-3">{{ $item->lomba->nama }}</td>
                            <td class="px-4 py-3 capitalize">{{ $item->status }}</td>
                            <td class="px-4 py-3">{{ $item->created_at->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-hijau/50">Belum ada pendaftaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
