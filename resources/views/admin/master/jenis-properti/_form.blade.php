<div class="mb-3">
    <label for="nama_jenis" class="form-label">Nama Jenis Properti</label>
    <input id="nama_jenis" type="text" name="nama_jenis"
           class="form-control @error('nama_jenis') is-invalid @enderror"
           value="{{ old('nama_jenis', $properti->nama_jenis ?? '') }}"
           maxlength="100" required>
    @error('nama_jenis')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="4"
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $properti->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

@if(isset($properti))
    <div class="mb-3">
        <label for="is_active" class="form-label">Status</label>
        <select id="is_active" name="is_active" class="form-select">
            <option value="1" @selected(old('is_active', $properti->is_active) == 1)>Aktif</option>
            <option value="0" @selected(old('is_active', $properti->is_active) == 0)>Nonaktif</option>
        </select>
        @error('is_active')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
@endif
