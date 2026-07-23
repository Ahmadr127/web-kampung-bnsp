@extends('layouts.admin')

@section('heading', 'Juara Lomba')
@section('subheading', 'CRUD juara & export PDF sertifikat')
@section('title', 'Juara')

@section('content')
    <div class="mb-4 flex justify-end">
        <a href="{{ route('admin.juaras.create') }}" class="btn-primary">Tambah Juara</a>
    </div>

    <div class="overflow-hidden rounded-md border border-hijau/10 bg-white">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-krem text-hijau/60">
                <tr>
                    <th class="px-4 py-3 font-medium">Juara</th>
                    <th class="px-4 py-3 font-medium">Lomba</th>
                    <th class="px-4 py-3 font-medium">Peringkat</th>
                    <th class="px-4 py-3 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($juaras as $juara)
                    <tr class="border-t border-hijau/5">
                        <td class="px-4 py-3">{{ $juara->nama_juara }}</td>
                        <td class="px-4 py-3">{{ $juara->lomba->nama }}</td>
                        <td class="px-4 py-3">{{ $juara->labelPeringkat() }}</td>
                        <td class="px-4 py-3">
                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('admin.juaras.sertifikat', $juara) }}" class="btn-primary !px-3 !py-1.5 text-xs">PDF Sertifikat</a>
                                <a href="{{ route('admin.juaras.edit', $juara) }}" class="btn-secondary !px-3 !py-1.5 text-xs">Edit</a>
                                <form method="POST" action="{{ route('admin.juaras.destroy', $juara) }}" onsubmit="return confirm('Hapus juara ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-ghost !text-merah">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-hijau/50">Belum ada data juara.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $juaras->links() }}</div>
@endsection
