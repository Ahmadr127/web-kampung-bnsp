@extends('layouts.admin')

@section('heading', 'Konten Publik')
@section('subheading', 'Data yang tampil di landing page')
@section('title', 'Konten Publik')

@section('content')
    <form method="POST" action="{{ route('admin.settings.update') }}" enctype="multipart/form-data" class="max-w-3xl space-y-4 rounded-md border border-hijau/10 bg-white p-6">
        @csrf
        @method('PUT')

        <div>
            <label class="label-field" for="nama_kampung">Nama Kampung</label>
            <input id="nama_kampung" name="nama_kampung" type="text" value="{{ old('nama_kampung', $setting->nama_kampung) }}" class="input-field" required>
            @error('nama_kampung') <p class="mt-1 text-xs text-merah">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="label-field" for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" rows="4" class="input-field">{{ old('deskripsi', $setting->deskripsi) }}</textarea>
        </div>

        <div>
            <label class="label-field" for="alamat">Alamat</label>
            <input id="alamat" name="alamat" type="text" value="{{ old('alamat', $setting->alamat) }}" class="input-field">
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label-field" for="whatsapp">WhatsApp (62...)</label>
                <input id="whatsapp" name="whatsapp" type="text" value="{{ old('whatsapp', $setting->whatsapp) }}" class="input-field">
            </div>
            <div>
                <label class="label-field" for="email_kontak">Email Kontak</label>
                <input id="email_kontak" name="email_kontak" type="email" value="{{ old('email_kontak', $setting->email_kontak) }}" class="input-field">
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            <div>
                <label class="label-field" for="logo">Logo</label>
                @if ($setting->logo)
                    <img src="{{ asset('storage/'.$setting->logo) }}" alt="Logo" class="mb-2 h-16 rounded object-contain">
                @endif
                <input id="logo" name="logo" type="file" accept="image/*" class="input-field">
            </div>
            <div>
                <label class="label-field" for="banner">Banner</label>
                @if ($setting->banner)
                    <img src="{{ asset('storage/'.$setting->banner) }}" alt="Banner" class="mb-2 h-16 w-full rounded object-cover">
                @endif
                <input id="banner" name="banner" type="file" accept="image/*" class="input-field">
            </div>
        </div>

        <button type="submit" class="btn-primary">Simpan Perubahan</button>
    </form>
@endsection
