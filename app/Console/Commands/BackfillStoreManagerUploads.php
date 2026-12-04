<?php

namespace App\Console\Commands;

use App\Models\CheckoutItem;
use App\Models\StoreManagerUpload;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackfillStoreManagerUploads extends Command
{
    protected $signature = 'app:backfill-store-manager-uploads {--dry-run : Only count, change nothing}';

    protected $description = 'Add past store manager uploads that are missing from the sales in checkout_items';

    /**
     * Safe to run again: every upload ends up linked to exactly one sale. Sales from
     * before that link existed are matched first, and get their real sale date.
     */
    public function handle()
    {
        $linked = 0;
        $created = 0;

        DB::beginTransaction();

        StoreManagerUpload::whereNotIn('id', CheckoutItem::whereNotNull('store_manager_upload_id')->pluck('store_manager_upload_id'))
            ->get()
            ->each(function (StoreManagerUpload $upload) use (&$linked, &$created) {
                $sale = CheckoutItem::whereNull('checkout_id')
                    ->whereNull('store_manager_upload_id')
                    ->where('store_manager_id', $upload->store_manager_id)
                    ->where('product_name', $upload->product_name)
                    ->where('price', $upload->product_price)
                    ->where('quantity', $upload->qty ?: 1)
                    ->first();

                if ($sale) {
                    $sale->update([
                        'store_manager_upload_id' => $upload->id,
                        'created_at' => $upload->date ?: $sale->created_at,
                    ]);
                    $linked++;
                } else {
                    $upload->syncToCheckoutItem();
                    $created++;
                }
            });

        $this->option('dry-run') ? DB::rollBack() : DB::commit();

        $this->info(($this->option('dry-run') ? 'Dry run, nothing changed. ' : '')
            . "Existing sales matched: {$linked}. Missing sales added: {$created}.");

        return Command::SUCCESS;
    }
}
