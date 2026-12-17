<div class="mb-3">
    <label for="nama_role" class="form-label">Nama Role <span class="text-danger">*</span></label>
    <input id="nama_role" type="text" name="nama_role"
           value="{{ old('nama_role', $role->nama_role ?? '') }}"
           class="form-control @error('nama_role') is-invalid @enderror"
           maxlength="255" @readonly(isset($role) && $role->isCore()) required>
    @error('nama_role')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    @if(isset($role) && $role->isCore())
        <div class="form-text">Nama role inti tidak dapat diubah karena berkaitan dengan hak akses sistem.</div>
    @endif
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="1000"
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $role->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
