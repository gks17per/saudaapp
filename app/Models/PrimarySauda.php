<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrimarySauda extends Model
{
    use HasFactory;

    protected $table = 'primary_sauda'; // Specify the table name if it doesn't follow Laravel's naming convention

    protected $fillable = [
        'order_id',
        'dispatch_date',
        'sale_bill',
        'purchase_bill',
        'invoice_number',
        'payment_terms',
        'qty_booked',
        'size_6mm',
        'size_8mm',
        'size_10mm',
        'size_12mm',
        'size_16mm',
        'size_20mm',
        'size_25mm',
        'size_28mm',
        'size_32mm',
        'status',
        'user_id',
    ];


    public function primarysalebook()
    {
        return $this->belongsTo(PrimarySaleBook::class, 'order_id', 'id');
        //        ^ Foreign key in THIS table  ^  ^ Primary key in related table ^
    }


}


