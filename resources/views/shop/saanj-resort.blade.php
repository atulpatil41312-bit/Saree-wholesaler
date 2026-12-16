@extends('layouts.storefront')

@section('body_class', 'saanj-resort-storefront')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Commissioner:wght@400;500;600&family=Crimson+Pro:ital,wght@0,400;0,500;0,600;1,400&family=Spline+Sans+Mono:wght@400;500&display=swap">
    <link rel="stylesheet" href="{{ asset('templates/saanj-resort/style.css') }}?v=20261129-1">
@endpush

@section('content')
    @php
        $shopUrl = $shop->publicUrl();
        $collectionUrl = ! empty($previewingTemplate) ? route('seller.design.preview', ['template' => $template]) : $shopUrl;
        $saanjFallbackImages = collect(range(1, 8))->map(fn (int $index): string => asset('templates/dress-models/dress-'.str_pad((string) $index, 2, '0', STR_PAD_LEFT).'.jpg'))->all();
        $hasUploadedBanner = filled($shop->banner_path) && Storage::disk('public')->exists($shop->banner_path) && empty($previewingTemplate);
        $heroImage = $hasUploadedBanner ? Storage::url($shop->banner_path) : $saanjFallbackImages[1];
        $showPrices = $shop->settings?->show_prices ?? true;
        $whatsappNumber = preg_replace('/\D/', '', (string) ($shop->whatsapp ?? ''));
        $whatsappUrl = preg_match('/^\d{8,15}$/', $whatsappNumber) === 1 ? 'https://wa.me/'.$whatsappNumber.'?text='.urlencode('Hello, I would like to enquire about '.$shop->name.'. Shop link: '.$shopUrl) : null;
        $shopEmail = filter_var($shop->email ?? null, FILTER_VALIDATE_EMAIL) ? $shop->email : null;
        $saanjCategories = [
            ['name' => 'Sun-Washed Linen', 'styles' => '14 styles', 'description' => 'Enzyme-washed European flax with a soft, lived-in drape from day one.', 'image' => $saanjFallbackImages[2]],
            ['name' => 'Hand-Loomed Cotton', 'styles' => '11 styles', 'description' => 'Featherweight voile and crisp poplin tiers that stay cool in midday heat.', 'image' => $saanjFallbackImages[3]],
            ['name' => 'Relaxed-Fit Kaftans', 'styles' => '9 styles', 'description' => 'Generous kaftans, wrap dresses and fluid tunics cut for effortless movement.', 'image' => $saanjFallbackImages[4]],
        ];
        $travelPieces = [
            ['name' => 'Alora Linen Maxi', 'detail' => 'Bias-cut European linen · Terracotta & Sand', 'price' => '$64.00'],
            ['name' => 'Mira Cotton Dress', 'detail' => 'Hand-loomed cotton voile · Warm White', 'price' => '$58.00'],
            ['name' => 'Kora Indigo Kaftan', 'detail' => 'Indigo-dyed linen · One size', 'price' => '$72.00'],
        ];
        $wholesaleFallback = [
            ['code' => 'SR-104', 'name' => 'Alora Linen Maxi', 'description' => 'Bias-cut European linen in Terracotta and Sand.', 'moq' => 12, 'unit' => 64],
            ['code' => 'SR-209', 'name' => 'Mira Cotton Dress', 'description' => 'Hand-loomed cotton voile in Warm White.', 'moq' => 8, 'unit' => 58],
            ['code' => 'SR-315', 'name' => 'Kora Indigo Kaftan', 'description' => 'Relaxed-fit indigo-dyed linen tunic with wide sleeves.', 'moq' => 10, 'unit' => 72],
        ];
    @endphp

    @if (! empty($previewingTemplate))
        <div class="saanj-preview-bar" role="status"><span>Previewing SAANJ Resort — Light Layers Resortwear</span><a href="{{ route('seller.design') }}">Return to design studio</a></div>
    @endif

    <header class="saanj-header" data-saanj-header>
        <div class="saanj-header__inner">
            <a class="saanj-wordmark" href="{{ $shopUrl }}" aria-label="{{ $shop->name }} home">SAANJ Resort</a>
            <nav class="saanj-nav" aria-label="Primary navigation"><a href="#categories">Categories</a><a href="#travel-edit">Travel edit</a><a href="#color-story">Color stories</a><a href="#for-boutiques">For boutiques</a></nav>
            <div class="saanj-header__actions"><a class="saanj-header-button" href="#for-boutiques">Wholesale</a><button type="button" class="saanj-menu" aria-label="Open menu" aria-expanded="false" data-saanj-menu><span></span><span></span></button></div>
        </div>
        <div class="saanj-mobile-nav" data-saanj-mobile-nav><a href="#categories">Categories</a><a href="#travel-edit">Travel edit</a><a href="#color-story">Color stories</a><a href="#for-boutiques">For boutiques</a></div>
    </header>

    <main id="top">
        <section class="saanj-hero saanj-container">
            <div class="saanj-hero__frame">
                <img class="saanj-hero__image saanj-parallax" src="{{ $heroImage }}" alt="Sun-washed SAANJ Resort dress collection" data-parallax="0.12" fetchpriority="high" onerror="this.onerror=null;this.src='{{ $saanjFallbackImages[1] }}';">
                <div class="saanj-hero__overlay" aria-hidden="true"></div>
                <div class="saanj-hero__content"><div class="saanj-hero__copy saanj-reveal"><span class="saanj-badge">SS26 Resort Collection</span><h1>Light layers. Long afternoons.</h1><p>Sun-washed linen and hand-loomed cotton dresses shaped for coastal mornings, unhurried travel, and warm evenings.</p></div><div class="saanj-hero__actions saanj-reveal"><a class="saanj-button saanj-button--primary" href="#categories">Explore silhouettes</a><a class="saanj-button saanj-button--light" href="#for-boutiques">Boutique wholesale</a></div></div>
            </div>
        </section>

        <section id="categories" class="saanj-section saanj-container">
            <div class="saanj-section-heading saanj-reveal"><div><h2>Natural weaves, shaped by climate</h2><p>Three foundational fabric stories crafted for breathability, easy packing, and quiet movement.</p></div><span class="saanj-label">100% Natural fibers</span></div>
            <div class="saanj-category-grid">
                @foreach ($saanjCategories as $index => $category)
                    @php($liveCategory = $categories->values()->get($index))
                    <a class="saanj-category-card saanj-reveal" href="{{ $liveCategory ? $collectionUrl.'?category='.$liveCategory->id : '#travel-edit' }}"><div class="saanj-category-card__image"><img src="{{ $category['image'] }}" alt="{{ $category['name'] }}" loading="lazy"></div><div class="saanj-category-card__copy"><div><h3>{{ $category['name'] }}</h3><span class="saanj-label">{{ $category['styles'] }}</span></div><p>{{ $category['description'] }}</p></div></a>
                @endforeach
            </div>
        </section>

        <section id="travel-edit" class="saanj-travel"><div class="saanj-linen-texture" aria-hidden="true"></div><div class="saanj-container saanj-travel__inner"><div class="saanj-travel__copy saanj-reveal"><span class="saanj-label saanj-label--olive">The travel edit</span><h2>Four pieces. One carry-on.</h2><p>Designed to fold flat, shake out creases in sea air, and transition from morning market walks to candlelit dinners.</p><div class="saanj-travel__pieces">@foreach ($travelPieces as $piece)<div class="saanj-travel-piece"><div><h3>{{ $piece['name'] }}</h3><p>{{ $piece['detail'] }}</p></div><strong>{{ $piece['price'] }}</strong></div>@endforeach</div></div><div class="saanj-travel__image saanj-reveal saanj-reveal--image"><img class="saanj-parallax" src="{{ $saanjFallbackImages[5] }}" alt="Folded linen resort dresses in terracotta, olive and sand" data-parallax="0.08" loading="lazy"></div></div></section>

        <section id="color-story" class="saanj-section saanj-container saanj-color-story">
            <div class="saanj-color-story__image saanj-reveal saanj-reveal--image"><img src="{{ $saanjFallbackImages[6] }}" alt="Minimalist linen resort dress in natural earth dye" loading="lazy"><div class="saanj-color-story__tint" data-color-tint aria-hidden="true"></div><div class="saanj-color-story__caption"><div><span data-color-code>Dye lot 02 · Terracotta</span><strong data-color-caption>Sun-baked clay pigment on unbleached flax</strong></div><span class="saanj-swatch-dot" data-color-dot aria-hidden="true"></span></div></div>
            <div class="saanj-color-story__copy saanj-reveal"><span class="saanj-label saanj-label--terracotta">Color story selector</span><h2>Pigments drawn from earth &amp; coast</h2><p data-color-description>Select a seasonal dye bath to preview how each mineral tone settles into our woven linen and cotton textiles.</p><div class="saanj-swatches" role="radiogroup" aria-label="Select color story">
                <button type="button" class="saanj-swatch is-active" data-swatch data-label="Dye lot 02 · Terracotta" data-caption="Sun-baked clay pigment on unbleached flax" data-desc="Warm iron-rich terracotta inspired by late-afternoon adobe walls and coastal pottery." data-color="#a85538" aria-checked="true" role="radio"><i></i>Terracotta</button>
                <button type="button" class="saanj-swatch" data-swatch data-label="Dye lot 01 · Sand" data-caption="Raw coastal dune tone with subtle flax fleck" data-desc="Our undyed signature neutral—softened in mineral water for a calm, sun-bleached finish." data-color="#d8cbb8" aria-checked="false" role="radio"><i></i>Sand</button>
                <button type="button" class="saanj-swatch" data-swatch data-label="Dye lot 03 · Olive" data-caption="Botanical leaf green with muted gray undertones" data-desc="Steeped in natural olive-leaf extracts for an understated, grove-shaded green." data-color="#5d6646" aria-checked="false" role="radio"><i></i>Olive</button>
                <button type="button" class="saanj-swatch" data-swatch data-label="Dye lot 04 · Indigo" data-caption="Deep evening vat-dyed coastal blue" data-desc="Twice-dipped botanical indigo that fades gently with every wash and sea breeze." data-color="#2e3b4e" aria-checked="false" role="radio"><i></i>Indigo</button>
                <button type="button" class="saanj-swatch" data-swatch data-label="Dye lot 05 · Warm white" data-caption="Chalky limewash ivory on airy cotton voile" data-desc="Optical-brightener-free warm ivory that catches golden hour without harsh glare." data-color="#faf7f2" aria-checked="false" role="radio"><i></i>Warm white</button>
            </div></div>
        </section>

        <section id="for-boutiques" class="saanj-wholesale"><div class="saanj-container saanj-wholesale__inner">
            <div class="saanj-wholesale__heading saanj-reveal"><span class="saanj-label saanj-label--indigo">For boutiques · wholesale</span><h2>Curated packs for resort stockists</h2><p>Flexible pre-pack ratios, low minimums, and small-batch dyeing for independent boutiques and hotel concept stores.</p></div>
            <div class="saanj-wholesale__actions saanj-reveal"><button type="button" class="saanj-button saanj-button--outline" data-toggle-prices aria-pressed="{{ $showPrices ? 'true' : 'false' }}">{{ $showPrices ? 'Wholesale prices visible' : 'Show wholesale prices' }}</button><button type="button" class="saanj-button saanj-button--indigo" data-download-catalog>Download SS26 catalog</button></div>
            <div class="saanj-catalog-toast" data-catalog-toast role="status" hidden><span>SAANJ Resort SS26 Wholesale Line Sheet is queued for your buyer review.</span><button type="button" data-close-toast>Dismiss</button></div>
            <div class="saanj-wholesale-grid">
                @if ($products->isNotEmpty())
                    @foreach ($products->take(3) as $product)
                        @php($productImage = $product->images->first() ? Storage::url($product->images->first()->path) : $saanjFallbackImages[$loop->index + 1])
                        @php($price = $showPrices && $product->priceInRupees() !== null ? '₹'.number_format($product->priceInRupees(), 2) : 'Price on enquiry')
                        <article class="saanj-wholesale-card saanj-reveal"><div><span class="saanj-label">{{ $product->code }}</span><h3>{{ $product->name }}</h3><span class="saanj-moq">MOQ {{ $product->minimum_order_quantity }} pcs</span></div><p>{{ $product->description ?: 'A resort-ready dress edit with clear wholesale terms.' }}</p><div class="saanj-wholesale-card__footer"><strong data-wholesale-price="{{ $price }}">{{ $price }}</strong><span>{{ $product->pack_size ?: 'Flexible pack' }}</span></div>@include('shop.partials.product-actions', ['shop' => $shop, 'product' => $product])</article>
                    @endforeach
                @else
                    @foreach ($wholesaleFallback as $item)
                        <article class="saanj-wholesale-card saanj-reveal" data-unit-price="{{ $item['unit'] }}"><div><span class="saanj-label">{{ $item['code'] }}</span><h3>{{ $item['name'] }}</h3><span class="saanj-moq">MOQ {{ $item['moq'] }} pcs</span></div><p>{{ $item['description'] }}</p><label class="saanj-pack-select"><span>Pack size</span><select data-pack-size><option value="6">S–L assorted (6 pcs)</option><option value="10">XS–XL full run (10 pcs)</option><option value="12">Boutique core (12 pcs)</option></select></label><div class="saanj-wholesale-card__footer"><div><span>Wholesale unit</span><strong data-wholesale-price>&dollar;{{ number_format($item['unit'], 2) }} / unit</strong></div><div><span>Pack total</span><strong data-pack-total>&dollar;{{ number_format($item['unit'] * 6, 2) }}</strong></div></div></article>
                    @endforeach
                @endif
            </div>
            <div class="saanj-enquiry-card saanj-reveal" id="enquiry"><div><span class="saanj-label saanj-label--terracotta">Partner enquiry</span><h3>Reserve allocation</h3><p>Share your boutique details and preferred delivery window. Our wholesale team replies within one business day.</p></div><form method="post" action="{{ route('enquiries.store', ['type' => $shop->type, 'shop' => $shop]) }}">@csrf<label><span>Boutique name</span><input name="name" value="{{ old('name') }}" autocomplete="organization" placeholder="e.g. Casa Solis Boutique" required></label><label><span>Buyer email</span><input name="email" type="email" value="{{ old('email') }}" autocomplete="email" placeholder="buying@boutique.com"></label><label><span>Preferred delivery date</span><input name="phone" value="{{ old('phone') }}" placeholder="DD/MM/YYYY"></label><label><span>Primary pack interest</span><select name="message"><option>Full Resort Assortment (36 pcs)</option><option>Linen Capsule Pack (12 pcs)</option><option>Travel Edit Trio (18 pcs)</option></select></label><button type="submit" class="saanj-button saanj-button--primary">Send boutique enquiry</button></form></div>
        </div></section>
    </main>

    <footer class="saanj-footer"><div class="saanj-container saanj-footer__inner"><div><a class="saanj-wordmark" href="{{ $shopUrl }}">SAANJ Resort</a><p>{{ $shop->name }} · Small-batch linen &amp; cotton resortwear</p>@include('shop.partials.storefront-location', ['shop' => $shop])</div><nav aria-label="Footer navigation"><a href="#categories">Categories</a><a href="#travel-edit">Travel edit</a><a href="#color-story">Color stories</a><a href="#for-boutiques">For boutiques</a></nav></div><div class="saanj-container saanj-footer__bottom"><span>© {{ now()->year }} {{ $shop->name }}. All rights reserved.</span><span>{{ $templateDetails['label'] ?? 'SAANJ Resort' }}</span><a href="{{ route('market.index') }}">Powered by WholeMarket ↗</a></div></footer>
@endsection

@push('scripts')
    <script>
        (() => {
            const menu = document.querySelector('[data-saanj-menu]');
            const mobileNav = document.querySelector('[data-saanj-mobile-nav]');
            if (menu && mobileNav) {
                menu.addEventListener('click', () => {
                    const open = menu.getAttribute('aria-expanded') === 'true';
                    menu.setAttribute('aria-expanded', String(!open));
                    mobileNav.classList.toggle('is-open', !open);
                });
                mobileNav.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => { menu.setAttribute('aria-expanded', 'false'); mobileNav.classList.remove('is-open'); }));
            }
            const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            const revealTargets = document.querySelectorAll('.saanj-reveal');
            if (!reducedMotion && 'IntersectionObserver' in window) {
                revealTargets.forEach((element) => element.classList.add('is-pending'));
                const observer = new IntersectionObserver((entries) => entries.forEach((entry) => { if (entry.isIntersecting) { entry.target.classList.remove('is-pending'); observer.unobserve(entry.target); } }), { threshold: .12 });
                revealTargets.forEach((element) => observer.observe(element));
            }
            if (!reducedMotion) {
                const parallaxElements = document.querySelectorAll('[data-parallax]');
                let ticking = false;
                const updateParallax = () => {
                    parallaxElements.forEach((element) => {
                        const parent = element.parentElement;
                        if (!parent) return;
                        const speed = Number(element.dataset.parallax || .1);
                        const rect = parent.getBoundingClientRect();
                        const offset = (window.innerHeight / 2 - (rect.top + rect.height / 2)) * speed;
                        element.style.transform = 'translate3d(0, ' + offset + 'px, 0)';
                    });
                    ticking = false;
                };
                window.addEventListener('scroll', () => { if (!ticking) { window.requestAnimationFrame(updateParallax); ticking = true; } }, { passive: true });
                updateParallax();
            }
            const tint = document.querySelector('[data-color-tint]');
            const dot = document.querySelector('[data-color-dot]');
            const code = document.querySelector('[data-color-code]');
            const caption = document.querySelector('[data-color-caption]');
            const description = document.querySelector('[data-color-description]');
            document.querySelectorAll('[data-swatch]').forEach((button) => button.addEventListener('click', () => {
                document.querySelectorAll('[data-swatch]').forEach((item) => { const active = item === button; item.classList.toggle('is-active', active); item.setAttribute('aria-checked', active ? 'true' : 'false'); });
                if (tint) tint.style.backgroundColor = button.dataset.color;
                if (dot) dot.style.backgroundColor = button.dataset.color;
                if (code) code.textContent = button.dataset.label;
                if (caption) caption.textContent = button.dataset.caption;
                if (description) description.textContent = button.dataset.desc;
            }));
            const priceToggle = document.querySelector('[data-toggle-prices]');
            if (priceToggle) priceToggle.addEventListener('click', () => {
                const visible = priceToggle.getAttribute('aria-pressed') !== 'true';
                priceToggle.setAttribute('aria-pressed', visible ? 'true' : 'false');
                priceToggle.textContent = visible ? 'Wholesale prices visible' : 'Show wholesale prices';
                document.querySelectorAll('[data-wholesale-price]').forEach((price) => { if (visible) { price.textContent = price.dataset.visiblePrice || price.textContent; } else { price.dataset.visiblePrice = price.textContent; price.textContent = 'Price on enquiry'; } });
            });
            document.querySelectorAll('[data-pack-size]').forEach((select) => select.addEventListener('change', () => { const card = select.closest('[data-unit-price]'); const total = card?.querySelector('[data-pack-total]'); if (card && total) total.textContent = '$' + (Number(card.dataset.unitPrice) * Number(select.value)).toFixed(2); }));
            const toast = document.querySelector('[data-catalog-toast]');
            document.querySelector('[data-download-catalog]')?.addEventListener('click', () => { if (toast) toast.hidden = false; });
            document.querySelector('[data-close-toast]')?.addEventListener('click', () => { if (toast) toast.hidden = true; });
        })();
    </script>
@endpush
