@extends('layouts.pemesanan')

@section('title', 'Buat Pemesanan')

@push('styles')
<style>
    .time-picker-wrapper {
        position: relative;
    }

    .time-picker-dropdown {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        z-index: 1050;
        background: #fff;
        border: 1px solid #dee2e6;
        border-radius: 0.65rem;
        padding: 10px;
        box-shadow: 0 0.5rem 1.25rem rgba(0, 0, 0, 0.12);
    }

    .time-scroll-box {
        height: 145px;
        overflow-y: auto;
        scroll-snap-type: y mandatory;
        border: 1px solid #e9ecef;
        border-radius: 0.5rem;
        background: #fff;
        padding: 4px 0;
    }

    .time-scroll-item {
        scroll-snap-align: center;
        padding: 6px 10px;
        text-align: center;
        font-size: 0.9rem;
        font-weight: 500;
        cursor: pointer;
        border-radius: 0.375rem;
        margin: 2px 6px;
        user-select: none;
    }

    .time-scroll-item:hover {
        background-color: #f1f5f9;
    }

    .time-scroll-item.active {
        background-color: #0d6efd;
        color: #fff;
        font-weight: 700;
    }
</style>
@endpush

@section('pemesanan-content')

<h2 class="fw-bold mb-1">Buat Pemesanan</h2>

<p class="text-muted mb-4">
    Pilih layanan sesuai kebutuhan properti kamu.
</p>

@if ($errors->any())
    <div class="alert alert-danger">
        <strong>Pemesanan belum dapat diproses.</strong>

        <ul class="mb-0 mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<noscript>
    <div class="alert alert-warning">
        Aktifkan JavaScript untuk menggunakan form pemesanan.
    </div>
</noscript>

<form action="{{ route('pemesanan.store') }}"
      method="POST"
      id="bookingForm">

    @csrf

    @php
        $defaultAlamat = isset($alamatList)
            ? ($alamatList->firstWhere('is_default', true) ?? $alamatList->first())
            : null;
        $initialPropertyId = old('jenis_properti_id')
            ?? ($defaultAlamat->jenis_properti_id ?? optional($jenisProperti->first())->id);
    @endphp
    <input type="hidden"
           name="jenis_properti_id"
           id="jenis_properti_id"
           value="{{ $initialPropertyId }}">

    <div class="row g-4">

        <div class="col-lg-8">

            {{-- Pilihan Layanan --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">

                    <h5 class="fw-semibold mb-3">
                        1. Pilih Layanan
                    </h5>

                    <p class="text-muted small">
                        Kamu dapat memilih beberapa layanan
                        dalam satu pemesanan.
                    </p>

                    @if ($layanan->isEmpty())
                        <div class="alert alert-info">
                            Belum ada layanan aktif tersedia.
                        </div>
                    @endif

                    @foreach ($layanan as $item)

                        @php
                            $checked = old(
                                'layanan.' . $item->id_layanan . '.layanan_id'
                            ) == $item->id_layanan;
                        @endphp

                        <div class="border rounded p-3 mb-3 service-item"
                             data-property-ids='@json($item->jenis_properti_ids)'
                             data-price="{{ $item->harga_satuan }}"
                             data-duration="{{ $item->estimasi_durasi }}">

                            <div class="form-check">

                                <input type="checkbox"
                                       class="form-check-input service-check"
                                       id="service_{{ $item->id_layanan }}"
                                       name="layanan[{{ $item->id_layanan }}][layanan_id]"
                                       value="{{ $item->id_layanan }}"
                                       @checked($checked)>

                                <label class="form-check-label fw-semibold"
                                       for="service_{{ $item->id_layanan }}">

                                    {{ $item->nama_layanan }}

                                </label>

                            </div>

                            <p class="text-muted small mt-2 mb-2">
                                {{ $item->deskripsi }}
                            </p>

                            <div class="row align-items-center g-3">

                                <div class="col-md-8">

                                    <span class="text-primary fw-bold">

                                        Rp{{ number_format($item->harga_satuan, 2, ',', '.') }}

                                    </span>

                                    / {{ $item->satuan_harga }}

                                    <div class="text-muted small">
                                        <i class="bi bi-clock"></i>

                                        {{ $item->estimasi_durasi }}
                                        menit
                                    </div>

                                </div>

                                <div class="col-md-4">

                                    <label class="form-label small"
                                           for="qty_{{ $item->id_layanan }}">
                                        Kuantitas
                                    </label>

                                    <input type="number"
                                           id="qty_{{ $item->id_layanan }}"
                                           class="form-control service-qty"
                                           name="layanan[{{ $item->id_layanan }}][kuantitas]"
                                           value="{{ old('layanan.' . $item->id_layanan . '.kuantitas', 1) }}"
                                           min="1"
                                           max="100"
                                           @disabled(!$checked)>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>
            </div>

            {{-- Lokasi Pengerjaan --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-semibold mb-0">
                            2. Lokasi Pengerjaan
                        </h5>
                        <a href="{{ route('user.setting', ['tab' => 'alamat']) }}"
                           class="small text-decoration-none">
                            <i class="bi bi-geo-alt me-1"></i>Kelola / Tambah Alamat
                        </a>
                    </div>

                    @if (isset($alamatList) && $alamatList->isNotEmpty())
                        <div class="mb-3">
                            <label class="form-label small text-secondary d-block mb-2">
                                Pilih Alamat Tersimpan
                            </label>

                            <div class="d-flex flex-column gap-2">
                                @foreach ($alamatList as $alamat)
                                    @php
                                        $isCheckedAlamat = old('alamat_pelanggan_id')
                                            ? (string) old('alamat_pelanggan_id') === (string) $alamat->id
                                            : (old('alamat_pengerjaan') === null && !empty($alamat->is_default));
                                    @endphp
                                    <label class="border rounded p-3 d-flex align-items-start gap-3 bg-light-subtle" style="cursor: pointer;">
                                        <input type="radio"
                                               name="alamat_pelanggan_id"
                                               value="{{ $alamat->id }}"
                                               class="form-check-input mt-1 saved-address-radio"
                                               data-address="{{ $alamat->alamat_lengkap }}"
                                               data-property="{{ $alamat->jenis_properti_id ?? '' }}"
                                               @checked($isCheckedAlamat)>
                                        <div class="flex-grow-1">
                                            <div class="d-flex align-items-center gap-2 mb-1">
                                                <span class="fw-semibold small">
                                                    {{ $alamat->label_tampil ?? $alamat->label_alamat }}
                                                </span>
                                                @if (!empty($alamat->is_default))
                                                    <span class="badge bg-primary-subtle text-primary">Utama</span>
                                                @endif
                                            </div>
                                            <div class="small text-secondary">{{ $alamat->alamat_lengkap }}</div>
                                            @if (!empty($alamat->nama_penerima) || !empty($alamat->no_hp) || !empty($alamat->kecamatan))
                                                <div class="small text-muted mt-1">
                                                    @if (!empty($alamat->nama_penerima))
                                                        <span>{{ $alamat->nama_penerima }}</span>
                                                    @endif
                                                    @if (!empty($alamat->no_hp))
                                                        <span class="ms-2">{{ $alamat->no_hp }}</span>
                                                    @endif
                                                    @if (!empty($alamat->kecamatan))
                                                        <span class="ms-2">{{ $alamat->kecamatan }}</span>
                                                    @endif
                                                </div>
                                            @endif
                                            @if (!empty($alamat->catatan))
                                                <div class="small text-secondary fst-italic mt-1">
                                                    Catatan: {{ $alamat->catatan }}
                                                </div>
                                            @endif
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @else
                        <div class="alert alert-light border small mb-3">
                            Belum ada alamat tersimpan. Anda tetap bisa mengisi alamat di bawah atau menambahkannya di
                            <a href="{{ route('user.setting', ['tab' => 'alamat']) }}">Pengaturan Alamat</a>.
                        </div>
                    @endif

                    <div>

                        <label for="alamat_pengerjaan"
                               class="form-label">
                            Alamat Lengkap Pengerjaan
                        </label>

                        <textarea name="alamat_pengerjaan"
                                  id="alamat_pengerjaan"
                                  class="form-control"
                                  rows="3"
                                  maxlength="1000"
                                  required>{{ old('alamat_pengerjaan') }}</textarea>

                    </div>

                </div>
            </div>

            {{-- Jadwal Pengerjaan --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">

                    <h5 class="fw-semibold mb-3">
                        3. Jadwal Pengerjaan
                    </h5>

                    <div class="row g-3">

                        <div class="col-md-6">

                            <label for="tanggal_jadwal"
                                   class="form-label">
                                Tanggal
                            </label>

                            <input type="date"
                                   name="tanggal_jadwal"
                                   id="tanggal_jadwal"
                                   class="form-control"
                                   min="{{ now()->toDateString() }}"
                                   value="{{ old('tanggal_jadwal') }}"
                                   required>

                        </div>

                        <div class="col-md-6">

                            @php
                                $oldTime = (string) old('jam_mulai', '');
                                $oldHour = preg_match('/^\d{2}:\d{2}/', $oldTime) ? substr($oldTime, 0, 2) : '08';
                                $oldMinute = preg_match('/^\d{2}:\d{2}/', $oldTime) ? substr($oldTime, 3, 2) : '00';
                                if (!in_array($oldMinute, ['00', '15', '30', '45'], true)) {
                                    $oldMinute = '00';
                                }
                            @endphp

                            <label for="jamMulaiTrigger" class="form-label">
                                Jam Mulai
                            </label>

                            <input type="hidden"
                                   name="jam_mulai"
                                   id="jam_mulai"
                                   value="{{ $oldHour }}:{{ $oldMinute }}"
                                   required>

                            <div class="time-picker-wrapper" id="timePickerWrapper">
                                <button type="button"
                                        id="jamMulaiTrigger"
                                        class="form-select text-start d-flex justify-content-between align-items-center"
                                        aria-expanded="false"
                                        aria-controls="timePickerDropdown">
                                    <span id="jamMulaiDisplay">{{ $oldHour }}:{{ $oldMinute }}</span>
                                </button>

                                <div id="timePickerDropdown" class="time-picker-dropdown d-none">
                                    <div class="row g-2">
                                        <div class="col-6">
                                            <div class="small text-muted text-center mb-1">Jam</div>
                                            <div id="scrollHourList" class="time-scroll-box" role="listbox" aria-label="Pilih jam mulai">
                                                @for ($h = 00; $h <= 23; $h++)
                                                    @php $hh = str_pad((string) $h, 2, '0', STR_PAD_LEFT); @endphp
                                                    <div class="time-scroll-item {{ $oldHour === $hh ? 'active' : '' }}"
                                                         data-value="{{ $hh }}"
                                                         role="option"
                                                         aria-selected="{{ $oldHour === $hh ? 'true' : 'false' }}">
                                                        {{ $hh }}
                                                    </div>
                                                @endfor
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="small text-muted text-center mb-1">Menit</div>
                                            <div id="scrollMinuteList" class="time-scroll-box" role="listbox" aria-label="Pilih menit mulai">
                                                @foreach (['00', '15', '30', '45'] as $mm)
                                                    <div class="time-scroll-item {{ $oldMinute === $mm ? 'active' : '' }}"
                                                         data-value="{{ $mm }}"
                                                         role="option"
                                                         aria-selected="{{ $oldMinute === $mm ? 'true' : 'false' }}">
                                                        {{ $mm }}
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                                        <small class="text-muted">Menit: 00, 15, 30, 45</small>
                                        <button type="button" id="closeTimePickerBtn" class="btn btn-sm btn-primary py-0 px-2">
                                            Pilih
                                        </button>
                                    </div>
                                </div>
                            </div>

                        </div>

                    </div>

                    <div class="mt-3">

                        <label for="catatan_pelanggan"
                               class="form-label">
                            Catatan Tambahan (Opsional)
                        </label>

                        <textarea name="catatan_pelanggan"
                                  id="catatan_pelanggan"
                                  class="form-control"
                                  rows="3"
                                  maxlength="1000"
                                  placeholder="Informasi tambahan untuk petugas">{{ old('catatan_pelanggan') }}</textarea>

                    </div>

                </div>
            </div>

        </div>

        {{-- Ringkasan Pemesanan --}}
        <div class="col-lg-4">

            <div class="card shadow-sm booking-summary">
                <div class="card-body p-4">

                    <h5 class="fw-bold mb-4">
                        Ringkasan Pemesanan
                    </h5>

                    <div id="summaryItems"
                         class="mb-3">

                        <p class="text-muted">
                            Belum ada layanan dipilih.
                        </p>

                    </div>

                    <hr>

                    <div class="d-flex justify-content-between mb-3">

                        <span>Jumlah Layanan</span>

                        <strong id="totalServices">0</strong>

                    </div>

                    <div class="d-flex justify-content-between mb-3">

                        <span>Estimasi Durasi</span>

                        <strong id="totalDuration">0 menit</strong>

                    </div>

                    <hr>

                    <p class="text-muted mb-1">
                        Total Tagihan
                    </p>

                    <h3 class="fw-bold text-primary"
                        id="totalPrice">

                        Rp0

                    </h3>

                    <p class="text-muted small">
                        Pemesanan akan diperiksa oleh admin
                        sebelum proses pembayaran.
                    </p>

                    <div id="bookingWarning"
                         class="text-danger small mb-2">
                    </div>

                    <button type="submit"
                            id="submitBooking"
                            class="btn btn-primary w-100"
                            disabled>

                        <i class="bi bi-check-circle me-1"></i>
                        Konfirmasi Pemesanan

                    </button>

                </div>
            </div>

        </div>

    </div>

</form>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const serviceItems = document.querySelectorAll('.service-item');

        const totalServices = document.getElementById('totalServices');
        const totalDuration = document.getElementById('totalDuration');
        const totalPrice = document.getElementById('totalPrice');

        const summaryItems = document.getElementById('summaryItems');
        const submitBooking = document.getElementById('submitBooking');
        const bookingWarning = document.getElementById('bookingWarning');

        const addressRadios = document.querySelectorAll('.saved-address-radio');
        const addressTextarea = document.getElementById('alamat_pengerjaan');
        const propertyInput = document.getElementById('jenis_properti_id');

        const pickerWrapper = document.getElementById('timePickerWrapper');
        const triggerBtn = document.getElementById('jamMulaiTrigger');
        const dropdownEl = document.getElementById('timePickerDropdown');
        const closePickerBtn = document.getElementById('closeTimePickerBtn');

        const hourList = document.getElementById('scrollHourList');
        const minuteList = document.getElementById('scrollMinuteList');
        const hiddenTimeInput = document.getElementById('jam_mulai');
        const displaySpan = document.getElementById('jamMulaiDisplay');

        let selectedHour = '{{ $oldHour }}';
        let selectedMinute = '{{ $oldMinute }}';

        function updateTimeValue() {
            const formatted = `${selectedHour}:${selectedMinute}`;
            if (hiddenTimeInput) hiddenTimeInput.value = formatted;
            if (displaySpan) displaySpan.textContent = formatted;
        }

        function scrollActiveToCenter(container) {
            if (!container) return;
            const activeEl = container.querySelector('.time-scroll-item.active');
            if (activeEl) {
                activeEl.scrollIntoView({ block: 'center', behavior: 'auto' });
            }
        }

        function openPicker() {
            if (!dropdownEl || !triggerBtn) return;
            dropdownEl.classList.remove('d-none');
            triggerBtn.setAttribute('aria-expanded', 'true');
            scrollActiveToCenter(hourList);
            scrollActiveToCenter(minuteList);
        }

        function closePicker() {
            if (!dropdownEl || !triggerBtn) return;
            dropdownEl.classList.add('d-none');
            triggerBtn.setAttribute('aria-expanded', 'false');
        }

        if (triggerBtn) {
            triggerBtn.addEventListener('click', function (e) {
                e.preventDefault();
                const isOpen = dropdownEl && !dropdownEl.classList.contains('d-none');
                if (isOpen) {
                    closePicker();
                } else {
                    openPicker();
                }
            });
        }

        if (closePickerBtn) {
            closePickerBtn.addEventListener('click', closePicker);
        }

        document.addEventListener('click', function (e) {
            if (pickerWrapper && !pickerWrapper.contains(e.target)) {
                closePicker();
            }
        });

        function bindScrollPicker(container, onSelect) {
            if (!container) return;
            const items = Array.from(container.querySelectorAll('.time-scroll-item'));

            items.forEach(item => {
                item.addEventListener('click', function () {
                    items.forEach(el => {
                        const isMatch = el === this;
                        el.classList.toggle('active', isMatch);
                        el.setAttribute('aria-selected', isMatch ? 'true' : 'false');
                    });
                    onSelect(this.dataset.value);
                    updateTimeValue();
                    this.scrollIntoView({ block: 'nearest', behavior: 'smooth' });
                });
            });
        }

        bindScrollPicker(hourList, val => { selectedHour = val; });
        bindScrollPicker(minuteList, val => { selectedMinute = val; });
        updateTimeValue();

        const currency = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR'
        });

        function filterServicesByProperty() {
            const propertyId = Number(propertyInput ? propertyInput.value : 0);
            let visibleCount = 0;

            serviceItems.forEach(function (item) {
                const allowedPropertyIds = JSON.parse(item.dataset.propertyIds || '[]');
                const compatible = propertyId > 0 && allowedPropertyIds.includes(propertyId);
                const checkbox = item.querySelector('.service-check');
                const quantity = item.querySelector('.service-qty');

                item.classList.toggle('d-none', !compatible);
                checkbox.disabled = !compatible;
                if (!compatible) {
                    checkbox.checked = false;
                    quantity.disabled = true;
                }
                if (compatible) visibleCount++;
            });

            let emptyState = document.getElementById('noCompatibleServices');
            if (!emptyState) {
                emptyState = document.createElement('div');
                emptyState.id = 'noCompatibleServices';
                emptyState.className = 'alert alert-warning';
                emptyState.textContent = 'Belum ada layanan yang tersedia untuk jenis properti ini. Silakan pilih alamat atau jenis properti lain.';
                const container = document.querySelector('.service-item')?.parentElement;
                if (container) container.append(emptyState);
            }
            if (emptyState) emptyState.classList.toggle('d-none', visibleCount > 0);

            calculateTotal();
        }

        function applySavedAddress(radio) {
            if (!radio) {
                return;
            }

            if (addressTextarea && radio.dataset.address) {
                addressTextarea.value = radio.dataset.address;
            }

            if (propertyInput) {
                propertyInput.value = radio.dataset.property || '';
            }
            filterServicesByProperty();
        }

        addressRadios.forEach(function (radio) {
            radio.addEventListener('change', function () {
                if (this.checked) {
                    applySavedAddress(this);
                }
            });
        });

        if (addressTextarea && addressTextarea.value.trim() === '') {
            const checkedRadio = Array.from(addressRadios).find(r => r.checked);
            if (checkedRadio) {
                applySavedAddress(checkedRadio);
            }
        }

        function calculateTotal() {

            let count = 0;
            let price = 0;
            let duration = 0;
            let invalidQuantity = false;

            summaryItems.replaceChildren();

            serviceItems.forEach(function (item) {

                const checkbox =
                    item.querySelector('.service-check');

                const quantity =
                    item.querySelector('.service-qty');

                quantity.disabled = !checkbox.checked;

                if (!checkbox.checked) {
                    return;
                }

                const qty = Number(quantity.value);

                if (!Number.isInteger(qty) ||
                    qty < 1 ||
                    qty > 100) {

                    invalidQuantity = true;
                    return;
                }

                const servicePrice = Number(item.dataset.price);
                const serviceDuration = Number(item.dataset.duration);

                const subtotal = servicePrice * qty;

                count++;
                price += subtotal;
                duration += serviceDuration * qty;

                const serviceName = item
                    .querySelector('.form-check-label')
                    .textContent.trim();

                const row = document.createElement('div');

                row.className = 'd-flex justify-content-between gap-2 mb-2 small';

                const name = document.createElement('span');
                name.textContent = serviceName + ' × ' + qty;

                const amount = document.createElement('strong');
                amount.textContent = currency.format(subtotal);

                row.append(name, amount);
                summaryItems.append(row);

            });

            if (count === 0) {

                const message = document.createElement('p');

                message.className = 'text-muted small';
                message.textContent = 'Belum ada layanan dipilih.';

                summaryItems.append(message);

            }

            const hours = Math.floor(duration / 60);
            const minutes = duration % 60;

            totalServices.textContent = count;

            totalDuration.textContent =
                hours + ' jam ' + minutes + ' menit';

            totalPrice.textContent = currency.format(price);

            bookingWarning.textContent = '';

            if (invalidQuantity) {

                bookingWarning.textContent =
                    'Kuantitas harus berupa bilangan bulat antara 1 dan 100.';

            } else if (count > 20) {

                bookingWarning.textContent =
                    'Maksimal 20 jenis layanan dalam satu pemesanan.';

            } else if (duration > 43200) {

                bookingWarning.textContent =
                    'Estimasi durasi maksimal 30 hari.';

            }

            submitBooking.disabled =
                count === 0 ||
                count > 20 ||
                duration > 43200 ||
                invalidQuantity;
        }

        serviceItems.forEach(function (item) {

            item.querySelector('.service-check')
                .addEventListener('change', calculateTotal);

            item.querySelector('.service-qty')
                .addEventListener('input', calculateTotal);

        });

        filterServicesByProperty();
        calculateTotal();

    });
</script>
@endpush