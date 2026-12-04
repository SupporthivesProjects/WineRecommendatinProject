<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Store Parent (main manager) switches for the three analytics sections.
 * They start switched off for every store.
 */
return new class extends Migration
{
    private const FEATURES = [
        'analytics_admin' => 'Analytics - Admin',
        'analytics_inventory' => 'Analytics - Inventory Intelligence',
        'analytics_customer' => 'Analytics - Customer Preference',
    ];

    public function up(): void
    {
        $storeIds = DB::table('stores')->pluck('id');

        foreach (self::FEATURES as $key => $name) {
            DB::table('features')->insertOrIgnore([
                'name' => $name,
                'key' => $key,
                'description' => 'Shows this analytics section to the store\'s main manager.',
                'status' => 1,
                'user_type' => 'parent',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $featureId = DB::table('features')->where('key', $key)->value('id');

            foreach ($storeIds as $storeId) {
                DB::table('store_parent_features')->insertOrIgnore([
                    'store_id' => $storeId,
                    'feature_id' => $featureId,
                    'enabled' => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        DB::table('features')->whereIn('key', array_keys(self::FEATURES))->delete();
    }
};
