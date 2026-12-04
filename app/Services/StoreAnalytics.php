<?php

namespace App\Services;

use App\Http\Controllers\Admin\CustomerPreferenceAnalyticsController as Preferences;
use App\Http\Controllers\Admin\StoreAnalyticsController as Sales;
use App\Models\Store;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Analytics for one store, grouped into the three sections shown on screen.
 * Used by the admin store page, the main manager's page and both Excel reports.
 */
class StoreAnalytics
{
    public const ADMIN = 'admin';
    public const INVENTORY = 'inventory';
    public const CUSTOMER = 'customer';

    /** Section => key of the Store Parent feature that switches it on. */
    public const FEATURE_KEYS = [
        self::ADMIN => 'analytics_admin',
        self::INVENTORY => 'analytics_inventory',
        self::CUSTOMER => 'analytics_customer',
    ];

    /** The earlier single on/off switch, replaced by the three above. */
    public const OLD_FEATURE_KEY = 'analytics';

    /** Sections the store's main manager may see. */
    public static function enabledSections(Store $store): array
    {
        $enabledKeys = DB::table('store_parent_features')
            ->join('features', 'features.id', '=', 'store_parent_features.feature_id')
            ->where('store_parent_features.store_id', $store->id)
            ->where('store_parent_features.enabled', 1)
            ->where('features.status', 1)
            ->pluck('features.key')
            ->all();

        return array_keys(array_intersect(self::FEATURE_KEYS, $enabledKeys));
    }

    /** Data for a page: a value that cannot be loaded is logged and left empty. */
    public static function load(Store $store, $range = 'all', ?array $sections = null): array
    {
        return self::collectData($store, $range, $sections, false);
    }

    /** Data for a report: fails instead of producing a report with missing numbers. */
    public static function loadOrFail(Store $store, $range = 'all', ?array $sections = null): array
    {
        return self::collectData($store, $range, $sections, true);
    }

    private static function collectData(Store $store, $range, ?array $sections, bool $strict): array
    {
        // Sales are stored against the store manager; a store can have more than one
        $managerIds = $store->users()->where('role', 'store_manager')->pluck('id')->all();
        $loaders = array_merge(...array_values(array_intersect_key(
            self::loaders($store->id, $managerIds, $range),
            array_flip($sections ?? array_keys(self::FEATURE_KEYS))
        )) ?: [[]]);

        $data = [];

        foreach ($loaders as $name => $loader) {
            $data[$name] = in_array($name, ['analyticsSummary', 'questionnaireStats', 'budgetStats']) ? [] : collect();

            if (!$managerIds) {
                continue;
            }

            try {
                $data[$name] = $loader();
            } catch (\Throwable $e) {
                if ($strict) {
                    throw $e;
                }

                Log::error('Store analytics failed', [
                    'store_id' => $store->id,
                    'value' => $name,
                    'message' => $e->getMessage(),
                ]);
            }
        }

        return $data;
    }

    private static function loaders(int $storeId, array $managerIds, $range): array
    {
        return [
            self::ADMIN => [
                'analyticsSummary' => fn () => Sales::getStoreSummary($managerIds, $range),
                'topSellingWines' => fn () => Sales::getTopSellingWines($managerIds, $range),
                'revenueTrend' => fn () => Sales::getRevenueTrend($managerIds, $range),
                'wineTypeDistribution' => fn () => Sales::getWineTypeDistribution($managerIds, $range),
                'countryDistribution' => fn () => Sales::getCountryDistribution($managerIds, $range),
            ],
            self::INVENTORY => [
                'slowMovingWines' => fn () => Sales::getSlowMovingWines($managerIds, $range),
                'lowStockWines' => fn () => Sales::getLowStockWines($managerIds),
                'highStockLowMovement' => fn () => Sales::getHighStockLowMovement($managerIds, $range),
                'priceBandAnalytics' => fn () => Sales::getPriceBandAnalytics($managerIds, $range),
                'domesticImportedSplit' => fn () => Sales::getDomesticImportedSplit($managerIds, $range),
                'averageBottleValueTrend' => fn () => Sales::getAverageBottleValueTrend($managerIds, $range),
                'reorderAttentionList' => fn () => Sales::getReorderAttentionList($managerIds, $range),
                'promotionList' => fn () => Sales::getPromotionList($managerIds, $range),
            ],
            self::CUSTOMER => [
                'questionnaireStats' => fn () => Preferences::getQuestionnaireStats($storeId, $range),
                'questionnaireUsage' => fn () => Preferences::getQuestionnaireUsage($storeId, $range),
                'wineTypePreferences' => fn () => Preferences::getWineTypePreferences($storeId, $range),
                'countryPreferences' => fn () => Preferences::getCountryPreferences($storeId, $range),
                'budgetDistribution' => fn () => Preferences::getBudgetDistribution($storeId, $range),
                'occasionPreferences' => fn () => Preferences::getOccasionPreferences($storeId, $range),
                'tastePreferences' => fn () => Preferences::getTastePreferences($storeId, $range),
                'topVarieties' => fn () => Preferences::getTopVarieties($storeId, $range),
                'budgetStats' => fn () => Preferences::getBudgetStats($storeId, $range),
                'occasionBudgetPreferences' => fn () => Preferences::getOccasionBudgetPreferences($storeId, $range),
            ],
        ];
    }
}
