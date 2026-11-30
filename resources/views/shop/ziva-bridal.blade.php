@extends('layouts.storefront')

@section('body_class', 'ziva-bridal-storefront')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Raleway:wght@400;500;600;700&family=Red+Hat+Mono:wght@400;500&display=swap">
    <link rel="stylesheet" href="{{ asset('templates/ziva-bridal/style.css') }}?v=20261130-1">
@endpush

@section('content')
    @php
        $shopUrl = $shop->publicUrl();
        $collectionUrl = ! empty($previewingTemplate) ? route('seller.design.preview', ['template' => $template]) : $shopUrl;
        $zivaImages = collect(range(1, 8))->map(fn (int $index): string => asset('templates/dress-models/dress-'.str_pad((string) $index, 2, '0', STR_PAD_LEFT).'.jpg'))->all();
        $hasUploadedBanner = filled($shop->banner_path) && Storage::disk('public')->exists($shop->banner_path) && empty($previewingTemplate);
        $heroImage = $hasUploadedBanner ? Storage::url($shop->banner_path) : $zivaImages[2];
        $showPrices = $shop->settings?->show_prices ?? true;
        $whatsappNumber = preg_replace('/\D/', '', (string) ($shop->whatsapp ?? ''));
        $whatsappUrl = preg_match('/^\d{8,15}$/', $whatsappNumber) === 1 ? 'https://wa.me/'.$whatsappNumber.'?text='.urlencode('Hello, I would like to enquire about '.$shop->name.'. Shop link: '.$shopUrl) : null;
        $shopEmail = filter_var($shop->email ?? null, FILTER_VALIDATE_EMAIL) ? $shop->email : null;
        $zivaCollections = [
            ['name' => 'Bridal Couture', 'detail' => 'Made-to-measure silhouettes', 'image' => $zivaImages[2], 'anchor' => 'bridal-couture'],
            ['name' => 'Reception Edit', 'detail' => 'Silk after-dark pieces', 'image' => $zivaImages[4], 'anchor' => 'reception-edit'],
            ['name' => 'Bridesmaid Edit', 'detail' => 'Curated party colour', 'image' => $zivaImages[6], 'anchor' => 'bridesmaid-edit'],
        ];
    @endphp

    @if (! empty($previewingTemplate))
        <div class="ziva-preview-bar" role="status"><span>Previewing {{ $templateDetails['label'] }} · <a href="{{ route('seller.design') }}">Return to design studio</a></span></div>
    @endif

    <header class="ziva-header" data-ziva-header>
        <div class="ziva-header__inner">
            <a class="ziva-brand" href="{{ $shopUrl }}" aria-label="{{ $shop->name }} home"><span class="ziva-brand__name">{{ $shop->name }}</span><span class="ziva-brand__sub">ZIVA BRIDAL COUTURE · WHOLESALE EDIT</span></a>
            <nav class="ziva-nav" aria-label="Primary navigation"><a href="#bridal-couture">Bridal couture</a><a href="#reception-edit">Reception edit</a><a href="#bridesmaid-edit">Bridesmaid edit</a><a href="#custom-order">Custom order</a></nav>
            <div class="ziva-header__actions"><a class="ziva-header-link" href="#catalogue">Catalogue</a><a class="ziva-button ziva-button--outline" href="#enquiry">Book salon</a><button type="button" class="ziva-menu" aria-label="Open menu" aria-expanded="false" data-ziva-menu><span></span><span></span></button></div>
        </div>
        <div class="ziva-mobile-nav" data-ziva-mobile-nav><a href="#bridal-couture">Bridal couture</a><a href="#reception-edit">Reception edit</a><a href="#bridesmaid-edit">Bridesmaid edit</a><a href="#custom-order">Custom order</a><a href="#enquiry">Book salon</a></div>
    </header>

    <main>
        <section id="bridal-couture" class="ziva-hero ziva-container">
            <div class="ziva-hero__media"><img src="{{ $heroImage }}" alt="{{ $shop->name }} bridal couture collection" fetchpriority="high" onerror="this.onerror=null;this.src='{{ $zivaImages[2] }}';"><div class="ziva-hero__scrim" aria-hidden="true"></div><div class="ziva-hero__grain" aria-hidden="true"></div></div>
            <div class="ziva-hero__content ziva-reveal"><div class="ziva-kicker"><span>{{ $templateDetails['badge'] ?? 'ZIVA BRIDAL COUTURE' }}</span><i></i></div><h1>{{ $templateDetails['hero_heading'] ?? 'Made for' }}<br><em>{{ $templateDetails['hero_emphasis'] ?? 'the entrance.' }}</em></h1><p>{{ $shop->description ?: 'Architectural silk, hand-finished detail and luminous occasionwear crafted for modern bridal houses and boutique buyers.' }}</p><div class="ziva-hero__actions"><a class="ziva-button ziva-button--gold" href="#catalogue">Explore the collection <span aria-hidden="true">↗</span></a><a class="ziva-button ziva-button--glass" href="#enquiry">Request private fitting</a></div><div class="ziva-metrics"><span><b>16–20</b> weeks atelier lead time</span><span><b>EU 34–48</b> made-to-measure</span><span><b>100%</b> couture finish</span></div></div>
        </section>

        <section class="ziva-section ziva-container" id="collections"><div class="ziva-section-heading ziva-reveal"><div><span class="ziva-label">Chapter II · The edit</span><h2>Silhouettes with a point of view.</h2></div><p>Discover bridal, reception and bridesmaid pieces designed to share one quiet, considered language.</p></div><div class="ziva-collection-grid">@foreach ($zivaCollections as $collection)<a class="ziva-collection-card ziva-reveal" href="#{{ $collection['anchor'] }}"><div class="ziva-collection-card__image"><img src="{{ $collection['image'] }}" alt="{{ $collection['name'] }}" loading="lazy"></div><div class="ziva-collection-card__copy"><span class="ziva-label">{{ $collection['detail'] }}</span><h3>{{ $collection['name'] }}</h3><span aria-hidden="true">↗</span></div></a>@endforeach</div></section>

        <section id="reception-edit" class="ziva-story"><div class="ziva-container ziva-story__inner"><div class="ziva-story__copy ziva-reveal"><span class="ziva-label ziva-label--gold">Chapter III · Midnight &amp; second look</span><h2>The Reception Edit</h2><p>Liquid bias-cut satin, pearl-trimmed crepe and weightless chiffon capes for candlelit toasts and dancing past midnight.</p><a class="ziva-button ziva-button--gold" href="#catalogue">View reception looks <span aria-hidden="true">↗</span></a><div class="ziva-look-list"><span><b>01</b> Soleil bias gown</span><span><b>02</b> Noemi pearl mini</span><span><b>03</b> Lyra cape gown</span></div></div><div class="ziva-story__image ziva-reveal"><img src="{{ $zivaImages[4] }}" alt="Reception edit evening gown" loading="lazy"><span>Silk after dark · ZIVA-BC-014</span></div></div></section>

        <section id="bridesmaid-edit" class="ziva-section ziva-container"><div class="ziva-section-heading ziva-reveal"><div><span class="ziva-label">Chapter IV · Curated bridal party</span><h2>Colour, cut, considered.</h2></div><p>Velvet plum, dusty blush and warm champagne edited for a bridal party that feels entirely its own.</p></div><div class="ziva-party-grid">@foreach ([$zivaImages[5], $zivaImages[6], $zivaImages[7]] as $index => $image)<article class="ziva-party-card ziva-reveal"><div><img src="{{ $image }}" alt="Bridesmaid look {{ $index + 1 }}" loading="lazy"></div><span class="ziva-label">LOOK 0{{ $index + 1 }}</span><h3>{{ ['Camille Crepe', 'Margaux Satin', 'Elodie Pleated'][$index] }}</h3><p>{{ ['Dusty blush · Bias cowl back', 'Deep wine · Column silhouette', 'Champagne · Hand-pleated bodice'][$index] }}</p></article>@endforeach</div></section>

        <section id="custom-order" class="ziva-custom"><div class="ziva-container ziva-custom__inner"><div class="ziva-reveal"><span class="ziva-label ziva-label--gold">Chapter V · Bespoke atelier</span><h2>Cut to your exact proportion.</h2><p>Share your preferred silhouettes, colour story and delivery window. We will shape the right edit for your boutique.</p><a class="ziva-button ziva-button--dark" href="#enquiry">Begin custom enquiry <span aria-hidden="true">↗</span></a></div><div class="ziva-timeline ziva-reveal"><article><b>01 · DISCOVERY</b><h3>Style dossier</h3><p>Share measurements, moodboards and the occasion calendar.</p></article><article><b>02 · DEVELOPMENT</b><h3>Silk &amp; handwork</h3><p>Confirm fabric, trim, pack ratios and made-to-measure notes.</p></article><article><b>03 · DELIVERY</b><h3>Final fittings</h3><p>Receive a considered edit with clear wholesale terms.</p></article></div></div></section>

        <section class="ziva-catalogue ziva-container" id="catalogue"><div class="ziva-section-heading ziva-reveal"><div><span class="ziva-label">Live catalogue · {{ $products->total() }} pieces</span><h2>Ready for your next window.</h2></div><p>Products, availability, pricing and minimums stay connected to your WholeMarket catalogue.</p></div><div class="ziva-product-grid">@forelse ($products->take(6) as $product)<article class="ziva-product-card ziva-reveal"><a href="{{ route($shop->isRetailer() ? 'retailer.shops.products.show' : 'shops.products.show', [$shop, $product]) }}"><div class="ziva-product-card__image">@if ($product->images->first())<img src="{{ Storage::url($product->images->first()->path) }}" alt="{{ $product->name }}" loading="lazy">@else<img src="{{ $zivaImages[$loop->index % count($zivaImages)] }}" alt="{{ $product->name }}" loading="lazy">@endif><span>{{ $product->code }}</span></div><div class="ziva-product-card__copy"><h3>{{ $product->name }}</h3><p>{{ $product->description ?: 'Couture occasionwear with a considered finish.' }}</p><div><strong>{{ $showPrices && $product->priceInRupees() !== null ? '₹'.number_format($product->priceInRupees(), 2) : 'Price on enquiry' }}</strong><span>MOQ {{ $product->minimum_order_quantity }}</span></div></div></a>@include('shop.partials.product-actions', ['shop' => $shop, 'product' => $product])</article>@empty<div class="ziva-empty"><span class="ziva-label">Catalogue loading</span><h3>Your first bridal edit starts here.</h3><p>Products added in the seller dashboard will appear in this collection automatically.</p></div>@endforelse</div></section>

        <section class="ziva-enquiry" id="enquiry"><div class="ziva-container ziva-enquiry__inner"><div class="ziva-enquiry__copy ziva-reveal"><span class="ziva-label ziva-label--gold">Stockists &amp; bridal salons</span><h2>Private wholesale appointments.</h2><p>Request a showroom viewing, trunk show or custom assortment for your next season.</p>@if ($whatsappUrl)<a class="ziva-button ziva-button--gold" href="{{ $whatsappUrl }}" target="_blank" rel="noopener">Talk to the atelier ↗</a>@endif</div><form class="ziva-enquiry__form ziva-reveal" method="post" action="{{ route('enquiries.store', ['type' => $shop->type, 'shop' => $shop]) }}">@csrf<label><span>Boutique name</span><input name="name" value="{{ old('name') }}" autocomplete="organization" placeholder="Maison Lumiere Bridal" required></label><label><span>Buyer email</span><input name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="buying@boutique.com"></label><label><span>Phone</span><input name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="+91 98765 43210"></label><label><span>Enquiry</span><textarea name="message" rows="3" placeholder="Tell us about your upcoming edit">{{ old('message') }}</textarea></label><button class="ziva-button ziva-button--gold" type="submit">Request wholesale viewing <span aria-hidden="true">↗</span></button></form></div></section>
    </main>

    <footer class="ziva-footer"><div class="ziva-container ziva-footer__inner"><div><a class="ziva-footer__brand" href="{{ $shopUrl }}">{{ $shop->name }}</a><p>{{ $templateDetails['label'] ?? 'ZIVA Bridal Couture' }} · Direct seller enquiries</p></div><nav aria-label="Footer navigation"><a href="#collections">Collections</a><a href="#catalogue">Catalogue</a><a href="#custom-order">Custom order</a><a href="#enquiry">Contact atelier</a></nav></div><div class="ziva-container ziva-footer__bottom"><span>© {{ now()->year }} {{ $shop->name }}. All rights reserved.</span><a href="{{ route('market.index') }}">Powered by WholeMarket ↗</a></div></footer>
@endsection

@push('scripts')
    <script>
        (() => {
            const menu = document.querySelector('[data-ziva-menu]');
            const mobileNav = document.querySelector('[data-ziva-mobile-nav]');
            if (menu && mobileNav) {
                menu.addEventListener('click', () => {
                    const open = menu.getAttribute('aria-expanded') === 'true';
                    menu.setAttribute('aria-expanded', String(!open));
                    mobileNav.classList.toggle('is-open', !open);
                });
                mobileNav.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => { menu.setAttribute('aria-expanded', 'false'); mobileNav.classList.remove('is-open'); }));
            }
            const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const revealTargets = document.querySelectorAll('.ziva-reveal');
            if (!reducedMotion && 'IntersectionObserver' in window) {
                revealTargets.forEach((element) => element.classList.add('is-pending'));
                const observer = new IntersectionObserver((entries) => entries.forEach((entry) => { if (entry.isIntersecting) { entry.target.classList.remove('is-pending'); observer.unobserve(entry.target); } }), { threshold: .12 });
                revealTargets.forEach((element) => observer.observe(element));
            }
        })();
    </script>
@endpush
