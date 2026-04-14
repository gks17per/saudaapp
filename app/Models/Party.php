<?php

namespace App\Models;

use App\Models\Sauda\TmtPartyOrder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Party extends Model
{
    use HasFactory;
    protected $fillable = [
        'name',
        'address',
        'gst',
        'email_id',
        'number',
        'state',
        'type',
    ];

    public function dispatchesAsBuyer()
    {
        return $this->hasMany(Dispatch::class, 'buyer_id');
    }

    public function dispatchesAsConsignee()
    {
        return $this->hasMany(Dispatch::class, 'consignee_id');
    }

    public function saleBooks()
    {
        return $this->hasMany(SaleBook::class);
    }


    public function primarySaleBooks()
    {
        return $this->hasMany(PrimarySaleBook::class);
    }

    public function primaryTmtOrders()
    {
        return $this->hasMany(PrimaryTmtOrder::class);
    }

    public function primaryTmtSales()
    {
        return $this->hasMany(PrimaryTmtSale::class);
    }

    public function primaryTmtDos()
    {
        return $this->hasMany(PrimaryTmtDo::class);
    }

    public function TmtPartyOrders()
    {
        return $this->hasMany(TmtPartyOrder::class);
    }

}
