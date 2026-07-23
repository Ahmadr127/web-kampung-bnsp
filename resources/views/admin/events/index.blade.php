@extends('layouts.admin')

@section('heading', 'Event')
@section('subheading', 'Kelola event 17 Agustus')
@section('title', 'Event')

@section('content')
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.events.create') }}" class="btn-primary">Tambah Event</a>
    </div>

    <div class="overflow-hidden rounded-md border border-hijau/10 bg-white">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-krem text-hijau/60">
                <tr>
                    <th class="px-4 py-3 font-medium">Judul</th>
                    <th class="px-4 py-3 font-medium">Tanggal</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($events as $event)
                    <tr class="border-t border-hijau/5">
                        <td class="px-4 py-3">{{ $event->judul }}</td>
                        <td class="px-4 py-3">{{ $event->tanggal->format('d/m/Y') }}</td>
                        <td class="px-4 py-3">{{ $event->is_aktif ? 'Aktif' : 'Nonaktif' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.events.edit', $event) }}" class="btn-secondary !px-3 !py-1.5 text-xs">Edit</a>
                                <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Hapus event ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-ghost !text-merah">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $events->links() }}</div>
@endsection
