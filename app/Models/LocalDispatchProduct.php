<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocalDispatchProduct extends Model
{
    use HasFactory;
    protected $fillable = [
        'local_dispatch_id',
        'item',
        'ubasic',
        'qty',
        'brand',
        'gauge',
    ];

    public function dispatch()
    {
        return $this->belongsTo(LocalDispatch::class);
    }

}
