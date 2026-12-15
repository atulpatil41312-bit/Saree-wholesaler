@php
    $navTemplate = $template ?? ($shop->template ?? \App\Models\Shop::DEFAULT_TEMPLATE);
    $navBaseUrl = ! empty($previewingTemplate)
        ? route('seller.design.preview', ['template' => $navTemplate])
        : ($shopUrl ?? $shop->publicUrl());

    // Every saree template has different section ids. Keep the shared labels
    // consistent while sending buyers to the section that actually exists.
    $sectionMap = [
        'classic' => ['weave' => 'collection', 'fabric' => 'collection', 'new' => 'collection', 'all' => 'collection', 'story' => 'contact', 'contact' => 'contact'],
        'vastra-emerald' => ['weave' => 'edits', 'fabric' => 'collection', 'new' => 'collection', 'all' => 'collection', 'story' => 'contact', 'contact' => 'contact'],
        'royal-noir' => ['weave' => 'edits', 'fabric' => 'collection', 'new' => 'collection', 'all' => 'collection', 'story' => 'contact', 'contact' => 'contact'],
        'rose-atelier' => ['weave' => 'edits', 'fabric' => 'collection', 'new' => 'collection', 'all' => 'collection', 'story' => 'contact', 'contact' => 'contact'],
        'indigo-edit' => ['weave' => 'edits', 'fabric' => 'collection', 'new' => 'collection', 'all' => 'collection', 'story' => 'contact', 'contact' => 'contact'],
        'wholesaler-templates' => ['weave' => 'catalogue', 'fabric' => 'catalogue', 'new' => 'catalogue', 'all' => 'catalogue', 'story' => 'about', 'contact' => 'contact'],
        'royal-drape' => ['weave' => 'categories', 'fabric' => 'collection', 'new' => 'collection', 'all' => 'collection', 'story' => 'contact', 'contact' => 'contact'],
        'silk-atelier' => ['weave' => 'categories', 'fabric' => 'collection', 'new' => 'collection', 'all' => 'collection', 'story' => 'contact', 'contact' => 'contact'],
        'heritage-weaves' => ['weave' => 'categories', 'fabric' => 'collection', 'new' => 'collection', 'all' => 'collection', 'story' => 'contact', 'contact' => 'contact'],
        'ivory-weaves' => ['weave' => 'categories', 'fabric' => 'collection', 'new' => 'collection', 'all' => 'collection', 'story' => 'contact', 'contact' => 'contact'],
        'lashkaraa-edit' => ['weave' => 'categories', 'fabric' => 'collection', 'new' => 'collection', 'all' => 'collection', 'story' => 'story', 'contact' => 'contact'],
        'mavuris-edit' => ['weave' => 'weaves', 'fabric' => 'fabrics', 'new' => 'collection', 'all' => 'collection', 'story' => 'story', 'contact' => 'contact'],
        'varanasa-atelier' => ['weave' => 'va-categories', 'fabric' => 'va-catalogue', 'new' => 'va-catalogue', 'all' => 'va-catalogue', 'story' => 'va-atelier', 'contact' => 'va-contact'],
        'draape-runway' => ['weave' => 'catalogue', 'fabric' => 'catalogue', 'new' => 'catalogue', 'all' => 'catalogue', 'story' => 'atelier', 'contact' => 'contact'],
        'mehfil-boutique' => ['weave' => 'collections', 'fabric' => 'fabrics', 'new' => 'catalogue', 'all' => 'catalogue', 'story' => 'story', 'contact' => 'contact'],
        'rang-studio' => ['weave' => 'categories', 'fabric' => 'fabrics', 'new' => 'catalogue', 'all' => 'catalogue', 'story' => 'about', 'contact' => 'contact'],
    ];
    $sections = $sectionMap[$navTemplate] ?? $sectionMap['classic'];
    $hasCategories = isset($categories) && $categories->isNotEmpty();
    $hasFabrics = isset($fabrics) && $fabrics->isNotEmpty();

    // Category and fabric chapters are optional in an empty catalogue. Keep
    // every link useful by falling back to the live catalogue in that case.
    if (! $hasCategories && in_array($sections['weave'], ['edits', 'categories', 'va-categories', 'collections'], true)) {
        $sections['weave'] = $sections['all'];
    }
    if (! $hasFabrics && $sections['fabric'] === 'fabrics') {
        $sections['fabric'] = $sections['all'];
    }
    if (isset($showStory) && ! $showStory && $sections['story'] === 'about') {
        $sections['story'] = $sections['all'];
    }
    if (isset($showContact) && ! $showContact) {
        $sections['contact'] = $sections['all'];
    }
    $navHref = static fn (string $section): string => $navBaseUrl.'#'.$sections[$section];
@endphp

<nav class="wm-saree-category-nav" aria-label="Saree categories">
    <a href="{{ $navBaseUrl }}">Home</a>
    <a href="{{ $navHref('weave') }}">Shop by weave</a>
    <a href="{{ $navHref('fabric') }}">Shop by fabric</a>
    <a href="{{ $navHref('new') }}">New arrivals</a>
    <a href="{{ $navHref('all') }}">All sarees</a>
    <a href="{{ $navHref('story') }}">Our story</a>
    <a href="{{ $navHref('contact') }}">Contact</a>
</nav>
