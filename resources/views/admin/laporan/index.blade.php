@extends('layouts.app')

@section('title', $title)

@section('content')

<p class="text-muted">{{ $description }}</p>

<div class="row g-3 mb-4">
    @foreach ($summary as $label => $value)
        <div class="col-md-6 col-xl-3">
            <div class="card h-100">
                <div class="card-body">
                    <i class="bi bi-bar-chart-fill text-primary fs-3"></i>

                    <p class="text-muted mt-2 mb-1">
                        {{ $label }}
                    </p>

                    <h4 class="fw-bold">{{ $value }}</h4>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title">Filter Laporan</h5>
    </div>

    <div class="card-body">

        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="GET" action="{{ route($routeName) }}">
            <div class="row g-3">

                <div class="col-md-3">
                    <label class="form-label">Tanggal Awal</label>
                    <input type="date"
                           name="tanggal_awal"
                           class="form-control"
                           value="{{ $filters['tanggal_awal'] }}"
                           required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tanggal Akhir</label>
                    <input type="date"
                           name="tanggal_akhir"
                           class="form-control"
                           value="{{ $filters['tanggal_akhir'] }}"
                           required>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>

                        @foreach ($statusOptions as $status)
                            <option value="{{ $status }}"
                                @selected(($filters['status'] ?? '') === $status)>
                                {{ $status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label">Pencarian</label>
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Cari data..."
                           value="{{ $filters['search'] ?? '' }}">
                </div>

                <div class="col-12">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel"></i> Terapkan Filter
                    </button>

                    <a href="{{ route($routeName) }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>

    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="card-title">{{ $title }}</h5>

        <small class="text-muted">
            Periode {{ $filters['tanggal_awal'] }}
            sampai {{ $filters['tanggal_akhir'] }}
        </small>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No.</th>

                        @foreach ($columns as $label)
                            <th>{{ $label }}</th>
                        @endforeach
                    </tr>
                </thead>

                <tbody>
                    @forelse ($rows as $row)

                        <tr>
                            <td>
                                {{ $rows->firstItem() + $loop->index }}
                            </td>

                            @foreach ($columns as $field => $label)
                                <td>
                                    @if (in_array($field, $moneyColumns))
                                        Rp {{ number_format($row->$field ?? 0, 2, ',', '.') }}
                                    @else
                                        {{ $row->$field ?? '-' }}
                                    @endif
                                </td>
                            @endforeach

                        </tr>

                    @empty

                        <tr>
                            <td colspan="{{ count($columns) + 1 }}"
                                class="text-center text-muted py-4">
                                Tidak ada data pada periode ini.
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $rows->links('pagination::bootstrap-5') }}
        </div>

    </div>
</div>

@endsection