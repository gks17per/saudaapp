<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinolexStockLedger extends Model
{
    use HasFactory;

    protected $table = 'finolex_stock_ledgers';

    /**
     * Fillable fields
     */
    protected $fillable = [
        'finolex_product_id',
        'type',
        'qty',
        'reference_no',
        'remarks',
        'user_id',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'qty' => 'integer',
        'user_id' => 'integer',
        'finolex_product_id' => 'integer',
    ];

    /**
     * Relationship → Product
     */
    public function product()
    {
        return $this->belongsTo(FinolexProduct::class, 'finolex_product_id');
    }

    /**
     * Relationship → User who added the entry
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Auto assign logged-in user if not set
     */
    protected static function booted()
    {
        static::creating(function ($model) {
            if (auth()->check() && empty($model->user_id)) {
                $model->user_id = auth()->id();
            }
        });
    }
}
