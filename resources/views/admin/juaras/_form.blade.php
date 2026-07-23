@php($juara = $juara ?? null)
<div>
    <label class="label-field" for="lomba_id">Lomba</label>
    <select id="lomba_id" name="lomba_id" class="input-field" required>
        <option value="">Pilih lomba</option>
        @foreach ($lombas as $lomba)
            <option value="{{ $lomba->id }}" @selected(old('lomba_id', $juara?->lomba_id) == $lomba->id)>{{ $lomba->nama }}</option>
        @endforeach
    </select>
    @error('lomba_id') <p class="mt-1 text-xs text-merah">{{ $message }}</p> @enderror
</div>
<div>
    <label class="label-field" for="pendaftaran_id">Dari Pendaftaran (opsional)</label>
    <select id="pendaftaran_id" name="pendaftaran_id" class="input-field">
        <option value="">Manual / tanpa tautan</option>
        @foreach ($pendaftarans as $item)
            <option value="{{ $item->id }}" @selected(old('pendaftaran_id', $juara?->pendaftaran_id) == $item->id)>
                {{ $item->nama_peserta }} — {{ $item->lomba->nama }}
            </option>
        @endforeach
    </select>
</div>
<div>
    <label class="label-field" for="nama_juara">Nama Juara</label>
    <input id="nama_juara" name="nama_juara" type="text" value="{{ old('nama_juara', $juara?->nama_juara) }}" class="input-field" required>
    @error('nama_juara') <p class="mt-1 text-xs text-merah">{{ $message }}</p> @enderror
</div>
<div class="grid gap-4 sm:grid-cols-2">
    <div>
        <label class="label-field" for="peringkat">Peringkat</label>
        <input id="peringkat" name="peringkat" type="number" min="1" max="10" value="{{ old('peringkat', $juara?->peringkat ?? 1) }}" class="input-field" required>
    </div>
    <div>
        <label class="label-field" for="keterangan">Keterangan</label>
        <input id="keterangan" name="keterangan" type="text" value="{{ old('keterangan', $juara?->keterangan) }}" class="input-field">
    </div>
</div>
