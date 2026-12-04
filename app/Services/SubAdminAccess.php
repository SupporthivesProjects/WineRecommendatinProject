<?php

namespace App\Services;

use App\Models\SubadminFeaturePermission;
use App\Models\User;
use Illuminate\Http\Request;

/**
 * Which admin pages a sub-admin may use, from the permissions ticked for them
 * (the same ones that decide their sidebar links). Anything not listed here is
 * for full admins only.
 */
class SubAdminAccess
{
    /** Path => permissions that open it. The first matching line decides. */
    private const PAGES = [
        'admin/dashboard' => ['dashboard'],

        'admin/products/cheese*' => ['cheese_products'],
        'admin/cheese-products*' => ['cheese_products'],
        'admin/api/cheese-products/*' => ['cheese_products'],
        'admin/products*' => ['wine_products'],
        'admin/admin/products/*' => ['wine_products'],
        'admin/is-featured-products*' => ['wine_products'],

        'admin/testimonials*' => ['testimonials'],
        'admin/reviews*' => ['reviews'],

        'admin/stores*' => ['stores'],
        'admin/admin/stores/*' => ['stores'],
        'admin/analytics/store/*' => ['stores'],

        'admin/users/create-adming' => [],
        'admin/users/loginhistory' => ['user_login_history'],
        'admin/users*' => ['users'],

        'admin/main-manager*' => ['store_parent'],
        'admin/assign-stores/*' => ['store_parent'],

        'admin/questionnaire-Images' => ['questionnaire_images'],
        'admin/questionnaire-StoreImages' => ['questionnaire_images'],
        'admin/questionnaire-ToggleImage/*' => ['questionnaire_images'],
        'admin/questionnaire-DeleteImage/*' => ['questionnaire_images'],
        'admin/questionnaires*' => ['questionnaires'],
        'admin/questionnaire/responses*' => ['questionnaires'],

        'admin/invoice-uploads' => ['invoices'],
        'admin/invoice-details/*' => ['invoices'],
        'admin/update-invoice-product' => ['invoices'],

        'admin/templates*' => ['templates'],
        'admin/features*' => ['features'],
        'admin/admin/api/documentation' => ['api_documentation'],
    ];

    /** Permission => the page its sidebar link opens, in sidebar order. */
    private const START_PAGES = [
        'dashboard' => 'admin.dashboard',
        'wine_products' => 'admin.products.index',
        'cheese_products' => 'admin.cheese-products.index',
        'testimonials' => 'admin.testimonials.index',
        'reviews' => 'admin.reviews.index',
        'stores' => 'admin.stores.index',
        'users' => 'admin.users.index',
        'store_parent' => 'admin.main_manager',
        'questionnaires' => 'admin.questionnaires.index',
        'questionnaire_images' => 'admin.questionnaires.images',
        'invoices' => 'admin.invoice.uploads',
        'templates' => 'admin.templates.index',
        'features' => 'admin.features.index',
        'user_login_history' => 'admin.users.loginhistory',
        'api_documentation' => 'admin.api.documentation',
    ];

    public static function allows(User $user, Request $request): bool
    {
        $needed = self::neededPermissions($request);

        return $needed && array_intersect($needed, self::permissions($user));
    }

    private static function neededPermissions(Request $request): array
    {
        // The store page adds its store manager through the user form
        if ($request->isMethod('POST') && $request->is('admin/users')) {
            return ['users', 'stores'];
        }

        foreach (self::PAGES as $path => $needed) {
            if ($request->is($path)) {
                return $needed;
            }
        }

        return [];
    }

    /** The first page this sub-admin may open, or null when nothing is ticked. */
    public static function startRoute(User $user): ?string
    {
        $allowed = array_intersect_key(self::START_PAGES, array_flip(self::permissions($user)));

        return reset($allowed) ?: null;
    }

    private static function permissions(User $user): array
    {
        return SubadminFeaturePermission::where('sub_admin_id', $user->id)
            ->join('subadmin_features', 'subadmin_features.id', '=', 'subadmin_feature_permissions.feature_id')
            ->pluck('subadmin_features.feature_key')
            ->all();
    }
}
