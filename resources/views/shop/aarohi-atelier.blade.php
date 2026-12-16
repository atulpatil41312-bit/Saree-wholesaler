@extends('layouts.storefront')

@section('body_class', 'aarohi-atelier-stitch')

@push('styles')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Alata&family=Playfair+Display:ital,wght@0,400;0,500;0,600;1,400;1,500&family=Red+Hat+Mono:wght@400;500&display=swap">
    <link rel="stylesheet" href="{{ asset('templates/aarohi-atelier/style.css') }}?v=20261129-1">
@endpush

@section('content')
    @php
        $shopUrl = $shop->publicUrl();
        $collectionUrl = ! empty($previewingTemplate)
            ? route('seller.design.preview', ['template' => $template])
            : $shopUrl;
        $dressFallbackImages = collect(range(1, 8))->map(
            fn (int $index): string => asset('templates/dress-models/dress-'.str_pad((string) $index, 2, '0', STR_PAD_LEFT).'.jpg')
        )->all();
        $hasUploadedBanner = filled($shop->banner_path)
            && Storage::disk('public')->exists($shop->banner_path)
            && empty($previewingTemplate);
        $heroImage = $hasUploadedBanner ? Storage::url($shop->banner_path) : $dressFallbackImages[0];
        $showPrices = $shop->settings?->show_prices ?? true;
        $whatsappNumber = preg_replace('/\D/', '', (string) ($shop->whatsapp ?? ''));
        $whatsappUrl = preg_match('/^\d{8,15}$/', $whatsappNumber) === 1
            ? 'https://wa.me/'.$whatsappNumber.'?text='.urlencode('Hello, I would like to enquire about '.$shop->name.'. Shop link: '.$shopUrl)
            : null;
        $shopEmail = filter_var($shop->email ?? null, FILTER_VALIDATE_EMAIL) ? $shop->email : null;
        $atelierCollections = [
            ['title' => 'Festive', 'subtitle' => 'Deep plum silks & gota patti', 'image' => $dressFallbackImages[1], 'count' => '14 Pieces'],
            ['title' => 'Occasion', 'subtitle' => 'Muted coral & draped organza', 'image' => $dressFallbackImages[2], 'count' => '18 Pieces'],
            ['title' => 'Everyday', 'subtitle' => 'Handspun ivory cotton-silk', 'image' => $dressFallbackImages[3], 'count' => '12 Pieces'],
            ['title' => 'Bridal', 'subtitle' => 'Raw silk & heirloom veilwork', 'image' => $dressFallbackImages[4], 'count' => '9 Editions'],
        ];
        $silhouettes = [
            ['key' => 'anarkali', 'title' => 'Kalidar Anarkali', 'description' => 'Twenty-four hand-stitched panels in weightless Chanderi silk.', 'image' => $dressFallbackImages[4]],
            ['key' => 'sari-gown', 'title' => 'Draped Sari Gown', 'description' => 'Pre-pleated organza pallu with sculpted corset boning.', 'image' => $dressFallbackImages[5]],
            ['key' => 'lehenga', 'title' => 'Heritage Lehenga', 'description' => 'Architectural skirt volume balanced with a minimal blouse.', 'image' => $dressFallbackImages[6]],
            ['key' => 'kaftan', 'title' => 'Silk Kaftan', 'description' => 'Relaxed resort drape edged with delicate resham embroidery.', 'image' => $dressFallbackImages[7]],
        ];
    @endphp

    @if (! empty($previewingTemplate))
        <div class="atelier-preview-bar" role="status">
            <span>Previewing AAROHI Atelier — Quiet-Luxury Indian Dress Boutique</span>
            <a href="{{ route('seller.design') }}">Return to design studio</a>
        </div>
    @endif

    <header class="atelier-header" data-atelier-header>
        <div class="atelier-header__inner">
            <a class="atelier-wordmark" href="{{ $shopUrl }}" aria-label="{{ $shop->name }} home">
                <span class="atelier-wordmark__name">AAROHI</span>
                <span class="atelier-wordmark__suffix">Atelier</span>
            </a>

            <nav class="atelier-nav" aria-label="Primary navigation">
                <a href="#collections">Collections</a>
                <a href="#silhouettes">Silhouettes</a>
                <a href="#craft">The Atelier</a>
                <a href="#wholesale">Stockists</a>
            </nav>

            <div class="atelier-header__actions">
                <a class="atelier-private-link" href="#wholesale">Private viewing <span aria-hidden="true">↗</span></a>
                <button type="button" class="atelier-menu" aria-label="Open menu" aria-expanded="false" data-atelier-menu>
                    <span></span><span></span>
                </button>
            </div>
        </div>
        <div class="atelier-mobile-nav" data-atelier-mobile-nav>
            <a href="#collections">Collections</a>
            <a href="#silhouettes">Silhouettes</a>
            <a href="#craft">The Atelier</a>
            <a href="#wholesale">Stockists</a>
        </div>
    </header>

    <main id="top">
        <section class="atelier-hero atelier-container" aria-labelledby="atelier-hero-title">
            <div class="atelier-hero__copy atelier-reveal">
                <div class="atelier-eyebrow"><span class="atelier-line"></span><span>Autumn / Winter — Jaipur &amp; Mumbai</span></div>
                <h1 id="atelier-hero-title">Dresses made for the moments they remember.</h1>
                <p class="atelier-lead">Hand-loomed Chanderi silk, sheer organza, and antique zari — tailored in quiet batches for celebrations that linger long after the evening ends.</p>
                <div class="atelier-actions">
                    <a class="atelier-button atelier-button--dark" href="#collections">Explore the collection <span aria-hidden="true">↗</span></a>
                    <a class="atelier-button atelier-button--outline" href="#silhouettes">Shop by silhouette</a>
                </div>
                <div class="atelier-stats">
                    <div><strong>42</strong><span>Master karigars</span></div>
                    <div><strong>100%</strong><span>Handwoven silk</span></div>
                    <div><strong>14–21</strong><span>Days to tailor</span></div>
                </div>
            </div>

            <div class="atelier-hero__media atelier-reveal atelier-reveal--image">
                <div class="atelier-image-frame">
                    <img src="{{ $heroImage }}" alt="AAROHI Atelier dress collection" width="1200" height="1500" fetchpriority="high" decoding="async" onerror="this.onerror=null;this.src='{{ $dressFallbackImages[0] }}';">
                    <div class="atelier-image-tags">
                        <a href="#collections" class="atelier-chip">✦ Festive Couture ’26</a>
                        <span class="atelier-chip atelier-chip--mono">ED. 04 / PLUM SILK</span>
                    </div>
                </div>
            </div>
        </section>

        <section id="craft" class="atelier-craft atelier-container">
            <div class="atelier-rule"></div>
            <div class="atelier-craft__grid">
                <div class="atelier-craft__portrait atelier-reveal atelier-reveal--image">
                    <div class="atelier-image-frame atelier-image-frame--portrait">
                        <img src="{{ $dressFallbackImages[1] }}" alt="Sheer organza dress detail from AAROHI Atelier" loading="lazy">
                        <span class="atelier-chip atelier-chip--float">Sheer organza</span>
                    </div>
                </div>
                <div class="atelier-craft__story">
                    <div class="atelier-reveal">
                        <span class="atelier-section-label">The atelier philosophy</span>
                        <h2>Woven slowly, draped for stillness and movement alike.</h2>
                        <p>Every Aarohi piece begins at the loom in Chanderi and Benares before reaching our pattern tables. We pair whisper-light silk organza with restrained antique zari so each garment feels effortless from twilight ceremonies to intimate dinners.</p>
                    </div>
                    <div class="atelier-craft__detail">
                        <div class="atelier-detail-image atelier-reveal atelier-reveal--image">
                            <img src="{{ $dressFallbackImages[2] }}" alt="Antique zari and handwoven silk detail" loading="lazy">
                            <span class="atelier-chip atelier-chip--float atelier-chip--bottom">Antique zari study</span>
                        </div>
                        <div class="atelier-fact atelier-reveal">
                            <span class="atelier-mono">NO. 01 — LOOM</span>
                            <strong>240 Hours</strong>
                            <p>Average hand-weaving and zardozi finishing per bridal edition.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="collections" class="atelier-collections">
            <div class="atelier-container">
                <div class="atelier-section-heading atelier-reveal">
                    <div><span class="atelier-section-label">Curated chapters</span><h2>Featured collections</h2></div>
                    <p>Four distinct expressions of the Aarohi wardrobe — from luminous festive silks to quiet everyday tailoring.</p>
                </div>
                <div class="atelier-rule"></div>
                <div class="atelier-collection-grid">
                    @foreach ($atelierCollections as $index => $collection)
                        <a class="atelier-collection-card atelier-reveal" href="#silhouettes">
                            <div class="atelier-card-image">
                                <img src="{{ $collection['image'] }}" alt="{{ $collection['title'] }} AAROHI Atelier collection" loading="lazy">
                                <span class="atelier-card-index">Chapter {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="atelier-card-copy">
                                <h3>{{ $collection['title'] }}</h3>
                                <p>{{ $collection['subtitle'] }}</p>
                                <div><span class="atelier-mono">{{ $collection['count'] }}</span><span aria-hidden="true">→</span></div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        <section id="silhouettes" class="atelier-silhouettes atelier-container">
            <div class="atelier-section-heading atelier-section-heading--silhouettes atelier-reveal">
                <div><span class="atelier-section-label">Tailored form</span><h2>Shop by silhouette</h2></div>
                <div class="atelier-filter-chips" role="group" aria-label="Filter silhouettes">
                    <button type="button" class="atelier-filter is-active" data-silhouette-filter="all" aria-pressed="true">All forms</button>
                    <button type="button" class="atelier-filter" data-silhouette-filter="anarkali" aria-pressed="false">Anarkali</button>
                    <button type="button" class="atelier-filter" data-silhouette-filter="sari-gown" aria-pressed="false">Sari gown</button>
                    <button type="button" class="atelier-filter" data-silhouette-filter="lehenga" aria-pressed="false">Lehenga</button>
                    <button type="button" class="atelier-filter" data-silhouette-filter="kaftan" aria-pressed="false">Kaftan</button>
                </div>
            </div>
            <div class="atelier-rule"></div>
            <div class="atelier-silhouette-grid">
                @foreach ($silhouettes as $index => $silhouette)
                    <article class="atelier-silhouette-card atelier-reveal" data-silhouette-card="{{ $silhouette['key'] }}">
                        <div class="atelier-card-image"><img src="{{ $silhouette['image'] }}" alt="{{ $silhouette['title'] }}" loading="lazy"></div>
                        <div class="atelier-silhouette-copy">
                            <span class="atelier-mono">SILHOUETTE {{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</span>
                            <h3>{{ $silhouette['title'] }}</h3>
                            <p>{{ $silhouette['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>

        <section id="catalogue" class="atelier-catalogue atelier-container">
            <div class="atelier-section-heading atelier-reveal">
                <div><span class="atelier-section-label">Live wholesale edit</span><h2>Available for your next drop</h2></div>
                <p>{{ $shop->name }}’s current catalogue with pack details, live availability and direct seller access.</p>
            </div>
            <form class="atelier-catalogue__filters" method="get" action="{{ $collectionUrl }}" role="search">
                <label><span>Search</span><input type="search" name="q" value="{{ request('q') }}" placeholder="Style or code"></label>
                <label><span>Category</span><select name="category"><option value="">All categories</option>@foreach ($categories as $category)<option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>{{ $category->name }}</option>@endforeach</select></label>
                <label><span>Fabric</span><select name="fabric"><option value="">All fabrics</option>@foreach ($fabrics as $fabric)<option value="{{ $fabric->id }}" @selected((string) request('fabric') === (string) $fabric->id)>{{ $fabric->name }}</option>@endforeach</select></label>
                <button type="submit" class="atelier-button atelier-button--dark">Apply filters</button>
            </form>
            @if ($products->isNotEmpty())
                <div class="atelier-product-grid">
                    @foreach ($products as $product)
                        @php
                            $productImage = $product->images->first() ? Storage::url($product->images->first()->path) : $dressFallbackImages[$loop->index % count($dressFallbackImages)];
                            $price = $showPrices && $product->priceInRupees() !== null ? '₹'.number_format($product->priceInRupees(), 2) : 'Price on enquiry';
                        @endphp
                        <article class="atelier-product-card atelier-reveal">
                            <a class="atelier-product-card__image" href="{{ $product->publicUrl() }}"><img src="{{ $productImage }}" alt="{{ $product->name }}" loading="lazy"><span>{{ Str::headline($product->availability) }}</span></a>
                            <div class="atelier-product-card__copy">
                                <span class="atelier-mono">{{ $product->code }} · {{ $product->category?->name ?: 'Dress edit' }}</span>
                                <h3><a href="{{ $product->publicUrl() }}">{{ $product->name }}</a></h3>
                                <p>{{ $product->description ?: 'A considered Indian dress with wholesale-ready details.' }}</p>
                                <div class="atelier-product-meta"><strong>{{ $price }}</strong><span>MOQ {{ $product->minimum_order_quantity }} · {{ $product->pack_size ?: 'Flexible pack' }}</span></div>
                                @include('shop.partials.product-actions', ['shop' => $shop, 'product' => $product])
                            </div>
                        </article>
                    @endforeach
                </div>
                @if ($products->hasPages())
                    <nav class="atelier-pagination" aria-label="Catalogue pages">@if ($products->previousPageUrl())<a href="{{ $products->previousPageUrl() }}#catalogue">← Previous</a>@endif<span>Page {{ $products->currentPage() }} of {{ $products->lastPage() }}</span>@if ($products->nextPageUrl())<a href="{{ $products->nextPageUrl() }}#catalogue">Next →</a>@endif</nav>
                @endif
            @else
                <div class="atelier-empty"><span>✦</span><h3>Your next collection starts here.</h3><p>No styles match these filters yet. Clear the filters or contact {{ $shop->name }} for a private catalogue.</p></div>
            @endif
        </section>

        <section id="wholesale" class="atelier-wholesale atelier-container">
            <div class="atelier-wholesale__inner">
                <div class="atelier-wholesale__copy atelier-reveal">
                    <div class="atelier-eyebrow"><span class="atelier-line"></span><span>For boutiques &amp; stockists</span></div>
                    <h2>Build your next collection.</h2>
                    <p>Partner with Aarohi Atelier for curated seasonal edits, bespoke colourway capsules and private trunk showings across London, New York, Dubai and Mumbai.</p>
                </div>
                <div class="atelier-wholesale__actions atelier-reveal">
                    @if ($whatsappUrl)
                        <a class="atelier-button atelier-button--gold" href="{{ $whatsappUrl }}" target="_blank" rel="noopener">Inquire for stockists <span aria-hidden="true">→</span></a>
                    @elseif ($shopEmail)
                        <a class="atelier-button atelier-button--gold" href="mailto:{{ $shopEmail }}">Inquire for stockists <span aria-hidden="true">→</span></a>
                    @else
                        <a class="atelier-button atelier-button--gold" href="#enquiry">Inquire for stockists <span aria-hidden="true">→</span></a>
                    @endif
                    <a class="atelier-button atelier-button--dark-outline" href="#enquiry">Request line sheet</a>
                </div>
            </div>
        </section>

        <section id="enquiry" class="atelier-enquiry atelier-container">
            <div class="atelier-enquiry__intro atelier-reveal">
                <span class="atelier-section-label">Private appointments</span>
                <h2>Let’s shape the next edit together.</h2>
                <p>Tell {{ $shop->name }} what you are sourcing and the atelier will return with a considered shortlist.</p>
            </div>
            <form class="atelier-enquiry__form atelier-reveal" method="post" action="{{ route('enquiries.store', ['type' => $shop->type, 'shop' => $shop]) }}">
                @csrf
                @if (session('status'))<p class="atelier-form-status" role="status">{{ session('status') }}</p>@endif
                <label><span>Your name</span><input name="name" value="{{ old('name') }}" autocomplete="name" required></label>
                <label><span>Email</span><input name="email" type="email" value="{{ old('email') }}" autocomplete="email"></label>
                <label><span>Phone</span><input name="phone" value="{{ old('phone') }}" autocomplete="tel"></label>
                <label class="atelier-enquiry__message"><span>What are you looking for?</span><textarea name="message" rows="4" required>{{ old('message') }}</textarea></label>
                <button type="submit" class="atelier-button atelier-button--dark">Send private enquiry <span aria-hidden="true">→</span></button>
            </form>
        </section>
    </main>

    <footer class="atelier-footer">
        <div class="atelier-footer__inner atelier-container">
            <div>
                <a class="atelier-wordmark" href="{{ $shopUrl }}"><span class="atelier-wordmark__name">AAROHI</span><span class="atelier-wordmark__suffix">Atelier</span></a>
                <p>{{ $shop->name }} · {{ $shop->address ?: 'Kala Ghoda, Mumbai & Civil Lines, Jaipur' }}</p>
                @include('shop.partials.storefront-location', ['shop' => $shop])
            </div>
            <nav aria-label="Footer navigation"><a href="#collections">Collections</a><a href="#silhouettes">Silhouettes</a><a href="#craft">Craftsmanship</a><a href="#wholesale">Wholesale</a></nav>
        </div>
        <div class="atelier-footer__bottom atelier-container"><span>© {{ now()->year }} {{ $shop->name }}. All rights reserved.</span><span>{{ $templateDetails['label'] ?? 'AAROHI Atelier' }}</span><a href="{{ route('market.index') }}">Powered by WholeMarket ↗</a></div>
    </footer>
@endsection

@push('scripts')
    <script>
        (() => {
            const menu = document.querySelector('[data-atelier-menu]');
            const mobileNav = document.querySelector('[data-atelier-mobile-nav]');
            if (menu && mobileNav) {
                menu.addEventListener('click', () => {
                    const open = menu.getAttribute('aria-expanded') === 'true';
                    menu.setAttribute('aria-expanded', String(!open));
                    mobileNav.classList.toggle('is-open', !open);
                });
                mobileNav.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => {
                    menu.setAttribute('aria-expanded', 'false');
                    mobileNav.classList.remove('is-open');
                }));
            }

            const chips = document.querySelectorAll('[data-silhouette-filter]');
            const cards = document.querySelectorAll('[data-silhouette-card]');
            chips.forEach((chip) => chip.addEventListener('click', () => {
                const filter = chip.dataset.silhouetteFilter;
                chips.forEach((item) => {
                    const active = item === chip;
                    item.classList.toggle('is-active', active);
                    item.setAttribute('aria-pressed', active ? 'true' : 'false');
                });
                cards.forEach((card) => card.hidden = filter !== 'all' && card.dataset.silhouetteCard !== filter);
            }));

            const revealTargets = document.querySelectorAll('.atelier-reveal');
            if ('IntersectionObserver' in window && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                revealTargets.forEach((element) => element.classList.add('is-pending'));
                const observer = new IntersectionObserver((entries) => entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.remove('is-pending');
                        observer.unobserve(entry.target);
                    }
                }), { threshold: 0.12 });
                revealTargets.forEach((element) => observer.observe(element));
            }
        })();
    </script>
@endpush
