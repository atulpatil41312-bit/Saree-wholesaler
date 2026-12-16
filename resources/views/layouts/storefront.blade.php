@php
    $isPublicStorefront = isset($shop) && (request()->routeIs('shops.*') || request()->routeIs('retailer.shops.*') || request()->routeIs('seller.design.preview'));
    $isStorefrontPage = $isPublicStorefront;
    $bodyClass = trim(implode(' ', array_filter([
        $isStorefrontPage ? 'wm-storefront-page' : null,
        trim($__env->yieldContent('body_class')),
    ])));
    $fallbackSlides = [
        asset('storefront/saree.jpg'),
        asset('storefront/saree0.jpg'),
        asset('storefront/saree1.jpg'),
        asset('storefront/saree2.jpg'),
    ];

    // Keep the metadata used by social link previews in one place. WhatsApp,
    // Facebook and iMessage read Open Graph tags from the initial HTML; they
    // do not execute the storefront JavaScript before building a preview.
    $shareTitle = trim((string) ($title ?? (isset($shop) ? $shop->name.' | WholeMarket' : 'WholeMarket')));
    $shareDescription = trim((string) (
        isset($shop) && filled($shop->seo_description)
            ? $shop->seo_description
            : (isset($shop) && filled($shop->description)
                ? $shop->description
                : 'Discover verified wholesale sarees, dresses and direct seller catalogues on WholeMarket.')
    ));
    $publicStorageUrl = static fn (string $path): string => url(\Illuminate\Support\Facades\Storage::disk('public')->url($path));
    $shareLogo = asset('storefront/wholemarket-mark.svg');
    $shareImage = asset('storefront/marketplace-janki.jpg');

    if (isset($shop)) {
        if (filled($shop->logo_path) && \Illuminate\Support\Facades\Storage::disk('public')->exists($shop->logo_path)) {
            $shareLogo = $publicStorageUrl($shop->logo_path);
        }

        if (filled($shop->banner_path) && \Illuminate\Support\Facades\Storage::disk('public')->exists($shop->banner_path)) {
            $shareImage = $publicStorageUrl($shop->banner_path);
        } elseif (isset($templateDetails['asset_path'], $templateDetails['hero_image'])) {
            $templateHero = public_path($templateDetails['asset_path'].'/'.$templateDetails['hero_image']);
            if (is_file($templateHero)) {
                $shareImage = asset($templateDetails['asset_path'].'/'.$templateDetails['hero_image']);
            }
        }
    }

    if (isset($product) && $product->relationLoaded('images') && $product->images->first()) {
        $productImage = $product->images->first();
        if (\Illuminate\Support\Facades\Storage::disk('public')->exists($productImage->path)) {
            $shareImage = $publicStorageUrl($productImage->path);
        }
    }

    $shareImageAlt = isset($shop) ? $shop->name.' wholesale catalogue' : 'WholeMarket wholesale marketplace';
@endphp
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="theme-color" content="#7b293e"><meta name="description" content="{{ $shareDescription }}"><link rel="canonical" href="{{ request()->url() }}"><meta property="og:type" content="website"><meta property="og:url" content="{{ request()->url() }}"><meta property="og:site_name" content="WholeMarket"><meta property="og:title" content="{{ $shareTitle }}"><meta property="og:description" content="{{ $shareDescription }}"><meta property="og:image" content="{{ $shareImage }}"><meta property="og:image:secure_url" content="{{ $shareImage }}"><meta property="og:image:alt" content="{{ $shareImageAlt }}"><meta property="og:logo" content="{{ $shareLogo }}"><meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="{{ $shareTitle }}"><meta name="twitter:description" content="{{ $shareDescription }}"><meta name="twitter:image" content="{{ $shareImage }}"><title>{{ $shareTitle }}</title><link rel="icon" href="{{ $shareLogo }}"><link rel="apple-touch-icon" href="{{ asset('storefront/icon-192.png') }}"><link rel="manifest" href="/manifest.webmanifest"><link rel="preconnect" href="https://fonts.bunny.net"><link rel="stylesheet" href="https://fonts.bunny.net/css?family=jura:300,500"><link rel="stylesheet" href="{{ asset('storefront/style.css') }}">@stack('styles')<link rel="stylesheet" href="{{ asset('storefront/hero-overrides.css') }}"><link rel="stylesheet" href="{{ asset('storefront/contact-icons.css') }}"><link rel="stylesheet" href="{{ asset('storefront/storefront-footer.css') }}"><link rel="stylesheet" href="{{ asset('storefront/storefront-location.css') }}"><link rel="stylesheet" href="{{ asset('storefront/premium-overrides.css') }}"><link rel="stylesheet" href="{{ asset('storefront/hover-effects.css') }}"><link rel="stylesheet" href="{{ asset('storefront/expanding-gallery.css') }}"><link rel="stylesheet" href="{{ asset('storefront/saree-category-nav.css') }}">@if($isStorefrontPage)<link rel="stylesheet" href="{{ asset('storefront/modern-overrides.css') }}?v={{ sha1_file(public_path('storefront/modern-overrides.css')) }}"><link rel="stylesheet" href="{{ asset('storefront/readability-overrides.css') }}?v={{ sha1_file(public_path('storefront/readability-overrides.css')) }}">@endif</head><body class="{{ $bodyClass }}">@yield('content')@if($isPublicStorefront) @include('shop.partials.whatsapp-float', ['shop' => $shop]) @endif<script>if('serviceWorker'in navigator){navigator.serviceWorker.register('{{ asset('sw.js') }}?v=5')}</script>@if($isStorefrontPage)<script>window.WM_FALLBACK_SLIDES = {{ Illuminate\Support\Js::from($fallbackSlides) }};</script><script src="{{ asset('storefront/modern-enhancements.js') }}?v={{ sha1_file(public_path('storefront/modern-enhancements.js')) }}" defer></script>@endif @stack('scripts')</body></html>
