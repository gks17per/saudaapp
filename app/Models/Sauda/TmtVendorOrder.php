<?php

namespace App\Models\Sauda;

use App\Models\Brand;
use App\Models\Plant;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TmtVendorOrder extends Model
{
    use HasFactory;

    protected $table = 'tmt_vendor_orders';

    protected $fillable = [
        'plant_id',
        'brand_id',
        'purchase_date',
        'basic_rate',
        'qty_booked',
        'division',
        'material_type',
        'status',
        'user_id',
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

    public function dispatchOrders()
    {
        return $this->hasMany(DispatchOrder::class, 'vendor_order_id')
                    ->orderBy('dispatch_date', 'asc');
    }

}
