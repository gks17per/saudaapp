<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PoProduct extends Model
{
    use HasFactory;

    protected $fillable = [
        'po_id',
        'item',
        'qty',
        'unit',
        'rate',
    ];

    public function po()
    {
        return $this->belongsTo(Po::class);
    }
}
