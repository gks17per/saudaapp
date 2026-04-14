<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinolexProduct extends Model
{
     use HasFactory;

    protected $fillable = [
        'material_code',
        'material_group',
        'size_in_inch',
        'size_in_mm',
        'material_description',
        'uom',
        'packaging',
        'price_list',
        'stock_qty',   // ⭐ newly added column
    ];

    /**
     * Casts
     */
    protected $casts = [
        'price_list' => 'decimal:2',
        'stock_qty'  => 'integer',
    ];

    /**
     * Relationship → All stock movements
     */
    public function ledgers()
    {
        return $this->hasMany(FinolexStockLedger::class, 'finolex_product_id');
    }

    /**
     * Helper: Increase stock
     */
    public function increaseStock($qty)
    {
        $this->stock_qty += $qty;
        $this->save();
    }

    /**
     * Helper: Decrease stock
     */
    public function decreaseStock($qty)
    {
        // If requested qty is more than available stock → deny
        if ($qty > $this->stock_qty) {
            return false; // or throw an exception
        }

        // Otherwise safely reduce stock
        $this->stock_qty -= $qty;
        $this->save();

        return true;
    }

    public function dispatchProducts()
    {
        return $this->hasMany(FinolexDispatchProduct::class, 'item_id');
    }
}
