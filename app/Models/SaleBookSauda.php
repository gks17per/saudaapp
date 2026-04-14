<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleBookSauda extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_id',
        'sale_book_id',
        'dispatch_date',
        'sale_bill',
        'purchase_bill',
        'qty_booked',
        'status',
        'user_id',
        'payment_done',
        'recovery_done',
        'invoice_number',
        'including_above',
        'confirm_status',
        'payment_terms',
        'basic_plus',
        'purchase_plus',
        'upload_date',
        'payment_date',
    ];

    public function purchase()
    {
        return $this->belongsTo(Purchase::class);
    }

    public function saleBook()
    {
        return $this->belongsTo(SaleBook::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function saleCheck()
    {
        return $this->hasOne(SaleCheck::class, 'sale_book_sauda_id', 'id');
    }

    public function paymentCheck()
    {
        return $this->hasOne(PaymentCheck::class, 'sale_book_sauda_id', 'id');
    }

}
