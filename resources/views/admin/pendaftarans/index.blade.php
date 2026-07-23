@extends('layouts.admin')

@section('heading', 'Data Pendaftaran')
@section('subheading', 'Monitor & ubah status peserta')
@section('title', 'Pendaftaran')

@section('content')
    <form method="GET" class="mb-4 flex flex-wrap gap-3 rounded-md border border-hijau/10 bg-white p-4">
        <select name="status" class="input-field max-w-xs">
            <option value="">Semua status</option>
            @foreach (['pending', 'diterima', 'ditolak'] as $status)
                <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
        <select name="lomba_id" class="input-field max-w-xs">
            <option value="">Semua lomba</option>
            @foreach ($lombas as $lomba)
                <option value="{{ $lomba->id }}" @selected(request('lomba_id') == $lomba->id)>{{ $lomba->nama }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn-secondary">Filter</button>
    </form>

    <div class="overflow-hidden rounded-md border border-hijau/10 bg-white">
        <table class="min-w-full text-left text-sm">
            <thead class="bg-krem text-hijau/60">
                <tr>
                    <th class="px-4 py-3 font-medium">Peserta</th>
                    <th class="px-4 py-3 font-medium">Lomba</th>
                    <th class="px-4 py-3 font-medium">HP</th>
                    <th class="px-4 py-3 font-medium">Status</th>
                    <th class="px-4 py-3 font-medium">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pendaftarans as $item)
                    <tr class="border-t border-hijau/5">
                        <td class="px-4 py-3">
                            <div class="font-medium">{{ $item->nama_peserta }}</div>
                            <div class="text-xs text-hijau/50">{{ $item->user->email }}</div>
                        </td>
                        <td class="px-4 py-3">{{ $item->lomba->nama }}</td>
                        <td class="px-4 py-3">{{ $item->no_hp }}</td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.pendaftarans.status', $item) }}" class="flex gap-2">
                                @csrf
                                @method('PATCH')
                                <select name="status" class="input-field !py-1 text-xs" onchange="this.form.submit()">
                                    @foreach (['pending', 'diterima', 'ditolak'] as $status)
                                        <option value="{{ $status }}" @selected($item->status === $status)>{{ ucfirst($status) }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </td>
                        <td class="px-4 py-3">
                            <form method="POST" action="{{ route('admin.pendaftarans.destroy', $item) }}" onsubmit="return confirm('Hapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-ghost !text-merah">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-6 text-hijau/50">Tidak ada data pendaftaran.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $pendaftarans->links() }}</div>
@endsection
