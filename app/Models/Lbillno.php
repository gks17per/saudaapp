<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lbillno extends Model
{
    use HasFactory;

    protected $fillable = [
        'bill_date',
        'billno',
        'amount',
        'received_amount',
        'do_number_id',
        'created_by',
    ];

    public function doNumber()
    {
        return $this->belongsTo(LocalDispatch::class, 'do_number_id');
    }
}
