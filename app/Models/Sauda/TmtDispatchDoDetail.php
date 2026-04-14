<?php

namespace App\Models\Sauda;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TmtDispatchDoDetail extends Model
{
    use HasFactory;

    protected $table = 'tmt_dispatch_do_details';

    protected $fillable = [
        'dispatch_order_id',
        'do_number',
        'do_date',
        'plant_brand',
        'loading',
        'insurance',
        'payment_terms',
        'vehicle_details',
        'consignee_name',
        'consignee_gst',
        'consignee_address',
    ];

    protected $casts = [
        'do_date' => 'date',
    ];

    public function dispatchOrder()
    {
        return $this->belongsTo(DispatchOrder::class, 'dispatch_order_id');
    }

    public function brand()
    {
        return $this->belongsTo(Brand::class, 'plant_brand');
    }
}
