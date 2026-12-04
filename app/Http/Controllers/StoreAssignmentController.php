<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;

class StoreAssignmentController extends Controller
{
    public function edit(User $manager)
    {
        abort_unless($manager->role === 'main_manager', 404);

        $stores = Store::with('parents')->get();
        $assignedStoreIds = $manager->parentStores()->pluck('stores.id')->toArray();

        return view('store_assignment.edit', compact('manager', 'stores', 'assignedStoreIds'));
    }

    /** Sets this store parent's stores. Other parents of the same stores keep them. */
    public function update(Request $request, User $manager)
    {
        abort_unless($manager->role === 'main_manager', 404);

        $request->validate([
            'store_ids' => 'nullable|array',
            'store_ids.*' => 'integer|exists:stores,id',
        ]);

        $manager->parentStores()->sync($request->input('store_ids', []));

        return redirect()->route('admin.main_manager')->with('success', 'Stores updated successfully.');
    }

    /** Add one more store parent, from the admin store page. */
    public function addParent(Request $request, Store $store)
    {
        $request->validate(['user_id' => 'required|integer']);

        $parent = User::where('role', 'main_manager')->findOrFail($request->user_id);
        $store->parents()->syncWithoutDetaching([$parent->id]);

        return redirect()->route('admin.stores.show', $store)->with('parent_message', 'Store parent added.');
    }

    /** Remove a store parent from this store only; their account stays. */
    public function removeParent(Store $store, User $user)
    {
        $store->parents()->detach($user->id);

        return redirect()->route('admin.stores.show', $store)->with('parent_message', 'Store parent removed from this store.');
    }
}
