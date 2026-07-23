@php($lomba = $lomba ?? null)
<div>
    <label class="label-field" for="event_id">Event</label>
    <select id="event_id" name="event_id" class="input-field" required>
        <option value="">Pilih event</option>
        @foreach ($events as $event)
            <option value="{{ $event->id }}" @selected(old('event_id', $lomba?->event_id) == $event->id)>{{ $event->judul }}</option>
        @endforeach
    </select>
    @error('event_id') <p class="mt-1 text-xs text-merah">{{ $message }}</p> @enderror
</div>
<div>
    <label class="label-field" for="nama">Nama Lomba</label>
    <input id="nama" name="nama" type="text" value="{{ old('nama', $lomba?->nama) }}" class="input-field" required>
    @error('nama') <p class="mt-1 text-xs text-merah">{{ $message }}</p> @enderror
</div>
<div>
    <label class="label-field" for="slug">Slug (opsional)</label>
    <input id="slug" name="slug" type="text" value="{{ old('slug', $lomba?->slug) }}" class="input-field">
    @error('slug') <p class="mt-1 text-xs text-merah">{{ $message }}</p> @enderror
</div>
<div>
    <label class="label-field" for="deskripsi">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="4" class="input-field">{{ old('deskripsi', $lomba?->deskripsi) }}</textarea>
</div>
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label class="label-field" for="kuota">Kuota</label>
        <input id="kuota" name="kuota" type="number" min="1" value="{{ old('kuota', $lomba?->kuota ?? 50) }}" class="input-field" required>
    </div>
    <div>
        <label class="label-field" for="gambar">Gambar</label>
        @if ($lomba?->gambar)
            <img src="{{ asset('storage/'.$lomba->gambar) }}" alt="{{ $lomba->nama }}" class="mb-2 h-16 rounded object-cover">
        @endif
        <input id="gambar" name="gambar" type="file" accept="image/*" class="input-field">
    </div>
</div>
<label class="flex items-center gap-2 text-sm text-hijau">
    <input type="checkbox" name="is_open" value="1" @checked(old('is_open', $lomba?->is_open ?? true))>
    Pendaftaran dibuka
</label>
