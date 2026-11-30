<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $now = now();

        DB::table('templates')->updateOrInsert(
            ['key' => 'dress-03'],
            [
                'name' => 'ZIVA Bridal Couture — Nocturnal Atelier',
                'shop_type' => null,
                'category' => 'dresses',
                'is_active' => true,
                'sort_order' => 105,
                'configuration' => json_encode([
                    'source' => 'stitch_ziva_bridal_couture_storefront',
                    'business_types' => ['retailer', 'wholesaler'],
                ]),
                'created_at' => $now,
                'updated_at' => $now,
            ],
        );

        $planIds = DB::table('plans')->whereIn('shop_type', ['wholesaler', 'retailer'])->pluck('id');
        DB::table('plan_versions')
            ->whereIn('plan_id', $planIds)
            ->whereNotNull('template_keys')
            ->get(['id', 'template_keys'])
            ->each(function (object $version): void {
                $keys = json_decode((string) $version->template_keys, true);

                if (! is_array($keys) || in_array('dress-03', $keys, true)) {
                    return;
                }

                DB::table('plan_versions')->where('id', $version->id)->update([
                    'template_keys' => json_encode([...$keys, 'dress-03']),
                    'updated_at' => now(),
                ]);
            });
    }

    public function down(): void
    {
        DB::table('templates')->where('key', 'dress-03')->delete();

        DB::table('plan_versions')
            ->whereNotNull('template_keys')
            ->get(['id', 'template_keys'])
            ->each(function (object $version): void {
                $keys = json_decode((string) $version->template_keys, true);

                if (! is_array($keys) || ! in_array('dress-03', $keys, true)) {
                    return;
                }

                DB::table('plan_versions')->where('id', $version->id)->update([
                    'template_keys' => json_encode(array_values(array_diff($keys, ['dress-03']))),
                    'updated_at' => now(),
                ]);
            });
    }
};
