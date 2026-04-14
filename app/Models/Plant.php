<?php

namespace App\Models;

use App\Models\Sauda\TmtVendorOrder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Plant extends Model
{
    use HasFactory;

    protected $fillable = [
        'plant_name',
        'description',
        'city',
        'state',
        'status',
    ];

    public function brands()
    {
        return $this->hasMany(Brand::class);
    }

    public function purchases()
    {
        return $this->hasMany(Purchase::class);
    }

        public function saleBookSaudas()
    {
        return $this->hasManyThrough(SaleBookSauda::class, Purchase::class);
    }

    public function vendorOrder()
    {
        return $this->hasMany(TmtVendorOrder::class);
    }
}
