<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Database\Factories\ShopFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Shop extends Model
{
    /** @use HasFactory<ShopFactory> */
    use HasFactory;

    public const DEFAULT_TEMPLATE = 'classic';

    public const VASTRA_EMERALD_TEMPLATE = 'vastra-emerald';

    public const ROYAL_NOIR_TEMPLATE = 'royal-noir';

    public const ROSE_ATELIER_TEMPLATE = 'rose-atelier';

    public const INDIGO_EDIT_TEMPLATE = 'indigo-edit';

    public const WHOLESALE_ATELIER_TEMPLATE = 'wholesaler-templates';

    public const ROYAL_DRAPE_TEMPLATE = 'royal-drape';

    public const SILK_ATELIER_TEMPLATE = 'silk-atelier';

    public const HERITAGE_WEAVES_TEMPLATE = 'heritage-weaves';

    public const IVORY_WEAVES_TEMPLATE = 'ivory-weaves';

    public const LASHKARAA_EDIT_TEMPLATE = 'lashkaraa-edit';

    public const MAVURIS_EDIT_TEMPLATE = 'mavuris-edit';

    public const VARANASA_ATELIER_TEMPLATE = 'varanasa-atelier';

    public const DRAAPE_RUNWAY_TEMPLATE = 'draape-runway';

    public const MEHFIL_BOUTIQUE_TEMPLATE = 'mehfil-boutique';

    public const RANG_STUDIO_TEMPLATE = 'rang-studio';

    public const AAROHI_TEMPLATE = 'aarohi-01';

    public const SHREE_TEMPLATE = 'shree-01';

    public const ETHNIC_PLUS_TEMPLATE = 'ethnic-plus-01';

    public const DRESS_ATELIER_TEMPLATE = 'dress-01';

    public const SAANJ_RESORT_TEMPLATE = 'dress-02';

    public const ZIVA_BRIDAL_TEMPLATE = 'dress-03';

    public const BOTANICA_EDIT_TEMPLATE = 'dress-04';

    /** @var array<string, string> */
    public const TEMPLATES = [
        self::DEFAULT_TEMPLATE => 'WholeMarket Classic',
        self::VASTRA_EMERALD_TEMPLATE => 'Vastra Emerald',
        self::ROYAL_NOIR_TEMPLATE => 'Royal Noir',
        self::ROSE_ATELIER_TEMPLATE => 'Rose Atelier',
        self::INDIGO_EDIT_TEMPLATE => 'Indigo Edit',
        self::WHOLESALE_ATELIER_TEMPLATE => 'Wholesale Atelier',
        self::ROYAL_DRAPE_TEMPLATE => 'Royal Drape',
        self::SILK_ATELIER_TEMPLATE => 'Silk Atelier',
        self::HERITAGE_WEAVES_TEMPLATE => 'Heritage Weaves',
        self::IVORY_WEAVES_TEMPLATE => 'Ivory Weaves',
        self::LASHKARAA_EDIT_TEMPLATE => 'Lashkaraa Edit',
        self::MAVURIS_EDIT_TEMPLATE => 'Mavuris Edit',
        self::VARANASA_ATELIER_TEMPLATE => 'Varanāsa Atelier',
        self::DRAAPE_RUNWAY_TEMPLATE => 'Draape Runway',
        self::MEHFIL_BOUTIQUE_TEMPLATE => 'Mehfil Boutique',
        self::RANG_STUDIO_TEMPLATE => 'Rang Studio',
        self::AAROHI_TEMPLATE => 'AAROHI — Ethnic Fashion Boutique',
        self::SHREE_TEMPLATE => 'SHREE — Indian Ethnic Ready-to-Wear',
        self::ETHNIC_PLUS_TEMPLATE => 'Ethnic Plus — Imperial Couture',
        self::DRESS_ATELIER_TEMPLATE => 'AAROHI Atelier — Quiet-Luxury Dress Boutique',
        self::SAANJ_RESORT_TEMPLATE => 'SAANJ Resort — Light Layers Resortwear',
        self::ZIVA_BRIDAL_TEMPLATE => 'ZIVA Bridal Couture — Nocturnal Atelier',
        self::BOTANICA_EDIT_TEMPLATE => 'BOTANICA EDIT — Botanical Occasionwear Wholesale',
    ];

    /** @var array<string, array{label: string, description: string, badge: string, asset_path: string, hero_image: string, hero_heading: string, hero_emphasis: string}> */
    private const TEMPLATE_DETAILS = [
        self::DEFAULT_TEMPLATE => [
            'label' => 'WholeMarket Classic',
            'description' => 'The original WholeMarket presentation for your wholesale catalogue.',
            'badge' => 'CURRENT EDIT',
            'asset_path' => 'storefront',
            'hero_image' => 'saree.jpg',
            'hero_heading' => 'Your wholesale',
            'hero_emphasis' => 'collection.',
        ],
        self::VASTRA_EMERALD_TEMPLATE => [
            'label' => 'Vastra Emerald',
            'description' => 'An editorial emerald presentation with collection-led navigation.',
            'badge' => 'EMERALD EDIT',
            'asset_path' => 'templates/vastra-emerald',
            'hero_image' => 'saree.jpg',
            'hero_heading' => 'The timeless',
            'hero_emphasis' => 'edit.',
        ],
        self::ROYAL_NOIR_TEMPLATE => [
            'label' => 'Royal Noir',
            'description' => 'A cinematic black-and-gold storefront with image-led category panels.',
            'badge' => 'ROYAL EDIT',
            'asset_path' => 'templates/royal-noir',
            'hero_image' => 'saree.jpg',
            'hero_heading' => 'For collections with',
            'hero_emphasis' => 'presence.',
        ],
        self::ROSE_ATELIER_TEMPLATE => [
            'label' => 'Rose Atelier',
            'description' => 'A blush-and-ivory boutique with a soft editorial product collage.',
            'badge' => 'ATELIER EDIT',
            'asset_path' => 'templates/rose-atelier',
            'hero_image' => 'saree2.jpg',
            'hero_heading' => 'A little colour. A lot of',
            'hero_emphasis' => 'character.',
        ],
        self::INDIGO_EDIT_TEMPLATE => [
            'label' => 'Indigo Edit',
            'description' => 'A compact blue-and-white catalogue with a dedicated filter sidebar.',
            'badge' => 'INDIGO EDIT',
            'asset_path' => 'templates/indigo-edit',
            'hero_image' => 'saree1.jpg',
            'hero_heading' => 'Your next collection,',
            'hero_emphasis' => 'beautifully simple.',
        ],
        self::WHOLESALE_ATELIER_TEMPLATE => [
            'label' => 'Wholesale Atelier',
            'description' => 'A warm, wholesale-first catalogue with practical filters and direct buyer enquiries.',
            'badge' => 'NEW WHOLESALE',
            'asset_path' => 'templates/wholesaler-templates',
            'hero_image' => 'models/hero.jpg',
            'hero_heading' => 'Made for',
            'hero_emphasis' => 'serious sourcing.',
        ],
        self::ROYAL_DRAPE_TEMPLATE => [
            'label' => 'Royal Drape',
            'description' => 'A ceremonial burgundy salon with an arched textile hero and framed collection cards.',
            'badge' => 'ROYAL DRAPE',
            'asset_path' => 'templates/retailer-pack',
            'hero_image' => 'models/hero.jpg',
            'hero_heading' => 'A collection with',
            'hero_emphasis' => 'presence.',
        ],
        self::SILK_ATELIER_TEMPLATE => [
            'label' => 'Silk Atelier',
            'description' => 'A minimal editorial studio with an asymmetric split hero and spacious collection cards.',
            'badge' => 'SILK ATELIER',
            'asset_path' => 'templates/retailer-pack',
            'hero_image' => 'models/look-1.jpg',
            'hero_heading' => 'Quietly made for',
            'hero_emphasis' => 'everyday luxury.',
        ],
        self::HERITAGE_WEAVES_TEMPLATE => [
            'label' => 'Heritage Weaves',
            'description' => 'A warm craft journal with a patterned panorama and circular collection tiles.',
            'badge' => 'HERITAGE WEAVES',
            'asset_path' => 'templates/retailer-pack',
            'hero_image' => 'models/look-2.jpg',
            'hero_heading' => 'Woven with',
            'hero_emphasis' => 'a story.',
        ],
        self::IVORY_WEAVES_TEMPLATE => [
            'label' => 'Ivory Weaves',
            'description' => 'A calm, editorial saree atelier with rounded cards, forest-green accents and story-led browsing.',
            'badge' => 'IVORY WEAVES',
            'asset_path' => 'templates/ivory-weaves',
            'hero_image' => 'hero.png',
            'hero_heading' => 'Sarees for your',
            'hero_emphasis' => 'everyday poetry.',
        ],
        self::LASHKARAA_EDIT_TEMPLATE => [
            'label' => 'Lashkaraa Edit',
            'description' => 'A fashion-commerce inspired storefront with strong category navigation, editorial merchandising and mobile-first shopping.',
            'badge' => 'LUXE BAZAAR',
            'asset_path' => 'storefront',
            'hero_image' => 'saree.jpg',
            'hero_heading' => 'Wear your',
            'hero_emphasis' => 'story.',
        ],
        self::MAVURIS_EDIT_TEMPLATE => [
            'label' => 'Mavuris Edit',
            'description' => 'A clean artisanal saree storefront with campaign-led discovery, weave and fabric browsing, and editorial product storytelling.',
            'badge' => 'ARTISANAL SILKS',
            'asset_path' => 'storefront',
            'hero_image' => 'saree.jpg',
            'hero_heading' => 'Timeless elegance,',
            'hero_emphasis' => 'beautifully woven.',
        ],
        self::VARANASA_ATELIER_TEMPLATE => [
            'label' => 'Varanāsa Atelier',
            'description' => 'A heritage-led luxury salon with archival collections, atelier services and direct private-viewing enquiries.',
            'badge' => 'HAUTE HERITAGE',
            'asset_path' => 'storefront',
            'hero_image' => 'saree.jpg',
            'hero_heading' => 'Woven in eternity,',
            'hero_emphasis' => 'draped in majesty.',
        ],
        self::DRAAPE_RUNWAY_TEMPLATE => [
            'label' => 'Draape Runway',
            'description' => 'A high-contrast runway storefront with capsule drops, tactile product cards and modern saree styling.',
            'badge' => 'DRAAPE RUNWAY',
            'asset_path' => 'storefront',
            'hero_image' => 'saree.jpg',
            'hero_heading' => 'Not your',
            'hero_emphasis' => 'ordinary saree.',
        ],
        self::MEHFIL_BOUTIQUE_TEMPLATE => [
            'label' => 'Mehfil Boutique',
            'description' => 'A heritage editorial catalogue with atelier-led navigation, detailed product dossiers and direct buyer enquiries.',
            'badge' => 'MEHFIL ATELIER',
            'asset_path' => 'storefront',
            'hero_image' => 'saree.jpg',
            'hero_heading' => 'The royal',
            'hero_emphasis' => 'trousseau edit.',
        ],
        self::RANG_STUDIO_TEMPLATE => [
            'label' => 'Rang Studio',
            'description' => 'A couture-inspired saree studio with archival storytelling, craft-led browsing and clear wholesale enquiries.',
            'badge' => 'RANG STUDIO',
            'asset_path' => 'storefront',
            'hero_image' => 'saree.jpg',
            'hero_heading' => 'The poetry of',
            'hero_emphasis' => 'unbound drapes.',
        ],
        self::AAROHI_TEMPLATE => [
            'label' => 'AAROHI — Ethnic Fashion Boutique',
            'description' => 'A regal ethnicwear wholesale storefront with editorial drops, clear pack details and direct bulk enquiries.',
            'badge' => 'AAROHI ETHNICWEAR',
            'asset_path' => 'templates/aarohi-01',
            'hero_image' => 'thumbnail.png',
            'hero_heading' => 'Curated ethnic',
            'hero_emphasis' => 'wholesale style.',
        ],
        self::SHREE_TEMPLATE => [
            'label' => 'SHREE — Indian Ethnic Ready-to-Wear',
            'description' => 'A festive, editorial ethnicwear storefront with silhouette-led browsing, best deals and direct buyer enquiries.',
            'badge' => 'SHREE ETHNIC EDIT',
            'asset_path' => 'templates/shree-01',
            'hero_image' => 'thumbnail.png',
            'hero_heading' => 'Elegance in every',
            'hero_emphasis' => 'weave and flare.',
        ],
        self::ETHNIC_PLUS_TEMPLATE => [
            'label' => 'Ethnic Plus — Imperial Couture',
            'description' => 'A regal dress and occasionwear storefront with editorial collections, inclusive sizing and atelier-led discovery.',
            'badge' => 'IMPERIAL COUTURE',
            'asset_path' => 'templates/ethnic-plus-01',
            'hero_image' => 'hero.jpg',
            'hero_heading' => 'Dress for the',
            'hero_emphasis' => 'moment.',
        ],
        self::DRESS_ATELIER_TEMPLATE => [
            'label' => 'AAROHI Atelier — Quiet-Luxury Dress Boutique',
            'description' => 'A quiet-luxury atelier for Indian dresses, small-batch edits and confident wholesale sourcing.',
            'badge' => 'AAROHI ATELIER',
            'asset_path' => 'templates/dress-models',
            'hero_image' => 'dress-01.jpg',
            'hero_heading' => 'Dresses made for',
            'hero_emphasis' => 'the moments they remember.',
        ],
        self::SAANJ_RESORT_TEMPLATE => [
            'label' => 'SAANJ Resort — Light Layers Resortwear',
            'description' => 'A sun-washed resortwear storefront for natural linen, hand-loomed cotton and boutique-ready dress edits.',
            'badge' => 'SAANJ RESORT',
            'asset_path' => 'templates/dress-models',
            'hero_image' => 'dress-02.jpg',
            'hero_heading' => 'Light layers.',
            'hero_emphasis' => 'Long afternoons.',
        ],
        self::ZIVA_BRIDAL_TEMPLATE => [
            'label' => 'ZIVA Bridal Couture — Nocturnal Atelier',
            'description' => 'A cinematic bridal couture storefront for made-to-measure gowns, reception edits and boutique wholesale appointments.',
            'badge' => 'ZIVA BRIDAL COUTURE',
            'asset_path' => 'templates/dress-models',
            'hero_image' => 'dress-03.jpg',
            'hero_heading' => 'Made for',
            'hero_emphasis' => 'the entrance.',
        ],
        self::BOTANICA_EDIT_TEMPLATE => [
            'label' => 'BOTANICA EDIT — Botanical Occasionwear Wholesale',
            'description' => 'A botanical editorial wholesale storefront for floral occasionwear, boutique-ready capsules and clear trade enquiries.',
            'badge' => 'BOTANICA EDIT',
            'asset_path' => 'templates/dress-models',
            'hero_image' => 'dress-04.jpg',
            'hero_heading' => 'Botanical eveningwear,',
            'hero_emphasis' => 'tailored for boutiques.',
        ],
    ];

    /** @var array<string, 'sarees'|'dresses'> */
    private const TEMPLATE_CATEGORIES = [
        self::DEFAULT_TEMPLATE => 'sarees',
        self::VASTRA_EMERALD_TEMPLATE => 'sarees',
        self::ROYAL_NOIR_TEMPLATE => 'sarees',
        self::ROSE_ATELIER_TEMPLATE => 'sarees',
        self::INDIGO_EDIT_TEMPLATE => 'sarees',
        self::WHOLESALE_ATELIER_TEMPLATE => 'sarees',
        self::ROYAL_DRAPE_TEMPLATE => 'sarees',
        self::SILK_ATELIER_TEMPLATE => 'sarees',
        self::HERITAGE_WEAVES_TEMPLATE => 'sarees',
        self::IVORY_WEAVES_TEMPLATE => 'sarees',
        self::LASHKARAA_EDIT_TEMPLATE => 'sarees',
        self::MAVURIS_EDIT_TEMPLATE => 'sarees',
        self::VARANASA_ATELIER_TEMPLATE => 'sarees',
        self::DRAAPE_RUNWAY_TEMPLATE => 'sarees',
        self::MEHFIL_BOUTIQUE_TEMPLATE => 'sarees',
        self::RANG_STUDIO_TEMPLATE => 'sarees',
        self::AAROHI_TEMPLATE => 'dresses',
        self::SHREE_TEMPLATE => 'dresses',
        self::ETHNIC_PLUS_TEMPLATE => 'dresses',
        self::DRESS_ATELIER_TEMPLATE => 'dresses',
        self::SAANJ_RESORT_TEMPLATE => 'dresses',
        self::ZIVA_BRIDAL_TEMPLATE => 'dresses',
        self::BOTANICA_EDIT_TEMPLATE => 'dresses',
    ];

    protected $attributes = [
        'template' => self::DEFAULT_TEMPLATE,
    ];

    protected $fillable = ['user_id', 'name', 'slug', 'status', 'type', 'template', 'market_category', 'logo_path', 'banner_path', 'description', 'address', 'google_maps_url', 'shop_number', 'opening_hours', 'phone', 'whatsapp', 'email', 'instagram_url', 'facebook_url', 'seo_title', 'seo_description', 'category_limit', 'product_limit', 'product_image_limit', 'approved_at', 'suspended_at', 'suspension_reason', 'storage_quota_bytes', 'storage_used_bytes'];

    protected function casts(): array
    {
        return [
            'approved_at' => 'datetime',
            'suspended_at' => 'datetime',
        ];
    }

    /** @return array<string, string> */
    public static function templates(): array
    {
        return self::TEMPLATES;
    }

    /** @return array<string, array{label: string, description: string, badge: string, asset_path: string, hero_image: string, hero_heading: string, hero_emphasis: string}> */
    public static function templateDetails(): array
    {
        return self::TEMPLATE_DETAILS;
    }

    /** @return array<string, 'sarees'|'dresses'> */
    public static function templateCategories(): array
    {
        return self::TEMPLATE_CATEGORIES;
    }

    public static function supportsTemplate(string $template): bool
    {
        return array_key_exists($template, self::TEMPLATES);
    }

    /** @return array<string, string> */
    public static function templatesForType(string $shopType): array
    {
        $keys = match ($shopType) {
            'retailer' => [
                self::DEFAULT_TEMPLATE,
                self::WHOLESALE_ATELIER_TEMPLATE,
                self::ROYAL_DRAPE_TEMPLATE,
                self::SILK_ATELIER_TEMPLATE,
                self::HERITAGE_WEAVES_TEMPLATE,
                self::IVORY_WEAVES_TEMPLATE,
                self::LASHKARAA_EDIT_TEMPLATE,
                self::MAVURIS_EDIT_TEMPLATE,
                self::VARANASA_ATELIER_TEMPLATE,
                self::DRAAPE_RUNWAY_TEMPLATE,
                self::MEHFIL_BOUTIQUE_TEMPLATE,
                self::RANG_STUDIO_TEMPLATE,
                self::AAROHI_TEMPLATE,
                self::SHREE_TEMPLATE,
                self::ETHNIC_PLUS_TEMPLATE,
                self::DRESS_ATELIER_TEMPLATE,
                self::SAANJ_RESORT_TEMPLATE,
                self::ZIVA_BRIDAL_TEMPLATE,
                self::BOTANICA_EDIT_TEMPLATE,
            ],
            'wholesaler' => array_values(array_diff(array_keys(self::TEMPLATES), [
                self::ROYAL_DRAPE_TEMPLATE,
                self::SILK_ATELIER_TEMPLATE,
                self::HERITAGE_WEAVES_TEMPLATE,
            ])),
            default => array_keys(self::TEMPLATES),
        };

        return array_intersect_key(self::TEMPLATES, array_flip($keys));
    }

    public static function supportsTemplateForType(string $template, string $shopType): bool
    {
        return array_key_exists($template, self::templatesForType($shopType));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public static function storefrontViewFor(string $template): string
    {
        return match ($template) {
            self::VASTRA_EMERALD_TEMPLATE => 'shop.vastra-emerald',
            self::ROYAL_NOIR_TEMPLATE, self::ROSE_ATELIER_TEMPLATE, self::INDIGO_EDIT_TEMPLATE => 'shop.saree-template-pack',
            self::WHOLESALE_ATELIER_TEMPLATE => 'shop.wholesaler-templates',
            self::ROYAL_DRAPE_TEMPLATE, self::SILK_ATELIER_TEMPLATE, self::HERITAGE_WEAVES_TEMPLATE => 'shop.retailer-template-pack',
            self::IVORY_WEAVES_TEMPLATE => 'shop.ivory-weaves',
            self::LASHKARAA_EDIT_TEMPLATE => 'shop.lashkaraa-edit',
            self::MAVURIS_EDIT_TEMPLATE => 'shop.mavuris-edit',
            self::VARANASA_ATELIER_TEMPLATE => 'shop.varanasa-atelier',
            self::DRAAPE_RUNWAY_TEMPLATE => 'shop.draape-runway',
            self::MEHFIL_BOUTIQUE_TEMPLATE => 'shop.mehfil-boutique',
            self::RANG_STUDIO_TEMPLATE => 'shop.rang-studio',
            self::AAROHI_TEMPLATE => 'shop.aarohi-atelier',
            self::SHREE_TEMPLATE => 'shop.shree-01',
            self::ETHNIC_PLUS_TEMPLATE => 'shop.ethnic-plus-01',
            self::DRESS_ATELIER_TEMPLATE => 'shop.aarohi-atelier',
            self::SAANJ_RESORT_TEMPLATE => 'shop.saanj-resort',
            self::ZIVA_BRIDAL_TEMPLATE => 'shop.ziva-bridal',
            self::BOTANICA_EDIT_TEMPLATE => 'shop.botanica-edit',
            default => 'shop.show',
        };
    }

    public static function productStorefrontViewFor(string $template): string
    {
        return match ($template) {
            self::VASTRA_EMERALD_TEMPLATE => 'shop.vastra-emerald-product',
            self::ROYAL_NOIR_TEMPLATE, self::ROSE_ATELIER_TEMPLATE, self::INDIGO_EDIT_TEMPLATE => 'shop.saree-template-pack-product',
            self::WHOLESALE_ATELIER_TEMPLATE => 'shop.wholesaler-templates-product',
            self::ROYAL_DRAPE_TEMPLATE, self::SILK_ATELIER_TEMPLATE, self::HERITAGE_WEAVES_TEMPLATE => 'shop.retailer-template-pack-product',
            self::IVORY_WEAVES_TEMPLATE => 'shop.ivory-weaves-product',
            self::LASHKARAA_EDIT_TEMPLATE => 'shop.lashkaraa-edit-product',
            self::MAVURIS_EDIT_TEMPLATE => 'shop.mavuris-edit-product',
            self::VARANASA_ATELIER_TEMPLATE => 'shop.varanasa-atelier-product',
            self::DRAAPE_RUNWAY_TEMPLATE => 'shop.draape-runway-product',
            self::MEHFIL_BOUTIQUE_TEMPLATE => 'shop.mehfil-boutique-product',
            self::RANG_STUDIO_TEMPLATE => 'shop.rang-studio-product',
            self::AAROHI_TEMPLATE => 'shop.aarohi-01-product',
            self::SHREE_TEMPLATE => 'shop.shree-01-product',
            self::ETHNIC_PLUS_TEMPLATE => 'shop.ethnic-plus-01-product',
            self::DRESS_ATELIER_TEMPLATE => 'shop.aarohi-01-product',
            self::SAANJ_RESORT_TEMPLATE => 'shop.aarohi-01-product',
            self::ZIVA_BRIDAL_TEMPLATE => 'shop.aarohi-01-product',
            self::BOTANICA_EDIT_TEMPLATE => 'shop.aarohi-01-product',
            default => 'shop.product',
        };
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(ShopMembership::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'shop_memberships')
            ->withPivot(['role', 'capabilities'])
            ->withTimestamps();
    }

    public function settings(): HasOne
    {
        return $this->hasOne(ShopSetting::class);
    }

    public function redirects(): HasMany
    {
        return $this->hasMany(ShopRedirect::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function sponsorships(): HasMany
    {
        return $this->hasMany(Sponsorship::class, 'sponsor_shop_id');
    }

    public function sponsorship(): HasOne
    {
        return $this->hasOne(Sponsorship::class, 'retailer_shop_id');
    }

    public function enquiries(): HasMany
    {
        return $this->hasMany(Enquiry::class);
    }

    public function categories(): HasMany
    {
        return $this->hasMany(Category::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', 'active');
    }

    public function scopeOfType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function isWholesaler(): bool
    {
        return $this->type === 'wholesaler';
    }

    public function isRetailer(): bool
    {
        return $this->type === 'retailer';
    }

    public function publicRouteName(): string
    {
        return $this->isRetailer() ? 'retailer.shops.show' : 'shops.show';
    }

    /**
     * @param  array<string, scalar|null>  $query
     */
    public function publicUrl(array $query = []): string
    {
        return route($this->publicRouteName(), array_merge(['shop' => $this], $query));
    }

    public function productRouteName(): string
    {
        return $this->isRetailer() ? 'retailer.shops.products.show' : 'shops.products.show';
    }

    public function productUrl(Product $product): string
    {
        return route($this->productRouteName(), ['shop' => $this, 'product' => $product]);
    }

    public function membershipFor(User $user): ?ShopMembership
    {
        return $this->memberships()->where('user_id', $user->id)->first();
    }

    public function isPubliclyVisible(?CarbonInterface $at = null): bool
    {
        $at ??= now();

        if ($this->status !== 'active' || $this->approved_at === null || $this->suspended_at !== null) {
            return false;
        }

        $subscriptions = $this->relationLoaded('subscriptions')
            ? $this->subscriptions
            : $this->subscriptions()->with('planVersion')->get();

        if ($subscriptions->isEmpty()) {
            return true;
        }

        return $subscriptions->contains(fn (Subscription $subscription): bool => $subscription->hasAccess($at));
    }

    /**
     * @return array<string, mixed>
     */
    public function entitlementLimits(?CarbonInterface $at = null): array
    {
        $fallback = [
            'product_limit' => $this->product_limit,
            'category_limit' => $this->category_limit,
            'product_image_limit' => $this->product_image_limit,
            'template_keys' => array_keys(self::templates()),
            'staff_limit' => 0,
            'sponsored_retailer_limit' => 0,
        ];
        $subscription = $this->subscriptions()
            ->with('planVersion')
            ->latest('paid_through_at')
            ->get()
            ->first(fn (Subscription $candidate): bool => $candidate->hasAccess($at));

        if ($subscription === null) {
            return $fallback;
        }

        return array_replace($fallback, $subscription->planVersion?->limits ?? [], $subscription->overrides ?? []);
    }

    public function storefrontTemplate(): string
    {
        $template = $this->relationLoaded('settings')
            ? $this->settings?->template_key
            : $this->settings()->value('template_key');

        $template ??= $this->template;

        return self::supportsTemplateForType($template, $this->type) ? $template : self::DEFAULT_TEMPLATE;
    }
}
