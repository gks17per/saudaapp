<?php

namespace App\Models\Sauda;

use App\Models\Brand;
use App\Models\Party;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TmtPartyOrder extends Model
{
    use HasFactory;

    protected $table = 'tmt_party_orders';

    protected $fillable = [
        'party_id',
        'brand_id',
        'basic_rate',
        'qty_booked',
        'order_date',
        'booked_by',
        'tm_name',
        'division',
        'material_type',
        'section',
        'trade_type',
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

    public function dispatchOrders()
    {
        return $this->hasMany(DispatchOrder::class, 'party_order_id')
                    ->orderBy('dispatch_date', 'asc');
    }


    //accessors

    //Do Qty Left = Booked Qty - Dispatched Qty (regardless of billing status)
    public function getDoQtyLeftAttribute()
    {
        return $this->qty_booked - ($this->total_dispatched_qty ?? 0);
    }

    //Qty Left = Booked Qty - Dispatched Qty with Bill (has_bill = 1)
    public function getQtyLeftAttribute()
    {
        return $this->qty_booked - ($this->billed_dispatched_qty ?? 0);
    }
}
