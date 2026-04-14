<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinolexDispatchProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'finolex_dispatch_id',
        'item_id',
        'qty',
        'unit',
        'rate',
    ];


    public function dispatch()
    {
        return $this->belongsTo(FinolexDispatch::class);
    }

    public function product()
    {
        return $this->belongsTo(FinolexProduct::class, 'item_id');
    }
}
