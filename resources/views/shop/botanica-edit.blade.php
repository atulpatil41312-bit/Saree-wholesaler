@extends('layouts.storefront')

@section('body_class', 'botanica-edit-storefront')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Playfair:ital,opsz,wght@0,5..1200,400..700;1,5..1200,400..700&family=Poppins:wght@400;500;600&family=Red+Hat+Mono:wght@400;500&display=swap">
    <link rel="stylesheet" href="{{ asset('templates/botanica-edit/style.css') }}?v=20261202-1">
@endpush

@section('content')
    @php
        $shopUrl = $shop->publicUrl();
        $collectionUrl = ! empty($previewingTemplate) ? route('seller.design.preview', ['template' => $template]) : $shopUrl;
        $botanicaImages = collect(range(1, 8))->map(fn (int $index): string => asset('templates/dress-models/dress-'.str_pad((string) $index, 2, '0', STR_PAD_LEFT).'.jpg'))->all();
        $hasUploadedBanner = filled($shop->banner_path) && Storage::disk('public')->exists($shop->banner_path) && empty($previewingTemplate);
        $heroImage = $hasUploadedBanner ? Storage::url($shop->banner_path) : $botanicaImages[3];
        $showPrices = $shop->settings?->show_prices ?? true;
        $whatsappNumber = preg_replace('/\D/', '', (string) ($shop->whatsapp ?? ''));
        $whatsappUrl = preg_match('/^\d{8,15}$/', $whatsappNumber) === 1 ? 'https://wa.me/'.$whatsappNumber.'?text='.urlencode('Hello, I would like to enquire about '.$shop->name.'. Shop link: '.$shopUrl) : null;
        $shopEmail = filter_var($shop->email ?? null, FILTER_VALIDATE_EMAIL) ? $shop->email : null;
        $botanicaCategories = [
            ['name' => 'Floral', 'styles' => '18 styles · Hand-painted organza', 'description' => 'Romantic botanicals and fluid evening silhouettes for an expressive boutique rail.', 'image' => $botanicaImages[3], 'filter' => 'floral'],
            ['name' => 'Pastel', 'styles' => '14 styles · Lilac & rose tulle', 'description' => 'Soft colour, light-catching texture and easy occasion dressing for every guest list.', 'image' => $botanicaImages[4], 'filter' => 'pastel'],
            ['name' => 'Festive', 'styles' => '12 styles · Metallic jacquard', 'description' => 'Forest green, muted gold and considered shine built for celebration floors.', 'image' => $botanicaImages[5], 'filter' => 'festive'],
            ['name' => 'Garden Wedding', 'styles' => '16 styles · Silk satin & lace', 'description' => 'Breathable ceremony dressing with polished details and graceful movement.', 'image' => $botanicaImages[6], 'filter' => 'garden-wedding'],
        ];
        $botanicaFallbackProducts = [
            ['code' => 'BE-101', 'name' => 'Camellia Organza', 'description' => 'Silk organza · Sage floral', 'moq' => 6, 'category' => 'floral', 'image' => $botanicaImages[0]],
            ['code' => 'BE-142', 'name' => 'Wisteria Midi', 'description' => 'Georgette · Soft lilac', 'moq' => 8, 'category' => 'pastel', 'image' => $botanicaImages[1]],
            ['code' => 'BE-178', 'name' => 'Fern Jacquard', 'description' => 'Silk jacquard · Deep forest', 'moq' => 6, 'category' => 'festive', 'image' => $botanicaImages[2]],
            ['code' => 'BE-204', 'name' => 'Rosewater Slip', 'description' => 'Charmeuse · Dusty rose', 'moq' => 6, 'category' => 'garden-wedding', 'image' => $botanicaImages[7]],
        ];
    @endphp

    @if (! empty($previewingTemplate))
        <div class="botanica-preview-bar" role="status"><span>Previewing {{ $templateDetails['label'] }}</span><a href="{{ route('seller.design') }}">Return to design studio</a></div>
    @endif

    <div class="botanica-page">
        <div class="botanica-trade-bar"><p>SS26 Botanical Atelier · Wholesale MOQ from 6 pcs · Global Boutique Dispatch</p></div>

        <header class="botanica-header" data-botanica-header>
            <div class="botanica-header__inner botanica-container">
                <a class="botanica-wordmark" href="{{ $shopUrl }}" aria-label="{{ $shop->name }} home"><svg class="botanica-mark" viewBox="0 0 24 24" fill="none" aria-hidden="true"><path d="M12 21C12 21 5 15.5 5 9.5C5 5.5 8 3 12 3C16 3 19 5.5 19 9.5C19 15.5 12 21 12 21Z"/><path d="M12 3V21M12 10L16 7M12 14L8 11"/></svg><span><strong>BOTANICA EDIT</strong></span></a>
                <nav class="botanica-nav" aria-label="Primary navigation"><a href="#collections">Collections</a><a href="#catalog">Wholesale Edit</a><a href="#occasions">Occasions</a><a href="#colour-story">Colour Story</a><a href="#testimonials">Stockists</a></nav>
                <div class="botanica-header__actions"><a class="botanica-enquiry-link" href="#wholesale-enquiry">Enquiry <span id="enquiry-count-badge">0</span></a><button type="button" class="botanica-menu" aria-label="Open menu" aria-expanded="false" data-botanica-menu><span></span><span></span></button></div>
            </div>
            <nav class="botanica-mobile-nav botanica-container" aria-label="Mobile navigation" data-botanica-mobile-nav><a href="#collections">Collections</a><a href="#catalog">Wholesale edit</a><a href="#occasions">Occasions</a><a href="#colour-story">Colour story</a><a href="#wholesale-enquiry">Enquiry</a></nav>
        </header>

        <main id="top">
            <section class="botanica-hero">
                <svg class="botanica-leaf botanica-leaf--left" viewBox="0 0 200 200" fill="none" aria-hidden="true"><path d="M30 170C50 110 100 55 165 35C145 100 95 150 30 170Z"/><path d="M30 170C80 120 125 75 165 35M85 115L70 80M115 85L100 55M105 125L135 110"/></svg>
                <svg class="botanica-leaf botanica-leaf--right" viewBox="0 0 200 200" fill="none" aria-hidden="true"><path d="M170 170C120 140 70 90 45 25C105 45 150 95 170 170Z"/><path d="M170 170C125 120 80 75 45 25"/></svg>
                <div class="botanica-hero__inner botanica-container">
                    <div class="botanica-hero__copy botanica-reveal"><span class="botanica-kicker"><i></i>Spring / Summer 2026 trade lookbook</span><h1>Botanical eveningwear, tailored for boutiques.</h1><p>Silk organza, hand-painted florals, and romantic garden silhouettes crafted for independent occasionwear stockists. Low minimums from 6 pieces per style with 14-day UK &amp; EU dispatch.</p><div class="botanica-actions"><a class="botanica-button botanica-button--light" href="#wholesale-enquiry">Request SS26 Line Sheet</a><a class="botanica-button botanica-button--outline-light" href="#catalog">Explore Wholesale Edit <span aria-hidden="true">↓</span></a></div></div>
                    <div class="botanica-hero__media botanica-reveal botanica-reveal--delay"><div class="botanica-hero__image-wrap"><img src="{{ $heroImage }}" alt="{{ $shop->name }} botanical occasionwear collection" width="1000" height="720" fetchpriority="high" onerror="this.onerror=null;this.src='{{ $botanicaImages[3] }}';"></div></div>
                </div>
            </section>

            <section id="collections" class="botanica-section botanica-container botanica-reveal">
                <div class="botanica-section-heading"><div><span class="botanica-eyebrow">Curated capsules</span><h2>Botanical collections</h2></div><p>Swipe or select a capsule below to filter the wholesale edit by seasonal mood and fabric story.</p></div>
                <div class="botanica-capsules">
                    @foreach ($botanicaCategories as $category)
                        <a class="botanica-capsule" href="#catalog" data-filter-link="{{ $category['filter'] }}"><div class="botanica-capsule__image"><img src="{{ $category['image'] }}" alt="{{ $category['name'] }} occasionwear edit" loading="lazy"></div><header><h3>{{ $category['name'] }}</h3><p>{{ $category['styles'] }}</p></header></a>
                    @endforeach
                </div>
            </section>

            <section id="catalog" class="botanica-catalog">
                <div class="botanica-container">
                    <div class="botanica-section-heading botanica-section-heading--catalog botanica-reveal"><div><span class="botanica-eyebrow">Trade assortment</span><h2>Wholesale key styles</h2></div><div class="botanica-filter-pills" role="group" aria-label="Filter wholesale styles"><button type="button" class="is-active" data-filter="all">All styles</button><button type="button" data-filter="floral">Floral</button><button type="button" data-filter="pastel">Pastel</button><button type="button" data-filter="festive">Festive</button><button type="button" data-filter="garden-wedding">Garden wedding</button></div></div>
                    <div class="botanica-product-grid">
                        @if ($products->isNotEmpty())
                            @foreach ($products->take(8) as $product)
                                @php($productImage = $product->images->first() ? Storage::url($product->images->first()->path) : $botanicaImages[$loop->index % count($botanicaImages)])
                                @php($productFilter = $botanicaCategories[$loop->index % count($botanicaCategories)]['filter'])
                                <article class="botanica-product-card botanica-reveal" data-category="{{ $productFilter }}"><div class="botanica-product-card__image"><img src="{{ $productImage }}" alt="{{ $product->name }}" loading="lazy"><span>{{ $product->code }}</span></div><div class="botanica-product-card__body"><div class="botanica-product-card__title"><div><h3>{{ $product->name }}</h3><p>{{ $product->fabric?->name ?: $product->description ?: 'Botanical occasionwear edit' }}</p></div><strong>{{ $showPrices && $product->priceInRupees() !== null ? '₹'.number_format($product->priceInRupees(), 2) : 'Price on enquiry' }}</strong></div><dl><div><dt>MOQ</dt><dd>{{ $product->minimum_order_quantity ?: 6 }} pcs / style</dd></div><div><dt>Pack</dt><dd>{{ $product->pack_size ?: 'Flexible' }}</dd></div></dl>@include('shop.partials.product-actions', ['shop' => $shop, 'product' => $product])</div></article>
                            @endforeach
                        @else
                            @foreach ($botanicaFallbackProducts as $item)
                                <article class="botanica-product-card botanica-reveal" data-category="{{ $item['category'] }}"><div class="botanica-product-card__image"><img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" loading="lazy"><span>{{ $item['code'] }}</span></div><div class="botanica-product-card__body"><div class="botanica-product-card__title"><div><h3>{{ $item['name'] }}</h3><p>{{ $item['description'] }}</p></div><strong>Price on enquiry</strong></div><dl><div><dt>MOQ</dt><dd>{{ $item['moq'] }} pcs / style</dd></div><div><dt>Pack</dt><dd>Flexible boutique pack</dd></div></dl><a class="botanica-card-cta" href="#wholesale-enquiry" data-enquire-style="{{ $item['name'] }}">Enquire this style</a></div></article>
                            @endforeach
                        @endif
                    </div>
                </div>
            </section>

            <section id="occasions" class="botanica-section botanica-container botanica-reveal"><div class="botanica-section-heading"><div><span class="botanica-eyebrow">Merchandising guide</span><h2>Shop by occasion</h2></div></div><div class="botanica-occasion-grid"><a href="#catalog" data-filter-link="garden-wedding"><span class="botanica-occasion-icon">✦</span><h3>Garden ceremonies</h3><p>Breathable silk chiffon and bias-cut silhouettes tailored for sunlit outdoor venues.</p><strong>View 16 styles</strong></a><a href="#catalog" data-filter-link="floral"><span class="botanica-occasion-icon botanica-occasion-icon--rose">✿</span><h3>Black-tie botanical</h3><p>Floor-sweeping organza gowns with sculpted bodices for formal evening galas.</p><strong>View 18 styles</strong></a><a href="#catalog" data-filter-link="festive"><span class="botanica-occasion-icon botanica-occasion-icon--gold">✧</span><h3>Festive soirées</h3><p>Deep forest jacquards and muted gold threads built for party floors.</p><strong>View 12 styles</strong></a><a href="#catalog" data-filter-link="pastel"><span class="botanica-occasion-icon botanica-occasion-icon--lilac">◌</span><h3>Bridal party &amp; guests</h3><p>Coordinated lilac and dusty rose palettes across multi-silhouette edits.</p><strong>View 14 styles</strong></a></div></section>

            <section id="colour-story" class="botanica-colour-story botanica-reveal"><div class="botanica-container botanica-colour-story__inner"><div><span class="botanica-eyebrow">SS26 palette direction</span><h2>Seasonal colour story</h2><p>Every dye lot is custom-milled to merchandise effortlessly together on your boutique rail—anchoring dusty rose and lilac pastels against deep forest green and muted gold.</p></div><div class="botanica-palette"><div><i style="--swatch:#1c352d"></i><strong>Forest</strong><span>Jacquard &amp; silk</span></div><div><i style="--swatch:#faf6f0"></i><strong>Cream</strong><span>Satin &amp; lace</span></div><div><i style="--swatch:#c48b8e"></i><strong>Dusty rose</strong><span>Charmeuse</span></div><div><i style="--swatch:#b49fcc"></i><strong>Lilac</strong><span>Pleated tulle</span></div><div><i style="--swatch:#c2a36b"></i><strong>Muted gold</strong><span>Lurex trim</span></div></div></div></section>

            <section id="testimonials" class="botanica-section botanica-container botanica-reveal"><div class="botanica-section-heading"><div><span class="botanica-eyebrow">Trusted by stockists</span><h2>Buyer testimonials</h2></div></div><div class="botanica-testimonials"><article><p>“The botanical capsules let us test colour and fabrication without overcommitting. Our opening six-piece order sold through in the first three weeks.”</p><footer><strong>Maison Fleur, London</strong><span>Occasionwear buyer</span></footer></article><article><p>“The forest, dusty rose and lilac story merchandises beautifully together. Reorders arrive quickly and the size curve stays full.”</p><footer><strong>Verbena Salon, Edinburgh</strong><span>Independent stockist</span></footer></article><article><p>“Clear MOQs, honest fabrications and a direct seller conversation make BOTANICA EDIT easy to buy with confidence.”</p><footer><strong>Atelier Sorel, Dublin</strong><span>Merchandising director</span></footer></article></div></section>

            <section id="wholesale-enquiry" class="botanica-enquiry-section botanica-reveal"><div class="botanica-enquiry-card botanica-container"><div class="botanica-enquiry-card__intro"><span class="botanica-eyebrow">Trade Partnership</span><h2>Wholesale Enquiry</h2><p>Submit your boutique details to receive our full SS26 lookbook, wholesale price list, and fabric swatch card within 24 hours.</p></div><form method="post" action="{{ route('enquiries.store', ['type' => $shop->type, 'shop' => $shop]) }}"><div class="botanica-form-grid">@csrf<label><span>Boutique or Store Name</span><input type="text" name="name" value="{{ old('name') }}" autocomplete="organization" placeholder="e.g. Atelier Bloom, Chelsea" required></label><label><span>Buyer Full Name</span><input type="text" name="buyer_name" value="{{ old('buyer_name') }}" autocomplete="name" placeholder="e.g. Eleanor Grant"></label><label><span>Buyer Email</span><input type="email" name="email" value="{{ old('email') }}" autocomplete="email" placeholder="buying@boutique.co.uk"></label><label><span>Estimated Order Volume</span><select name="order_volume"><option>6–15 pieces (Opening Capsule)</option><option>16–40 pieces (Full Seasonal Edit)</option><option>40+ pieces (Multi-Store Stockist)</option></select></label><label class="botanica-form-grid__wide"><span>Selected Styles &amp; Notes</span><textarea id="botanica-enquiry-styles" name="message" rows="4" placeholder="Select styles from the catalog above or note preferred collections (Floral, Pastel, Festive, Garden Wedding)...">{{ old('message') }}</textarea></label></div><div class="botanica-form-footer"><p>MOQ: 6 pcs per style · Exclusivity radius protected by postcode.</p><button type="submit" class="botanica-button botanica-button--primary">Send Wholesale Enquiry</button></div></form></div></section>
        </main>

        <footer class="botanica-footer"><div class="botanica-container botanica-footer__inner"><div><a class="botanica-footer__brand" href="{{ $shopUrl }}">BOTANICA EDIT</a><p>{{ $shop->name }} · Botanical occasionwear wholesale</p>@include('shop.partials.storefront-location', ['shop' => $shop]) @if ($whatsappUrl || $shopEmail)<small>@if ($whatsappUrl)<a href="{{ $whatsappUrl }}" target="_blank" rel="noopener">WhatsApp seller</a>@endif @if ($shopEmail)<a href="mailto:{{ $shopEmail }}">Email seller</a>@endif</small>@endif</div><nav aria-label="Footer navigation"><a href="#collections">Collections</a><a href="#catalog">Wholesale edit</a><a href="#colour-story">Colour story</a><a href="#wholesale-enquiry">Trade terms</a></nav></div><div class="botanica-container botanica-footer__bottom"><span>© {{ now()->year }} {{ $shop->name }}. All rights reserved.</span><span>{{ $templateDetails['label'] ?? 'BOTANICA EDIT' }}</span><a href="{{ route('market.index') }}">Powered by WholeMarket</a></div></footer>
    </div>
@endsection

@push('scripts')
    <script>
        (() => {
            const page = document.querySelector('.botanica-page');
            if (!page) return;
            const menu = page.querySelector('[data-botanica-menu]');
            const mobileNav = page.querySelector('[data-botanica-mobile-nav]');
            if (menu && mobileNav) {
                menu.addEventListener('click', () => {
                    const open = menu.getAttribute('aria-expanded') === 'true';
                    menu.setAttribute('aria-expanded', String(!open));
                    mobileNav.classList.toggle('is-open', !open);
                });
                mobileNav.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => { menu.setAttribute('aria-expanded', 'false'); mobileNav.classList.remove('is-open'); }));
            }
            const filterCards = (category) => {
                page.querySelectorAll('.botanica-product-card').forEach((card) => card.hidden = category !== 'all' && card.dataset.category !== category);
                page.querySelectorAll('.botanica-filter-pills button').forEach((button) => button.classList.toggle('is-active', button.dataset.filter === category));
            };
            page.querySelectorAll('.botanica-filter-pills button').forEach((button) => button.addEventListener('click', () => filterCards(button.dataset.filter)));
            page.querySelectorAll('[data-filter-link]').forEach((link) => link.addEventListener('click', () => filterCards(link.dataset.filterLink)));
            const selectedStyles = new Set();
            const enquiryInput = page.querySelector('#botanica-enquiry-styles');
            page.querySelectorAll('[data-enquire-style]').forEach((link) => link.addEventListener('click', () => { selectedStyles.add(link.dataset.enquireStyle); if (enquiryInput) enquiryInput.value = 'Interested in: ' + Array.from(selectedStyles).join(', '); }));
            page.querySelectorAll('.wm-product-action-secondary, .wm-product-action-primary').forEach((link) => link.addEventListener('click', () => { const card = link.closest('.botanica-product-card'); const name = card?.querySelector('h3')?.textContent?.trim(); if (name && enquiryInput) { selectedStyles.add(name); enquiryInput.value = 'Interested in: ' + Array.from(selectedStyles).join(', '); } }));
            const badge = page.querySelector('#enquiry-count-badge');
            const revealElements = page.querySelectorAll('.botanica-reveal');
            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver((entries) => entries.forEach((entry) => { if (entry.isIntersecting) { entry.target.classList.add('is-revealed'); observer.unobserve(entry.target); } }), { threshold: .08 });
                revealElements.forEach((element) => observer.observe(element));
            } else {
                revealElements.forEach((element) => element.classList.add('is-revealed'));
            }
            const syncBadge = () => { if (badge) badge.textContent = String(selectedStyles.size); };
            page.addEventListener('click', syncBadge);
        })();
    </script>
@endpush
