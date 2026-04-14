<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrimarySaleBook extends Model
{
    use HasFactory;

    protected $table = 'primary_sale_books';

    protected $fillable = [
        'brand_id',
        'party_id',
        'user_id',
        'rate',
        'qty_booked',
        'order_date',
        'material_type',
        'status',
        'size_6mm',
        'size_8mm',
        'size_10mm',
        'size_12mm',
        'size_16mm',
        'size_20mm',
        'size_25mm',
        'size_28mm',
        'size_32mm',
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

    public function primarysauda()
    {
        return $this->hasMany(PrimarySauda::class, 'order_id');
        //        ^ Specifies the foreign key on the related model ^
    }
}
