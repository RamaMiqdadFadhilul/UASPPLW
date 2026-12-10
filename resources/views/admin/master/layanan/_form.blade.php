<div class="mb-3">
    <label class="form-label">Kategori</label>
    <select name="id_kategori" class="form-select @error('id_kategori') is-invalid @enderror">
        <option value="">-- Pilih kategori --</option>
        @foreach ($daftarKategori as $k)
            <option value="{{ $k->id_kategori }}"
                {{ (string) old('id_kategori', $layanan->id_kategori ?? '') === (string) $k->id_kategori ? 'selected' : '' }}>
                {{ $k->nama_kategori }}{{ $k->is_active ? '' : ' (nonaktif)' }}
            </option>
        @endforeach
    </select>
    @error('id_kategori') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Nama Layanan</label>
    <input type="text" name="nama_layanan"
           value="{{ old('nama_layanan', $layanan->nama_layanan ?? '') }}"
           class="form-control @error('nama_layanan') is-invalid @enderror">
    @error('nama_layanan') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" rows="3"
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $layanan->deskripsi ?? '') }}</textarea>
    @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label class="form-label">Harga Satuan (Rp)</label>
        <input type="number" step="0.01" min="0" name="harga_satuan"
               value="{{ old('harga_satuan', $layanan->harga_satuan ?? '') }}"
               class="form-control @error('harga_satuan') is-invalid @enderror">
        @error('harga_satuan') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Satuan Harga</label>
        <select name="satuan_harga" class="form-select @error('satuan_harga') is-invalid @enderror">
            <option value="">-- Pilih satuan --</option>
            @foreach (\App\Models\Layanan::SATUAN_HARGA as $satuan)
                <option value="{{ $satuan }}"
                    {{ old('satuan_harga', $layanan->satuan_harga ?? '') === $satuan ? 'selected' : '' }}>
                    {{ $satuan }}
                </option>
            @endforeach
        </select>
        @error('satuan_harga') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label class="form-label">Estimasi Durasi (menit)</label>
        <input type="number" min="1" name="estimasi_durasi"
               value="{{ old('estimasi_durasi', $layanan->estimasi_durasi ?? '') }}"
               class="form-control @error('estimasi_durasi') is-invalid @enderror">
        @error('estimasi_durasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label for="gambar" class="form-label">Gambar Layanan</label>
    <input type="file"
           id="gambar"
           name="gambar"
           accept="image/jpeg,image/png,image/webp"
           class="form-control @error('gambar') is-invalid @enderror">
    <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
    @error('gambar') <div class="invalid-feedback">{{ $message }}</div> @enderror

    @if (!empty($layanan->gambar ?? null))
        @php
            $rawGambar = trim((string) $layanan->gambar);
            $previewUrl = str_starts_with($rawGambar, 'http://') || str_starts_with($rawGambar, 'https://')
                ? $rawGambar
                : asset('storage/' . ltrim($rawGambar, '/'));
        @endphp
        <div class="mt-2">
            <div class="small text-muted mb-1">Gambar saat ini:</div>
            <img src="{{ $previewUrl }}"
                 alt="Gambar {{ $layanan->nama_layanan ?? 'Layanan' }}"
                 class="img-thumbnail object-fit-cover"
                 style="width: 140px; height: 90px;">
        </div>
    @endif
</div>

<div class="mb-3">
    <label class="form-label d-block">Jenis Properti yang Didukung</label>
    @php
        $selectedJpIds = collect(
            old('jenis_properti_ids', $selectedJenisPropertiIds ?? [])
        )->map(fn ($v) => (int) $v)->all();
    @endphp

    @if (!empty($jenisPropertiList) && count($jenisPropertiList) > 0)
        <div class="d-flex flex-wrap gap-4">
            @foreach ($jenisPropertiList as $jp)
                <div class="form-check">
                    <input type="checkbox"
                           class="form-check-input"
                           id="jp_{{ $jp->id }}"
                           name="jenis_properti_ids[]"
                           value="{{ $jp->id }}"
                           @checked(in_array((int) $jp->id, $selectedJpIds, true))>
                    <label class="form-check-label text-capitalize" for="jp_{{ $jp->id }}">
                        {{ $jp->nama_jenis }}
                    </label>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-muted small">
            Belum ada data jenis properti tersedia.
        </div>
    @endif

    @error('jenis_properti_ids')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
    @error('jenis_properti_ids.*')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>

<div class="form-check mb-3">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" class="form-check-input" id="is_active" name="is_active" value="1"
           {{ old('is_active', $layanan->is_active ?? true) ? 'checked' : '' }}>
    <label class="form-check-label" for="is_active">Aktif</label>
</div>