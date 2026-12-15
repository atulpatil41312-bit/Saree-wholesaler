@extends('layouts.storefront')
@section('content')
@php
    $productFallbackImages = \App\Support\SareeImageCatalog::rootFiles();
    $fallbackImage = asset($productFallbackImages[((int) $product->id - 1) % count($productFallbackImages)]);
@endphp
<header><a class="brand" href="{{ $shop->publicUrl() }}"><span class="emblem">{{ Str::upper(Str::substr($shop->name,0,1)) }}</span><span>{{ Str::upper($shop->name) }}<small>THE WHOLESALE EDIT</small></span></a></header><main><section class="story"><div class="story-art"><img src="{{ $product->images->first() ? Storage::url($product->images->first()->path) : $fallbackImage }}" alt="{{ $product->name }}"></div><div><div class="eyebrow">{{ $product->code }}</div><h2>{{ $product->name }}</h2><p>{{ $product->description }}</p><dl><dt>Price</dt><dd>{{ $product->wholesale_price ? '₹'.number_format($product->wholesale_price,2).' per piece' : 'Contact for price' }}</dd><dt>Minimum order</dt><dd>{{ $product->minimum_order_quantity }} pieces</dd><dt>Availability</dt><dd>{{ str_replace('_',' ',$product->availability) }}</dd></dl>@if($shop->whatsapp)<a class="primary" href="https://wa.me/{{ preg_replace('/\D/','',$shop->whatsapp) }}?text={{ urlencode('Hello, I am interested in '.$product->name.'. Product code: '.$product->code.'. Quantity: '.$product->minimum_order_quantity.'. Product link: '.$product->publicUrl().'. Shop link: '.$shop->publicUrl()) }}">Enquire on WhatsApp ↗</a>@elseif($shop->email)<a class="primary" href="mailto:{{ $shop->email }}?subject={{ urlencode('Enquiry: '.$product->code) }}">Email enquiry ↗</a>@endif @include('shop.partials.contact-icons', ['shop' => $shop])</div></section></main>
@include('shop.partials.storefront-footer', ['shop' => $shop])
@endsection
