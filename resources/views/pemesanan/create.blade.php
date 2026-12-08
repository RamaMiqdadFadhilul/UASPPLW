@extends('layouts.pemesanan')

@section('title', 'Buat Pemesanan')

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

    <div class="row g-4">

        <div class="col-lg-8">

            {{-- Jenis Properti --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">

                    <h5 class="fw-semibold mb-3">
                        1. Jenis Properti
                    </h5>

                    <select name="jenis_properti_id"
                            id="jenis_properti_id"
                            class="form-select"
                            required>

                        <option value="">
                            Pilih jenis properti
                        </option>

                        @foreach ($jenisProperti as $jenis)
                            <option value="{{ $jenis->id }}"
                                @selected(old('jenis_properti_id') == $jenis->id)>

                                {{ $jenis->nama_jenis }}

                            </option>
                        @endforeach

                    </select>

                </div>
            </div>

            {{-- Pilihan Layanan --}}
            <div class="card shadow-sm mb-4">
                <div class="card-body p-4">

                    <h5 class="fw-semibold mb-3">
                        2. Pilih Layanan
                    </h5>

                    <p class="text-muted small">
                        Kamu dapat memilih beberapa layanan
                        dalam satu pemesanan.
                    </p>

                    <div id="serviceMessage"
                         class="alert alert-info">

                        Pilih jenis properti terlebih dahulu.

                    </div>

                    @foreach ($layanan as $item)

                        @php
                            $properties = $layananJenisProperti
                                ->where('layanan_id', $item->id_layanan)
                                ->pluck('jenis_properti_id')
                                ->implode(',');

                            $checked = old(
                                'layanan.' . $item->id_layanan . '.layanan_id'
                            ) == $item->id_layanan;
                        @endphp

                        <div class="border rounded p-3 mb-3 service-item"
                             data-properties="{{ $properties }}"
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

                    <h5 class="fw-semibold mb-3">
                        3. Lokasi Pengerjaan
                    </h5>

                    <div class="mb-3">

                        <label for="area_layanan_id"
                               class="form-label">
                            Area Layanan
                        </label>

                        <select name="area_layanan_id"
                                id="area_layanan_id"
                                class="form-select"
                                required>

                            <option value="">
                                Pilih area layanan
                            </option>

                            @foreach ($areaLayanan as $area)

                                <option value="{{ $area->id }}"
                                    @selected(old('area_layanan_id') == $area->id)>

                                    {{ $area->nama_area }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <div>

                        <label for="alamat_pengerjaan"
                               class="form-label">
                            Alamat Lengkap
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
                        4. Jadwal Pengerjaan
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

                            <label for="jam_mulai"
                                   class="form-label">
                                Jam Mulai
                            </label>

                            <input type="time"
                                   name="jam_mulai"
                                   id="jam_mulai"
                                   class="form-control"
                                   value="{{ old('jam_mulai') }}"
                                   required>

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

        const property = document.getElementById('jenis_properti_id');
        const serviceItems = document.querySelectorAll('.service-item');

        const totalServices = document.getElementById('totalServices');
        const totalDuration = document.getElementById('totalDuration');
        const totalPrice = document.getElementById('totalPrice');

        const summaryItems = document.getElementById('summaryItems');
        const submitBooking = document.getElementById('submitBooking');
        const serviceMessage = document.getElementById('serviceMessage');
        const bookingWarning = document.getElementById('bookingWarning');

        const currency = new Intl.NumberFormat('id-ID', {
            style: 'currency',
            currency: 'IDR'
        });

        function updateServices() {

            let available = 0;

            serviceItems.forEach(function (item) {

                const supportedProperties =
                    item.dataset.properties.split(',');

                const checkbox =
                    item.querySelector('.service-check');

                const quantity =
                    item.querySelector('.service-qty');

                const compatible =
                    property.value !== '' &&
                    supportedProperties.includes(property.value);

                item.hidden = !compatible;
                checkbox.disabled = !compatible;

                if (!compatible) {
                    checkbox.checked = false;
                } else {
                    available++;
                }

                quantity.disabled =
                    !compatible || !checkbox.checked;

            });

            if (property.value === '') {

                serviceMessage.hidden = false;
                serviceMessage.textContent =
                    'Pilih jenis properti terlebih dahulu.';

            } else if (available === 0) {

                serviceMessage.hidden = false;
                serviceMessage.textContent =
                    'Belum ada layanan untuk jenis properti ini.';

            } else {

                serviceMessage.hidden = true;

            }

            calculateTotal();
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

                quantity.disabled =
                    checkbox.disabled || !checkbox.checked;

                if (checkbox.disabled || !checkbox.checked) {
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

        property.addEventListener('change', updateServices);

        serviceItems.forEach(function (item) {

            item.querySelector('.service-check')
                .addEventListener('change', calculateTotal);

            item.querySelector('.service-qty')
                .addEventListener('input', calculateTotal);

        });

        updateServices();

    });
</script>
@endpush