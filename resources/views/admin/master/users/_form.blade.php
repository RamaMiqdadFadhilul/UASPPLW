<div class="mb-3">
    <label for="name" class="form-label">Nama</label>
    <input
        type="text"
        name="name"
        id="name"
        value="{{ old('name', $user->name ?? '') }}"
        class="form-control @error('name') is-invalid @enderror"
        required
    >
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Email</label>
    <input
        type="email"
        name="email"
        id="email"
        value="{{ old('email', $user->email ?? '') }}"
        class="form-control @error('email') is-invalid @enderror"
        required
    >
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="password" class="form-label">
            Password @if (!empty($isEdit)) <small class="text-muted">(Kosongkan jika tidak diubah)</small> @endif
        </label>
        <input
            type="password"
            name="password"
            id="password"
            class="form-control @error('password') is-invalid @enderror"
            {{ empty($isEdit) ? 'required' : '' }}
        >
        @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
        <input
            type="password"
            name="password_confirmation"
            id="password_confirmation"
            class="form-control"
            {{ empty($isEdit) ? 'required' : '' }}
        >
    </div>
</div>

<div class="form-check form-switch mb-4">
    <input type="hidden" name="is_active" value="0">
    <input
        class="form-check-input"
        type="checkbox"
        role="switch"
        id="is_active"
        name="is_active"
        value="1"
        {{ old('is_active', $user->is_active ?? true) ? 'checked' : '' }}
    >
    <label class="form-check-label" for="is_active">Akun Aktif</label>
</div>