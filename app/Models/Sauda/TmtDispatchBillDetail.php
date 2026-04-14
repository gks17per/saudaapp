<?php

namespace App\Models\Sauda;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TmtDispatchBillDetail extends Model
{
    use HasFactory;

    protected $table = 'tmt_dispatch_bill_details';

    protected $fillable = [
        'dispatch_order_id',
        'sale_bill_amount',
        'purchase_bill_amount',
        'including_above',
        'invoice_date',
        'invoice_number',
        'division',
        'payment_date',
        'payment_amount',
        'transport_payment',
        'transport_bill_amount',
        'transport_bill_paid',
        'payment_by',
        'transport_by',
        'bill_by',
    ];

    protected $casts = [
        'invoice_date' => 'date',
        'payment_date' => 'date',
        'including_above' => 'boolean',
        'transport_payment' => 'boolean',
        'transport_bill_paid' => 'boolean',
    ];

    public function dispatchOrder()
    {
        return $this->belongsTo(DispatchOrder::class, 'dispatch_order_id');
    }


    public function getBalanceAttribute()
    {
        return ($this->sale_bill_amount ?? 0) - ($this->payment_amount ?? 0);
    }
}
