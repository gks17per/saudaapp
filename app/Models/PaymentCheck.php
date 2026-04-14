<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentCheck extends Model
{
    use HasFactory;
    protected $table = 'payment_checks';

    protected $fillable = [
        'sale_book_sauda_id',
        'billing',
        'sale',
        'account',
        'error',
    ];

    protected $casts = [
        'billing' => 'boolean',
        'sale' => 'boolean',
        'account' => 'boolean',
        'error' => 'boolean',
    ];

    public function saleBookSauda()
    {
        return $this->belongsTo(SaleBookSauda::class, 'sale_book_sauda_id', 'id');
    }
}
