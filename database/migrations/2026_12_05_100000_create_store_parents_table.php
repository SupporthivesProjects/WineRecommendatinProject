<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * A store can have several store parents (main managers). Replaces stores.manager_id,
 * which is left as it is but no longer used.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('store_parents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained('stores')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['store_id', 'user_id']);
        });

        // Keep every current store parent
        $current = DB::table('stores')
            ->join('users', 'users.id', '=', 'stores.manager_id')
            ->get(['stores.id as store_id', 'users.id as user_id']);

        foreach ($current as $link) {
            DB::table('store_parents')->insert([
                'store_id' => $link->store_id,
                'user_id' => $link->user_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('store_parents');
    }
};
