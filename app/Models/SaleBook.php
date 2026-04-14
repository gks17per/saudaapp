<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleBook extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_id',
        'party_id',
        'rate',
        'qty_booked',
        'order_date',
        'booked_by',
        'tm_name',
        'division',
        'section',
        'trade_type',
        'material_type',
        'status',
        'user_id',
    ];

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function party()
    {
        return $this->belongsTo(Party::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function saleBookSaudas()
    {
        return $this->hasMany(SaleBookSauda::class)
                    ->orderBy('dispatch_date', 'asc');
    }
}
