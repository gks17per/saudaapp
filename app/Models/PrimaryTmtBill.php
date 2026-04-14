<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrimaryTmtBill extends Model
{
    use HasFactory;

    protected $table = 'primary_tmt_bills';

    protected $fillable = [
        'ptmt_sale_id',
        'sale_amount',
        'purchase_amount',
        'invoice_date',
        'invoice_number',
        'payment_date',
        'payment_amount',
        'created_by',
    ];

    // Relationships
    public function sale()
    {
        return $this->belongsTo(PrimaryTmtSale::class, 'ptmt_sale_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
