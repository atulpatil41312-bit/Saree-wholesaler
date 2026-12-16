@extends('layouts.storefront')

@section('body_class', 'ziva-bridal-storefront')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Raleway:wght@300;400;600;700&family=Red+Hat+Mono:wght@400;500&display=swap">
    <link rel="stylesheet" href="{{ asset('templates/ziva-bridal/style.css') }}?v=20261130-4">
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
        $featuredProducts = $products->getCollection()->take(3)->values();
        $productImage = static fn ($product, string $fallback): string => $product?->images?->first() ? Storage::url($product->images->first()->path) : $fallback;
    @endphp

    @if (! empty($previewingTemplate))
        <div class="ziva-preview-bar" role="status"><span>Previewing {{ $templateDetails['label'] }} · <a href="{{ route('seller.design') }}">Return to design studio</a></span></div>
    @endif

    <header class="ziva-header" data-ziva-header>
        <div class="ziva-header__inner">
            <a class="ziva-brand" href="{{ $shopUrl }}" aria-label="{{ $shop->name }} home"><span class="ziva-brand__name">ZIVA</span><span class="ziva-brand__sub">Bridal Atelier · {{ $shop->name }}</span></a>
            <nav class="ziva-nav" aria-label="Primary navigation"><a class="is-active" href="#bridal-couture">Bridal Couture</a><a href="#reception-edit">Reception Edit</a><a href="#bridesmaid-edit">Bridesmaid Edit</a><a href="#custom-order">Custom Order</a><a href="#designer-story">Designer Story</a></nav>
            <div class="ziva-header__actions"><a class="ziva-header-link" href="#catalogue">Featured Gown</a><a class="ziva-button ziva-button--outline" href="#wholesale">Book Salon</a><button type="button" class="ziva-menu" aria-label="Open menu" aria-expanded="false" data-ziva-menu><span></span><span></span></button></div>
        </div>
        <div class="ziva-mobile-nav" data-ziva-mobile-nav><a href="#bridal-couture">Bridal Couture</a><a href="#reception-edit">Reception Edit</a><a href="#bridesmaid-edit">Bridesmaid Edit</a><a href="#custom-order">Custom Order</a><a href="#designer-story">Designer Story</a><a href="#wholesale">Book Salon</a></div>
    </header>

    <main>
        <section id="bridal-couture" class="ziva-hero">
            <div class="ziva-hero__media"><img src="{{ $heroImage }}" alt="{{ $shop->name }} bridal couture collection" fetchpriority="high" onerror="this.onerror=null;this.src='{{ $zivaImages[2] }}';"><div class="ziva-hero__scrim" aria-hidden="true"></div><div class="ziva-hero__grain" aria-hidden="true"></div></div>
            <div class="ziva-container ziva-hero__inner"><div class="ziva-hero__content ziva-reveal"><div class="ziva-kicker"><span>Noir &amp; Champagne Collection</span><i></i></div><h1>Made for the entrance.</h1><p>{{ $shop->description ?: 'Architectural silk mikado, hand-placed lace and luminous evening silhouettes crafted to measure for modern bridal houses and boutique buyers.' }}</p><div class="ziva-rule"></div><div class="ziva-hero__actions"><a class="ziva-button ziva-button--gold" href="#reception-edit">Explore Bridal Couture</a><a class="ziva-button ziva-button--glass" href="#wholesale">Request Private Fitting</a></div><div class="ziva-metrics"><span><b>16–20 WKS</b>Atelier lead time</span><span><b>EU 34–48</b>&amp; Made-to-Measure</span><span><b>COMO SILK</b>Certified textiles</span></div></div></div>
        </section>

        <section id="reception-edit" class="ziva-chapter ziva-container"><div class="ziva-chapter-heading ziva-reveal"><div><span class="ziva-label">Chapter II · Midnight &amp; Second Look</span><h2>The Reception Edit</h2></div><p>Liquid bias-cut charmeuse, pearl-trimmed silk crepe and weightless chiffon capes cut for candlelit toasts and dancing past midnight.</p></div><div class="ziva-reception-grid">
            @if ($featuredProducts->isNotEmpty())
                @php($feature = $featuredProducts->first())
                <a class="ziva-look-card ziva-look-card--featured ziva-reveal" href="{{ $shop->productUrl($feature) }}"><div class="ziva-look-card__image"><img src="{{ $productImage($feature, $zivaImages[4]) }}" alt="{{ $feature->name }}" loading="lazy"></div><div class="ziva-look-card__copy"><div><span class="ziva-label">{{ $feature->code }}</span><h3>{{ $feature->name }}</h3></div><strong>{{ $showPrices && $feature->priceInRupees() !== null ? '₹'.number_format($feature->priceInRupees(), 2) : 'Price on enquiry' }}</strong><p>{{ $feature->description ?: 'Couture occasionwear with hand-finished detail.' }}</p></div></a>
                <div class="ziva-look-stack">
                    @foreach ($featuredProducts->skip(1) as $product)
                        <a class="ziva-look-card ziva-look-card--compact ziva-reveal" href="{{ $shop->productUrl($product) }}"><div class="ziva-look-card__image"><img src="{{ $productImage($product, $zivaImages[$loop->index + 5]) }}" alt="{{ $product->name }}" loading="lazy"></div><div class="ziva-look-card__copy"><span class="ziva-label">LOOK 0{{ $loop->iteration + 1 }}</span><h3>{{ $product->name }}</h3><p>{{ $product->description ?: 'Silk edit · Atelier finish' }}</p><strong>{{ $showPrices && $product->priceInRupees() !== null ? '₹'.number_format($product->priceInRupees(), 2) : 'Enquire' }}</strong></div></a>
                    @endforeach
                </div>
            @else
                <a class="ziva-look-card ziva-look-card--featured ziva-reveal" href="#wholesale"><div class="ziva-look-card__image"><img src="{{ $zivaImages[4] }}" alt="Soleil bias-cut champagne reception gown" loading="lazy"></div><div class="ziva-look-card__copy"><div><span class="ziva-label">LOOK 01</span><h3>Soleil Bias Gown</h3></div><strong>Private viewing</strong><p>Champagne silk charmeuse · Hand-spun metallic gold threadwork</p></div></a>
                <div class="ziva-look-stack"><a class="ziva-look-card ziva-look-card--compact ziva-reveal" href="#wholesale"><div class="ziva-look-card__image"><img src="{{ $zivaImages[5] }}" alt="Noemi pearl-trimmed ivory reception mini" loading="lazy"></div><div class="ziva-look-card__copy"><span class="ziva-label">LOOK 02</span><h3>Noemi Pearl Mini</h3><p>Ivory double crepe · Freshwater pearl cuff</p><strong>Wholesale viewing</strong></div></a><a class="ziva-look-card ziva-look-card--compact ziva-reveal" href="#wholesale"><div class="ziva-look-card__image"><img src="{{ $zivaImages[6] }}" alt="Lyra blush champagne cape gown" loading="lazy"></div><div class="ziva-look-card__copy"><span class="ziva-label">LOOK 03</span><h3>Lyra Cape Gown</h3><p>Blush-champagne chiffon · Detachable cape</p><strong>Wholesale viewing</strong></div></a></div>
            @endif
        </div></section>

        <section id="bridesmaid-edit" class="ziva-chapter ziva-chapter--panel"><div class="ziva-container"><div class="ziva-chapter-heading ziva-reveal"><div><span class="ziva-label ziva-label--rose">Chapter III · Curated Bridal Party</span><h2>The Bridesmaid Edit</h2></div><p>Velvet plum, dusty blush and warm champagne silks tailored from the same couture language as the bridal collection.</p></div><div class="ziva-party-grid">@foreach ([$zivaImages[5], $zivaImages[6], $zivaImages[7]] as $index => $image)<article class="ziva-party-card ziva-reveal"><div><img src="{{ $image }}" alt="{{ ['Camille Draped Blush Gown', 'Margaux Deep Wine Satin Gown', 'Elodie Pleated Champagne Dress'][$index] }}" loading="lazy"></div><header><span class="ziva-label">LOOK 0{{ $index + 1 }}</span><h3>{{ ['Camille Crepe', 'Margaux Satin', 'Elodie Pleated'][$index] }}</h3><strong>{{ ['Dusty blush · Bias cowl back', 'Deep wine · Column silhouette', 'Champagne · Hand-pleated bodice'][$index] }}</strong></header></article>@endforeach</div></div></section>

        <section id="custom-order" class="ziva-chapter"><div class="ziva-container ziva-custom-grid"><div class="ziva-reveal"><span class="ziva-label">Chapter IV · Bespoke Atelier</span><h2>Cut to your exact proportion.</h2><p>Whether refining a neckline, extending a cathedral train or commissioning an original silhouette, every custom order includes dedicated pattern drafting and three private fittings.</p><a class="ziva-button ziva-button--gold" href="#wholesale">Begin Custom Inquiry</a></div><div class="ziva-timeline ziva-reveal"><article><span>01 · WEEKS 1–4</span><h3>Pattern &amp; Cotton Toile</h3><p>Measurement dossier and cotton toile fitting to perfect bodice tension.</p></article><article><span>02 · WEEKS 5–14</span><h3>Silk Cutting &amp; Lace Appliqué</h3><p>Hand-cut in duchess satin, champagne charmeuse and French lace.</p></article><article><span>03 · WEEKS 15–20</span><h3>Final Fittings &amp; Pressing</h3><p>Private salon or virtual fittings concluding with silk-wrapped preservation.</p></article></div></div></section>

        <div class="ziva-container"><div class="ziva-rule"></div></div>
        <section id="designer-story" class="ziva-chapter ziva-chapter--panel"><div class="ziva-container ziva-designer-grid"><div class="ziva-designer-copy ziva-reveal"><span class="ziva-label">Chapter V · The Designer Story</span><blockquote>“A couture gown should never announce its construction—only the stillness and confidence of the woman wearing it.”</blockquote><div class="ziva-rule ziva-rule--short"></div><p>Founded by Ziva Darzi after fifteen years leading Parisian eveningwear workrooms, ZIVA Bridal pairs classical French draping with quiet, transparent client care. Every bolt of silk is woven with intention and every bodice is finished by hand.</p><div class="ziva-signature"><strong>Ziva Darzi</strong><span>— Founder &amp; Creative Director</span></div></div><div class="ziva-designer-image ziva-reveal"><img src="{{ $zivaImages[7] }}" alt="Atelier detail and bridal craftsmanship" loading="lazy"></div></div></section>

        <section id="catalogue" class="ziva-chapter ziva-catalogue-strip"><div class="ziva-container"><div class="ziva-chapter-heading ziva-reveal"><div><span class="ziva-label">Live catalogue · {{ $products->total() }} pieces</span><h2>Made to be remembered.</h2></div><p>Every product, minimum and availability stays connected to your WholeMarket catalogue.</p></div>@if ($featuredProducts->isNotEmpty())<div class="ziva-live-row">@foreach ($featuredProducts as $product)<article class="ziva-live-card ziva-reveal"><a href="{{ $shop->productUrl($product) }}"><img src="{{ $productImage($product, $zivaImages[$loop->index]) }}" alt="{{ $product->name }}" loading="lazy"><div><span class="ziva-label">{{ $product->code }}</span><h3>{{ $product->name }}</h3><p>MOQ {{ $product->minimum_order_quantity }} · {{ $product->pack_size ?: 'Flexible pack' }}</p></div></a>@include('shop.partials.product-actions', ['shop' => $shop, 'product' => $product])</article>@endforeach</div>@else<div class="ziva-empty ziva-reveal"><span class="ziva-label">Catalogue loading</span><h3>Your first bridal edit starts here.</h3><p>Products added in the seller dashboard will appear here automatically.</p></div>@endif</div></section>

        <section id="wholesale" class="ziva-wholesale"><div class="ziva-container ziva-wholesale__inner"><div class="ziva-wholesale__copy ziva-reveal"><span class="ziva-label">Stockists &amp; Bridal Salons</span><h2>Private Wholesale Appointments</h2><p>We partner with select boutiques and bridal houses. Request a private viewing, trunk show date or custom assortment for the upcoming season.</p>@if ($whatsappUrl)<a class="ziva-button ziva-button--gold" href="{{ $whatsappUrl }}" target="_blank" rel="noopener">Talk to the Atelier</a>@endif</div><form class="ziva-wholesale__form ziva-reveal" method="post" action="{{ route('enquiries.store', ['type' => $shop->type, 'shop' => $shop]) }}">@csrf<label><span>Boutique or salon</span><input name="name" value="{{ old('name') }}" autocomplete="organization" placeholder="Maison Lumiere Bridal" required></label><label><span>Buyer email</span><input name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="buying@boutique.com"></label><label><span>Phone</span><input name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="+91 98765 43210"></label><label><span>Appointment brief</span><textarea name="message" rows="3" placeholder="Tell us about your upcoming edit">{{ old('message') }}</textarea></label><button class="ziva-button ziva-button--gold" type="submit">Request Wholesale Viewing</button></form></div></section>
    </main>

    <footer class="ziva-footer"><div class="ziva-container ziva-footer__inner"><div><a class="ziva-footer__brand" href="{{ $shopUrl }}">ZIVA Bridal</a><p>{{ $shop->name }} · {{ $templateDetails['label'] ?? 'Nocturnal Couture Atelier' }}</p>@include('shop.partials.storefront-location', ['shop' => $shop])</div><nav aria-label="Footer navigation"><a href="#bridal-couture">Bridal Couture</a><a href="#reception-edit">Reception Edit</a><a href="#bridesmaid-edit">Bridesmaid Edit</a><a href="#custom-order">Custom Order</a></nav></div><div class="ziva-container ziva-footer__bottom"><span>© {{ now()->year }} {{ $shop->name }}. All rights reserved.</span><a href="{{ route('market.index') }}">Powered by WholeMarket</a></div></footer>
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
