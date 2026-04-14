<?php

namespace App\Models;

use App\Models\Sauda\TmtDispatchDoDetail;
use App\Models\Sauda\TmtPartyOrder;
use App\Models\Sauda\TmtVendorOrder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'plant_id',
        'description',
        'status',
    ];

    public function plant()
    {
        return $this->belongsTo(Plant::class);
    }

    public function saleBooks()
    {
        return $this->hasMany(SaleBook::class);
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

    public function primarySaleBooks()
    {
        return $this->hasMany(PrimarySaleBook::class);
    }

    public function partyOrder()
    {
        return $this->hasMany(TmtPartyOrder::class);
    }

    public function vendorOrder()
    {
        return $this->hasMany(TmtVendorOrder::class);
    }

    public function dispatchDoDetails()
    {
        return $this->hasMany(TmtDispatchDoDetail::class);
    }


}
