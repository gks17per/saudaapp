<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DispatchProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'dispatch_id',
        'item',
        'qty',
        'brand',
        'gauge',
        'remark',
    ];

    public function dispatch()
    {
        return $this->belongsTo(Dispatch::class);
    }

}
