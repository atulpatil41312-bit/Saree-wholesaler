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
            <a class="wm-storefront-location__map" href="{{ $locationMapUrl }}" target="_blank" rel="noopener noreferrer" aria-label="View {{ $shop->name }} showroom location on Google Maps" title="View on Google Maps">
                <svg class="wm-storefront-location__map-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M12 21s7-6.12 7-12A7 7 0 1 0 5 9c0 5.88 7 12 7 12Z"/><circle cx="12" cy="9" r="2.25"/></svg>
                <span>View showroom location</span>
            </a>
        @endif
    </div>
@endif
