<?php

namespace App\Models\Sauda;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DispatchOrder extends Model
{
    use HasFactory;

    protected $table = 'tmt_dispatch_orders';

    protected $fillable = [
        'party_order_id',
        'vendor_order_id',
        'billing_via',
        'dispatch_date',
        'sale_plus',
        'purchase_plus',
        'qty_booked',
        'freight',
        'has_bill',
        'vendorChanged',
        'user_id',
        'status',
    ];

    protected $casts = [
        'dispatch_date' => 'date',
        'has_bill' => 'boolean',
    ];

    public function partyOrder()
    {
        return $this->belongsTo(TmtPartyOrder::class, 'party_order_id');
    }

    public function vendorOrder()
    {
        return $this->belongsTo(TmtVendorOrder::class, 'vendor_order_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sectionDetails()
    {
        return $this->hasMany(TmtDispatchSectionDetail::class, 'dispatch_order_id');
    }

    public function doDetail()
    {
        return $this->hasOne(TmtDispatchDoDetail::class, 'dispatch_order_id');
    }

    public function billDetail()
    {
        return $this->hasOne(TmtDispatchBillDetail::class, 'dispatch_order_id');
    }

    // To update the qty_booked in the related party and vendor orders after creating/updating a dispatch order
    public function refreshQtyBooked()
    {
        $totalQty = $this->sectionDetails()->sum('qty');

        $this->update([
            'qty_booked' => $totalQty,
        ]);
    }


    // Accessor to calculate the total sale bill amount from the related bill detail
    public function getSaleBillAmountAttribute()
    {
        return $this->billDetail?->sale_bill_amount;
    }

    // Accessor to calculate the total purchase bill amount from the related bill detail
    public function getPurchaseBillAmountAttribute()
    {
        return $this->billDetail?->purchase_bill_amount;
    }

    // Accessor to calculate the total purchase rate (basic + plus) for the dispatch order
    public function getTotalPurchaseRateAttribute()
    {
        $basic = $this->vendorOrder?->basic_rate ?? 0;
        $plus = $this->purchase_plus ?? 0;

        return $basic + $plus;
    }

    // Accessor to get the formatted purchase rate with plus/minus sign and value in brackets
    public function getFormattedPurchaseRateAttribute()
    {
        $basic = $this->vendorOrder?->basic_rate ?? 0;
        $plus = $this->purchase_plus ?? 0;

        $total = $basic + $plus;

        if ($plus > 0) {
            return number_format($total, 2) . ' (+' . number_format($plus, 2) . ')';
        }

        if ($plus < 0) {
            return number_format($total, 2) . ' (-' . number_format(abs($plus), 2) . ')';
        }

        return number_format($total, 2);
    }

    // Accessor to calculate the total sale rate (basic + plus) for the dispatch order

    public function getTotalSaleRateAttribute()
    {
        $basic = $this->partyOrder?->basic_rate
                ?? $this->attributes['party_basic_rate']
                ?? 0;

        return $basic + ($this->sale_plus ?? 0);
    }

    // Accessor to get the formatted sale rate with plus/minus sign and value in brackets
    public function getFormattedSaleRateAttribute()
    {
        $basic = $this->partyOrder?->basic_rate ?? 0;
        $plus = $this->sale_plus ?? 0;

        $total = $basic + $plus;

        if ($plus > 0) {
            return number_format($total, 2) . ' (+' . number_format($plus, 2) . ')';
        }

        if ($plus < 0) {
            return number_format($total, 2) . ' (-' . number_format(abs($plus), 2) . ')';
        }

        return number_format($total, 2);
    }

}
