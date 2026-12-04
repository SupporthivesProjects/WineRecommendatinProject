<?php

namespace Tests\Feature;

use App\Models\StoreManagerUpload;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

/**
 * Sub-admin permissions, deactivated users and store phone approvals are
 * enforced by the server, not only hidden in the menus.
 */
class AccessRulesTest extends TestCase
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
            $table->string('mobile')->nullable();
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
            $table->string('contact_number')->nullable();
            $table->string('new_contact_number')->nullable();
            $table->string('contact_status')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
        Schema::create('subadmin_features', function (Blueprint $table) {
            $table->id();
            $table->string('feature_key');
        });
        Schema::create('subadmin_feature_permissions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sub_admin_id');
            $table->unsignedBigInteger('feature_id');
            $table->timestamps();
        });

        foreach ([1 => 'admin', 2 => 'sub_admin', 3 => 'user', 4 => 'main_manager', 5 => 'main_manager'] as $id => $role) {
            DB::table('users')->insert(['id' => $id, 'first_name' => 'A', 'last_name' => 'B', 'email' => "$id@example.test", 'password' => 'x', 'role' => $role]);
        }
        DB::table('stores')->insert(['id' => 1, 'store_name' => 'S', 'manager_id' => 4, 'contact_number' => '1', 'new_contact_number' => '2', 'contact_status' => 'pending']);
        (require database_path('migrations/2026_12_05_100000_create_store_parents_table.php'))->up();
        DB::table('subadmin_features')->insert(['id' => 1, 'feature_key' => 'users']);

        Route::middleware(['web', 'auth'])->get('/__access/page', fn () => 'page');
    }

    private function allowUsersPage(): void
    {
        DB::table('subadmin_feature_permissions')->insert(['sub_admin_id' => 2, 'feature_id' => 1]);
    }

    private function changeRole(int $userId, string $role)
    {
        return $this->actingAs(User::find(2))->put("/admin/users/$userId", [
            'first_name' => 'A', 'last_name' => 'B', 'email' => "$userId@example.test", 'role' => $role, 'status' => 'active',
        ]);
    }

    public function test_sub_admin_without_permission_is_refused(): void
    {
        $this->actingAs(User::find(2));

        foreach (['/admin/dashboard', '/admin/users', '/admin/stores', '/admin/admin/subadmin', '/admin/settings'] as $page) {
            $this->get($page)->assertForbidden();
        }
    }

    public function test_sub_admin_is_sent_from_the_dashboard_to_their_first_page(): void
    {
        $this->allowUsersPage();

        $this->actingAs(User::find(2))->get('/admin/dashboard')->assertRedirect(route('admin.users.index'));
    }

    public function test_sub_admin_cannot_create_or_change_admins(): void
    {
        $this->allowUsersPage();

        $this->changeRole(2, 'admin')->assertForbidden();
        $this->changeRole(3, 'admin')->assertForbidden();
        $this->changeRole(1, 'user')->assertForbidden();
        $this->changeRole(3, 'main_manager')->assertRedirect();

        $this->assertSame(['admin', 'sub_admin', 'main_manager'], DB::table('users')->whereIn('id', [1, 2, 3])->orderBy('id')->pluck('role')->all());
    }

    public function test_deactivated_user_is_signed_out_on_the_next_request(): void
    {
        $this->actingAs(User::find(3))->get('/__access/page')->assertOk();

        DB::table('users')->where('id', 3)->update(['status' => 'inactive']);

        $this->actingAs(User::find(3))->get('/__access/page')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_only_the_stores_main_manager_approves_its_phone_number(): void
    {
        $this->actingAs(User::find(3))->post('/manager/store/approve-contact/1')->assertRedirect(route('home'));
        $this->actingAs(User::find(5))->post('/manager/store/approve-contact/1')->assertNotFound();
        $this->assertSame('1', DB::table('stores')->value('contact_number'));

        $this->actingAs(User::find(4))->post('/manager/store/approve-contact/1')->assertRedirect();
        $this->assertSame('2', DB::table('stores')->value('contact_number'));
    }

    public function test_sale_dates_are_read_day_first_and_bad_dates_refused(): void
    {
        $this->assertSame('2026-07-11', StoreManagerUpload::parseSaleDate('2026-07-11'));
        $this->assertSame('2026-07-11', StoreManagerUpload::parseSaleDate('11/07/2026'));
        $this->assertSame('2026-07-01', StoreManagerUpload::parseSaleDate('1-7-2026'));
        $this->assertNull(StoreManagerUpload::parseSaleDate('31/02/2026'));
        $this->assertNull(StoreManagerUpload::parseSaleDate('soon'));
    }
}
