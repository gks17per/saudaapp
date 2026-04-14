<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SikaDispatchProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'sika_dispatch_id',
        'item',
        'qty',
        'unit',
        'rate',
    ];

    public function dispatch()
    {
        return $this->belongsTo(SikaDispatch::class);
    }
}
