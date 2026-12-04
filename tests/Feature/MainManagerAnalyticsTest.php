<?php

namespace Tests\Feature;

use App\Models\Store;
use App\Models\User;
use App\Services\StoreAnalytics;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Main manager analytics: own stores only, one store at a time, and only the
 * sections the admin switched on for that store.
 */
class MainManagerAnalyticsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('user');
            $table->string('status')->default('active');
            $table->unsignedBigInteger('store_id')->nullable();
            $table->rememberToken();
            $table->softDeletes();
            $table->timestamps();
        });
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->string('store_name');
            $table->unsignedBigInteger('manager_id')->nullable();
            $table->string('new_contact_number')->nullable();
            $table->string('contact_status')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
        Schema::create('features', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('key')->unique();
            $table->text('description')->nullable();
            $table->boolean('status')->default(1);
            $table->string('user_type')->default('manager');
            $table->timestamps();
        });
        Schema::create('store_parent_features', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('store_id');
            $table->unsignedBigInteger('feature_id');
            $table->boolean('enabled')->default(false);
            $table->timestamps();
            $table->unique(['store_id', 'feature_id']);
        });

        foreach ([1 => 100, 2 => 100, 3 => 200] as $id => $managerId) {
            DB::table('stores')->insert(['id' => $id, 'store_name' => "Store $id", 'manager_id' => $managerId]);
        }
        foreach ([100 => 'main_manager', 200 => 'main_manager', 300 => 'store_manager', 400 => 'admin'] as $id => $role) {
            DB::table('users')->insert(['id' => $id, 'email' => "$id@example.test", 'password' => 'x', 'role' => $role, 'status' => 'active']);
        }

        (require database_path('migrations/2026_12_04_100000_add_analytics_section_features.php'))->up();
        (require database_path('migrations/2026_12_05_100000_create_store_parents_table.php'))->up();
    }

    private function switchOn(int $storeId, string $key): void
    {
        $this->actingAs(User::find(400))
            ->postJson('/admin/stores/'.$storeId.'/parent-feature/'.DB::table('features')->where('key', $key)->value('id').'/toggle', ['enabled' => 1])
            ->assertOk();
    }

    public function test_sections_start_off_and_follow_each_stores_own_switches(): void
    {
        $this->assertSame([], StoreAnalytics::enabledSections(Store::find(1)));

        $this->switchOn(1, 'analytics_inventory');

        $this->assertSame(['inventory'], StoreAnalytics::enabledSections(Store::find(1)));
        $this->assertSame([], StoreAnalytics::enabledSections(Store::find(2)));
    }

    public function test_switch_works_for_a_store_created_after_the_feature(): void
    {
        DB::table('stores')->insert(['id' => 9, 'store_name' => 'New store', 'manager_id' => 100]);

        $this->switchOn(9, 'analytics_admin');

        $this->assertSame(['admin'], StoreAnalytics::enabledSections(Store::find(9)));
    }

    public function test_main_manager_sees_only_the_selected_stores_sections(): void
    {
        $this->switchOn(1, 'analytics_customer');
        $this->actingAs(User::find(100));

        $this->get('/main-manager/analytics')->assertOk()->assertSee('Please select a store')
            ->assertSee('Store 2')->assertDontSee('Store 3');
        $this->get('/main-manager/analytics?store_id=1')->assertOk()->assertSee('customerPreferenceSection')
            ->assertDontSee('adminAnalyticsSection')->assertDontSee('inventoryIntelligenceSection');
        $this->get('/main-manager/analytics?store_id=2')->assertOk()->assertSee('Analytics is not enabled for this store')
            ->assertDontSee('customerPreferenceSection');
    }

    public function test_other_managers_stores_are_refused(): void
    {
        $this->switchOn(3, 'analytics_admin');
        $this->actingAs(User::find(100));

        $this->get('/main-manager/analytics?store_id=3')->assertRedirect(route('main-manager.analytics'));
        $this->get('/main-manager/analytics/3/export')->assertNotFound();
        $this->get('/main-manager/analytics/1/export')->assertForbidden();
    }

    public function test_store_managers_have_no_access(): void
    {
        $this->switchOn(1, 'analytics_admin');
        $this->actingAs(User::find(300));

        $this->get('/main-manager/analytics?store_id=1')->assertRedirect(route('home'));
        $this->get('/main-manager/analytics/1/export')->assertRedirect(route('home'));
    }

    public function test_a_store_can_have_several_parents_with_the_same_access(): void
    {
        $this->switchOn(1, 'analytics_admin');
        $this->actingAs(User::find(200))->get('/main-manager/analytics?store_id=1')->assertRedirect();

        // Assigning store 1 to parent 200 keeps parent 100
        $this->actingAs(User::find(400))->post('/admin/assign-stores/200', ['store_ids' => [1, 3]])->assertRedirect();
        $this->assertEqualsCanonicalizing([100, 200], Store::find(1)->parents->pluck('id')->all());

        foreach ([100, 200] as $parentId) {
            $this->actingAs(User::find($parentId))->get('/main-manager/analytics?store_id=1')->assertOk()->assertSee('adminAnalyticsSection');
        }

        // Removing one parent leaves the other, and keeps the account
        $this->actingAs(User::find(400))->delete('/admin/stores/1/parents/100')->assertRedirect();
        $this->assertSame([200], Store::find(1)->parents->pluck('id')->all());
        $this->assertNotNull(User::find(100));
        $this->actingAs(User::find(100))->get('/main-manager/analytics?store_id=1')->assertRedirect();
    }

    public function test_only_main_managers_can_be_store_parents(): void
    {
        $this->actingAs(User::find(400));

        $this->post('/admin/stores/1/parents', ['user_id' => 300])->assertNotFound();
        $this->post('/admin/assign-stores/300', ['store_ids' => [1]])->assertNotFound();
        $this->post('/admin/stores/1/parents', ['user_id' => 200])->assertRedirect();

        $this->assertCount(2, Store::find(1)->parents);
    }
}
