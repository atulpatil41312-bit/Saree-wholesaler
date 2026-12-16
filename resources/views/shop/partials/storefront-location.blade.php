@php
    $locationAddress = collect([$shop->shop_number ?? null, $shop->address ?? null])
        ->filter(fn ($value): bool => filled($value))
        ->implode(', ');
    $locationMapUrl = filter_var($shop->google_maps_url ?? null, FILTER_VALIDATE_URL) ?: null;
    $locationMapScheme = $locationMapUrl ? strtolower((string) parse_url($locationMapUrl, PHP_URL_SCHEME)) : null;
    $locationMapUrl = $locationMapUrl && in_array($locationMapScheme, ['http', 'https'], true)
        ? $locationMapUrl
        : null;
@endphp

@if ($locationAddress || $shop->opening_hours || $locationMapUrl)
    <div class="wm-storefront-location" aria-label="Shop location">
        @if ($locationAddress)
            <p class="wm-storefront-location__item wm-storefront-location__address">
                <span class="wm-storefront-location__icon" aria-hidden="true">⌖</span>
                <span><strong>Visit us</strong>{{ $locationAddress }}</span>
            </p>
        @endif
        @if ($shop->opening_hours)
            <p class="wm-storefront-location__item"><strong>Hours</strong>{{ $shop->opening_hours }}</p>
        @endif
        @if ($locationMapUrl)
            <a class="wm-storefront-location__map" href="{{ $locationMapUrl }}" target="_blank" rel="noopener noreferrer">
                <span aria-hidden="true">↗</span> Open in Google Maps
            </a>
        @endif
    </div>
@endif
