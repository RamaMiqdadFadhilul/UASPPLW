@if (!empty($href))
    <a href="{{ $href }}" class="text-decoration-none d-block h-100">
@endif

<div class="card h-100 mb-0">
    <div class="card-body px-4 py-4-5">
        <div class="row align-items-center">
            @if (!empty($icon))
                <div class="col-4 col-lg-12 col-xl-4 col-xxl-4 d-flex justify-content-start">
                    <div class="stats-icon {{ $color ?? 'purple' }} mb-2">
                        <i class="bi {{ $icon }}"></i>
                    </div>
                </div>
            @endif

            <div class="{{ !empty($icon) ? 'col-8 col-lg-12 col-xl-8 col-xxl-8' : 'col-12' }}">
                <h6 class="text-muted font-semibold mb-1">{{ $title }}</h6>
                <h5 class="font-extrabold mb-0">{{ $value }}</h5>
            </div>
        </div>
    </div>
</div>

@if (!empty($href))
    </a>
@endif