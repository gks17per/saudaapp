<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleCheck extends Model
{
    use HasFactory;

    protected $table = 'sale_checks';

    protected $fillable = [
        'sale',
        'billing',
        'recovery',
        'sale_book_sauda_id',
        'error'
    ];

    protected $casts = [
        'sale' => 'boolean',
        'billing' => 'boolean',
        'account' => 'boolean',
        'error' => 'boolean',
    ];

    public function saleBookSauda()
    {
        return $this->belongsTo(SaleBookSauda::class, 'sale_book_sauda_id', 'id');
    }
}
