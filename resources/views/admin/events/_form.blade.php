@php($event = $event ?? null)
<div>
    <label class="label-field" for="judul">Judul</label>
    <input id="judul" name="judul" type="text" value="{{ old('judul', $event?->judul) }}" class="input-field" required>
    @error('judul') <p class="mt-1 text-xs text-merah">{{ $message }}</p> @enderror
</div>
<div>
    <label class="label-field" for="tanggal">Tanggal</label>
    <input id="tanggal" name="tanggal" type="date" value="{{ old('tanggal', optional($event?->tanggal)->format('Y-m-d')) }}" class="input-field" required>
    @error('tanggal') <p class="mt-1 text-xs text-merah">{{ $message }}</p> @enderror
</div>
<div>
    <label class="label-field" for="deskripsi">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="4" class="input-field">{{ old('deskripsi', $event?->deskripsi) }}</textarea>
</div>
<label class="flex items-center gap-2 text-sm text-hijau">
    <input type="checkbox" name="is_aktif" value="1" @checked(old('is_aktif', $event?->is_aktif ?? true))>
    Jadikan event aktif (landing page)
</label>
