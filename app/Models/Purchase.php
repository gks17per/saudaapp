<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class purchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'plant_id',
        'brand_id',
        'purchase_date',
        'rate',
        'qty_booked',
        'division',
        'status',
        'user_id',
        'material_type',
    ];

    public function plant()
    {
        return $this->belongsTo(Plant::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function saleBookSaudas()

    {
        return $this->hasMany(SaleBookSauda::class);
    }
}
