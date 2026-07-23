@extends('layouts.admin')

@section('heading', 'Lomba')
@section('subheading', 'CRUD data lomba')
@section('title', 'Lomba')

@section('content')
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.lombas.create') }}" class="btn-primary">Tambah Lomba</a>
    </div>

    <div class="overflow-hidden rounded-md border border-hijau/10 bg-white">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-krem text-hijau/60">
                <tr>
                    <th class="px-4 py-3 font-medium">Nama</th>
                    <th class="px-4 py-3 font-medium">Event</th>
                    <th class="px-4 py-3 font-medium">Kuota</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($lombas as $lomba)
                    <tr class="border-t border-hijau/5">
                        <td class="px-4 py-3">{{ $lomba->nama }}</td>
                        <td class="px-4 py-3">{{ $lomba->event?->judul }}</td>
                        <td class="px-4 py-3">{{ $lomba->kuota }}</td>
                        <td class="px-4 py-3">{{ $lomba->is_open ? 'Dibuka' : 'Ditutup' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.lombas.edit', $lomba) }}" class="btn-secondary !px-3 !py-1.5 text-xs">Edit</a>
                                <form method="POST" action="{{ route('admin.lombas.destroy', $lomba) }}" onsubmit="return confirm('Hapus lomba ini?')">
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
    <div class="mt-4">{{ $lombas->links() }}</div>
@endsection
