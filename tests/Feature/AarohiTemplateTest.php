<?php

namespace Tests\Feature;

use App\Models\Shop;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AarohiTemplateTest extends TestCase
{
    use RefreshDatabase;

    public function test_design_studio_groups_saree_and_dress_templates_without_changing_existing_ids(): void
    {
        $owner = User::factory()->create(['role' => 'retailer']);
        $shop = Shop::factory()->for($owner)->active()->create([
            'type' => 'retailer',
            'name' => 'Aarohi Test Boutique',
            'slug' => 'aarohi-test-boutique',
        ]);
        $shop->settings()->create(['template_key' => Shop::DEFAULT_TEMPLATE]);

        $this->actingAs($owner)
            ->get(route('seller.design'))
            ->assertOk()
            ->assertSeeText('Saree Templates')
            ->assertSeeText('Dress Templates')
            ->assertSeeText('AAROHI — Ethnic Fashion Boutique')
            ->assertSeeText('AAROHI Atelier — Quiet-Luxury Dress Boutique')
            ->assertSeeText('SAANJ Resort — Light Layers Resortwear')
            ->assertSeeText('ZIVA Bridal Couture — Nocturnal Atelier')
            ->assertSeeText('SHREE — Indian Ethnic Ready-to-Wear')
            ->assertSeeText('Ethnic Plus — Imperial Couture')
            ->assertSee('data-template-category="dresses"', false)
            ->assertSee('data-template-category="sarees"', false);

        $this->assertSame('sarees', Shop::templateCategories()[Shop::DEFAULT_TEMPLATE]);
        $this->assertSame('dresses', Shop::templateCategories()[Shop::AAROHI_TEMPLATE]);
        $this->assertSame('dresses', Shop::templateCategories()[Shop::SHREE_TEMPLATE]);
        $this->assertSame('dresses', Shop::templateCategories()[Shop::ETHNIC_PLUS_TEMPLATE]);
        $this->assertSame('dresses', Shop::templateCategories()[Shop::DRESS_ATELIER_TEMPLATE]);
        $this->assertSame('dresses', Shop::templateCategories()[Shop::SAANJ_RESORT_TEMPLATE]);
        $this->assertSame('dresses', Shop::templateCategories()[Shop::ZIVA_BRIDAL_TEMPLATE]);
    }

    public function test_every_dress_template_exposes_the_dashboard_whatsapp_number(): void
    {
        foreach (array_keys(array_filter(
            Shop::templateCategories(),
            fn (string $category): bool => $category === 'dresses',
        )) as $index => $template) {
            $owner = User::factory()->create(['role' => 'retailer']);
            $shop = Shop::factory()->for($owner)->active()->create([
                'type' => 'retailer',
                'name' => 'Dress WhatsApp Test '.$index,
                'slug' => 'dress-whatsapp-test-'.$index,
                'template' => $template,
                'whatsapp' => '+91 (98765) 43210',
            ]);
            $shop->settings()->create(['template_key' => $template]);

            $this->get(route('retailer.shops.show', $shop))
                ->assertOk()
                ->assertSee('https://wa.me/919876543210', false)
                ->assertSee('wm-whatsapp-float', false);
        }
    }

    public function test_aarohi_renders_live_catalogue_for_retailers_and_wholesalers(): void
    {
        foreach (['retailer', 'wholesaler'] as $type) {
            $owner = User::factory()->create(['role' => $type]);
            $shop = Shop::factory()->for($owner)->active()->create([
                'type' => $type,
                'name' => 'Aarohi '.$type,
                'slug' => 'aarohi-'.$type,
                'template' => Shop::AAROHI_TEMPLATE,
            ]);
            $shop->settings()->create(['template_key' => Shop::AAROHI_TEMPLATE]);
            $category = $shop->categories()->create(['name' => 'Maxi Dresses', 'slug' => 'maxi-dresses']);
            $product = $shop->products()->create([
                'category_id' => $category->id,
                'name' => 'Gulmohar Tiered Dress',
                'slug' => 'gulmohar-tiered-dress-'.$type,
                'code' => 'AR-'.$type,
                'wholesale_price' => 1299,
                'minimum_order_quantity' => 6,
                'pack_size' => 'Set of 6',
                'availability' => 'available',
            ]);

            $this->get(route($type === 'retailer' ? 'retailer.shops.show' : 'shops.show', $shop))
                ->assertOk()
                ->assertSeeText('Gulmohar Tiered Dress')
                ->assertSeeText('Maxi Dresses')
                ->assertSeeText('AAROHI — Ethnic Fashion Boutique');

            $this->get(route($type === 'retailer' ? 'retailer.shops.products.show' : 'shops.products.show', [$shop, $product]))
                ->assertOk()
                ->assertSeeText('Gulmohar Tiered Dress')
                ->assertSeeText('Set of 6');
        }
    }

    public function test_dress_01_is_available_to_both_business_types_and_renders_stitch_direction(): void
    {
        $this->assertTrue(Shop::supportsTemplateForType(Shop::DRESS_ATELIER_TEMPLATE, 'retailer'));
        $this->assertTrue(Shop::supportsTemplateForType(Shop::DRESS_ATELIER_TEMPLATE, 'wholesaler'));
        $this->assertSame('shop.aarohi-atelier', Shop::storefrontViewFor(Shop::DRESS_ATELIER_TEMPLATE));
        $this->assertSame('shop.aarohi-01-product', Shop::productStorefrontViewFor(Shop::DRESS_ATELIER_TEMPLATE));

        $owner = User::factory()->create(['role' => 'retailer']);
        $shop = Shop::factory()->for($owner)->active()->create([
            'type' => 'retailer',
            'name' => 'Atelier Dress Test',
            'slug' => 'atelier-dress-test',
            'template' => Shop::DRESS_ATELIER_TEMPLATE,
        ]);
        $shop->settings()->create(['template_key' => Shop::DRESS_ATELIER_TEMPLATE]);

        $this->get(route('retailer.shops.show', $shop))
            ->assertOk()
            ->assertSeeText('Dresses made for the')
            ->assertSeeText('moments they remember.')
            ->assertSeeText('AAROHI Atelier — Quiet-Luxury Dress Boutique');
    }

    public function test_saanj_resort_is_available_to_both_business_types_and_renders_resort_direction(): void
    {
        $this->assertTrue(Shop::supportsTemplateForType(Shop::SAANJ_RESORT_TEMPLATE, 'retailer'));
        $this->assertTrue(Shop::supportsTemplateForType(Shop::SAANJ_RESORT_TEMPLATE, 'wholesaler'));
        $this->assertSame('shop.saanj-resort', Shop::storefrontViewFor(Shop::SAANJ_RESORT_TEMPLATE));
        $this->assertSame('shop.aarohi-01-product', Shop::productStorefrontViewFor(Shop::SAANJ_RESORT_TEMPLATE));

        $owner = User::factory()->create(['role' => 'retailer']);
        $shop = Shop::factory()->for($owner)->active()->create([
            'type' => 'retailer',
            'name' => 'Saanj Resort Test',
            'slug' => 'saanj-resort-test',
            'template' => Shop::SAANJ_RESORT_TEMPLATE,
        ]);
        $shop->settings()->create(['template_key' => Shop::SAANJ_RESORT_TEMPLATE]);

        $this->get(route('retailer.shops.show', $shop))
            ->assertOk()
            ->assertSeeText('Light layers. Long afternoons.')
            ->assertSeeText('Natural weaves, shaped by climate')
            ->assertSeeText('SAANJ Resort — Light Layers Resortwear');
    }

    public function test_ziva_bridal_is_available_to_both_business_types_and_renders_couture_direction(): void
    {
        $this->assertTrue(Shop::supportsTemplateForType(Shop::ZIVA_BRIDAL_TEMPLATE, 'retailer'));
        $this->assertTrue(Shop::supportsTemplateForType(Shop::ZIVA_BRIDAL_TEMPLATE, 'wholesaler'));
        $this->assertSame('shop.ziva-bridal', Shop::storefrontViewFor(Shop::ZIVA_BRIDAL_TEMPLATE));
        $this->assertSame('shop.aarohi-01-product', Shop::productStorefrontViewFor(Shop::ZIVA_BRIDAL_TEMPLATE));

        $owner = User::factory()->create(['role' => 'retailer']);
        $shop = Shop::factory()->for($owner)->active()->create([
            'type' => 'retailer',
            'name' => 'Ziva Bridal Test',
            'slug' => 'ziva-bridal-test',
            'template' => Shop::ZIVA_BRIDAL_TEMPLATE,
        ]);
        $shop->settings()->create(['template_key' => Shop::ZIVA_BRIDAL_TEMPLATE]);

        $this->get(route('retailer.shops.show', $shop))
            ->assertOk()
            ->assertSeeText('Made for')
            ->assertSeeText('the entrance.')
            ->assertSeeText('The Reception Edit')
            ->assertSeeText('ZIVA Bridal Couture — Nocturnal Atelier');
    }

    public function test_botanica_edit_is_available_to_both_business_types_and_renders_trade_catalogue(): void
    {
        $this->assertTrue(Shop::supportsTemplateForType(Shop::BOTANICA_EDIT_TEMPLATE, 'retailer'));
        $this->assertTrue(Shop::supportsTemplateForType(Shop::BOTANICA_EDIT_TEMPLATE, 'wholesaler'));
        $this->assertSame('dresses', Shop::templateCategories()[Shop::BOTANICA_EDIT_TEMPLATE]);
        $this->assertSame('shop.botanica-edit', Shop::storefrontViewFor(Shop::BOTANICA_EDIT_TEMPLATE));
        $this->assertSame('shop.aarohi-01-product', Shop::productStorefrontViewFor(Shop::BOTANICA_EDIT_TEMPLATE));

        $owner = User::factory()->create(['role' => 'retailer']);
        $shop = Shop::factory()->for($owner)->active()->create([
            'type' => 'retailer',
            'name' => 'Botanica Test Boutique',
            'slug' => 'botanica-test-boutique',
            'template' => Shop::BOTANICA_EDIT_TEMPLATE,
        ]);
        $shop->settings()->create(['template_key' => Shop::BOTANICA_EDIT_TEMPLATE]);
        $category = $shop->categories()->create(['name' => 'Floral Occasionwear', 'slug' => 'floral-occasionwear']);
        $shop->products()->create([
            'category_id' => $category->id,
            'name' => 'Camellia Organza Dress',
            'slug' => 'camellia-organza-dress',
            'code' => 'BE-101',
            'wholesale_price' => 1899,
            'minimum_order_quantity' => 6,
            'pack_size' => 'Set of 6',
            'availability' => 'available',
        ]);

        $this->get(route('retailer.shops.show', $shop))
            ->assertOk()
            ->assertSeeText('Botanical eveningwear')
            ->assertSeeText('Wholesale key styles')
            ->assertSeeText('Camellia Organza Dress')
            ->assertSeeText('BOTANICA EDIT — Botanical Occasionwear Wholesale');
    }

    public function test_shree_renders_live_catalogue_for_retailers_and_wholesalers(): void
    {
        foreach (['retailer', 'wholesaler'] as $type) {
            $owner = User::factory()->create(['role' => $type]);
            $shop = Shop::factory()->for($owner)->active()->create([
                'type' => $type,
                'name' => 'Shree '.$type,
                'slug' => 'shree-'.$type,
                'template' => Shop::SHREE_TEMPLATE,
            ]);
            $shop->settings()->create(['template_key' => Shop::SHREE_TEMPLATE]);
            $category = $shop->categories()->create(['name' => 'Festive Co-ords', 'slug' => 'festive-co-ords']);
            $product = $shop->products()->create([
                'category_id' => $category->id,
                'name' => 'Marigold Chanderi Set',
                'slug' => 'marigold-chanderi-set-'.$type,
                'code' => 'SH-'.$type,
                'wholesale_price' => 1599,
                'minimum_order_quantity' => 4,
                'pack_size' => 'Set of 4',
                'availability' => 'available',
            ]);

            $this->get(route($type === 'retailer' ? 'retailer.shops.show' : 'shops.show', $shop))
                ->assertOk()
                ->assertSeeText('Marigold Chanderi Set')
                ->assertSeeText('Festive Co-ords')
                ->assertSeeText('SHREE — Indian Ethnic Ready-to-Wear');

            $this->get(route($type === 'retailer' ? 'retailer.shops.products.show' : 'shops.products.show', [$shop, $product]))
                ->assertOk()
                ->assertSeeText('Marigold Chanderi Set')
                ->assertSeeText('Set of 4');
        }
    }

    public function test_ethnic_plus_renders_live_catalogue_for_retailers_and_wholesalers(): void
    {
        foreach (['retailer', 'wholesaler'] as $type) {
            $owner = User::factory()->create(['role' => $type]);
            $shop = Shop::factory()->for($owner)->active()->create([
                'type' => $type,
                'name' => 'Ethnic Plus '.$type,
                'slug' => 'ethnic-plus-'.$type,
                'template' => Shop::ETHNIC_PLUS_TEMPLATE,
            ]);
            $shop->settings()->create(['template_key' => Shop::ETHNIC_PLUS_TEMPLATE]);
            $category = $shop->categories()->create(['name' => 'Occasion Dresses', 'slug' => 'occasion-dresses']);
            $product = $shop->products()->create([
                'category_id' => $category->id,
                'name' => 'Imperial Ruby Anarkali',
                'slug' => 'imperial-ruby-anarkali-'.$type,
                'code' => 'EP-'.$type,
                'wholesale_price' => 2499,
                'minimum_order_quantity' => 3,
                'pack_size' => 'Set of 3',
                'availability' => 'available',
            ]);

            $this->get(route($type === 'retailer' ? 'retailer.shops.show' : 'shops.show', $shop))
                ->assertOk()
                ->assertSeeText('Imperial Ruby Anarkali')
                ->assertSeeText('Occasion Dresses')
                ->assertSeeText('Ethnic Plus — Imperial Couture');

            $this->get(route($type === 'retailer' ? 'retailer.shops.products.show' : 'shops.products.show', [$shop, $product]))
                ->assertOk()
                ->assertSeeText('Imperial Ruby Anarkali')
                ->assertSeeText('Set of 3');
        }
    }
}
