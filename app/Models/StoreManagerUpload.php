<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StoreManagerUpload extends Model
{
    use HasFactory;
    protected $fillable = [

        'store_manager_name',
        'store_manager_id',
    
        'invoice_no',
    
        'customer_name',
        'customer_mobile',
    
        'product_name',
        'product_id',
    
        'product_category',
        'product_sub_category',
    
        'product_price',
    
        'size',
        'packsize',
    
        'qty',
    
        'stock',
    
        'location',
    
        'product_created_time',
        'product_modified_time',
    
        'type',
        'date'
    ];


    /**
     * A sale date as Y-m-d, or null when it is not a real date. Accepts 2026-07-11,
     * and 11/07/2026 or 11-07-2026 (day first), which Excel often saves.
     */
    public static function parseSaleDate($value): ?string
    {
        $value = is_string($value) ? trim($value) : '';

        if (preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})(?!\d)/', $value, $m)) {
            [$year, $month, $day] = [$m[1], $m[2], $m[3]];
        } elseif (preg_match('#^(\d{1,2})[/-](\d{1,2})[/-](\d{4})$#', $value, $m)) {
            [$year, $month, $day] = [$m[3], $m[2], $m[1]];
        } else {
            return null;
        }

        return checkdate((int) $month, (int) $day, (int) $year)
            ? sprintf('%04d-%02d-%02d', $year, $month, $day)
            : null;
    }

    /** Adds this upload to the sales that analytics count. */
    public function syncToCheckoutItem()
    {
        \App\Models\CheckoutItem::create(
            $this->getCheckoutItemData()
        );
    }

    public function getCheckoutItemData(): array
    {
        return [

            'store_manager_upload_id' => $this->id,
            'checkout_id' => null,
            'product_id' => null,
            'user_id' => null,
            'store_manager_id' => $this->store_manager_id,
            'product_name' => $this->product_name,
            'price' => $this->product_price,
            'quantity' => $this->qty ?: 1,
            'created_at' => $this->date
                ? \Carbon\Carbon::parse($this->date)
                : now(),
            'updated_at' => now()
        ];
    }

}
