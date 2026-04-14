<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrimaryTmtOrder extends Model
{
    use HasFactory;

    protected $table = 'primary_tmt_orders';

    protected $fillable = [
        'party_id',
        'brand_type',
        'brand_id',
        'order_date',
        'basic_rate',
        'material_type',
        'order_by',
        'size_6_32mm',
        'size_6mm',
        'size_8mm',
        'size_10mm',
        'size_12mm',
        'size_16mm',
        'size_20mm',
        'size_25mm',
        'size_28mm',
        'size_32mm',
        'status',
        'created_by',
    ];

    // Relationships
    public function party()
    {
        return $this->belongsTo(Party::class);
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }

    public function sales()
    {
        return $this->hasMany(PrimaryTmtSale::class, 'ptmt_order_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

}
