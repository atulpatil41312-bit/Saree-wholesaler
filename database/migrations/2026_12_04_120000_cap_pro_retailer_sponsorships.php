<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Cap existing Pro plan versions at ten active retailer sponsorships.
     *
     * Existing subscriptions point at stored plan versions, so changing the
     * config default alone would leave earlier 20-slot versions active.
     */
    public function up(): void
    {
        $proPlanId = DB::table('plans')->where('key', 'pro')->value('id');

        if ($proPlanId === null) {
            return;
        }

        DB::table('plan_versions')->where('plan_id', $proPlanId)->get()->each(function (object $version): void {
            $limits = json_decode((string) $version->limits, true);

            if (! is_array($limits) || ! isset($limits['sponsored_retailer_limit'])) {
                return;
            }

            $currentLimit = (int) $limits['sponsored_retailer_limit'];

            if ($currentLimit <= 10) {
                return;
            }

            $limits['sponsored_retailer_limit'] = 10;

            DB::table('plan_versions')->where('id', $version->id)->update([
                'limits' => json_encode($limits),
                'updated_at' => now(),
            ]);
        });
    }

    /**
     * Restore the previous twenty-slot Pro entitlement when rolling back.
     */
    public function down(): void
    {
        $proPlanId = DB::table('plans')->where('key', 'pro')->value('id');

        if ($proPlanId === null) {
            return;
        }

        DB::table('plan_versions')->where('plan_id', $proPlanId)->get()->each(function (object $version): void {
            $limits = json_decode((string) $version->limits, true);

            if (! is_array($limits) || ! isset($limits['sponsored_retailer_limit'])) {
                return;
            }

            $limits['sponsored_retailer_limit'] = 20;

            DB::table('plan_versions')->where('id', $version->id)->update([
                'limits' => json_encode($limits),
                'updated_at' => now(),
            ]);
        });
    }
};
