<?php

namespace App\Models\Sauda;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TmtDispatchSectionDetail extends Model
{
    use HasFactory;

    protected $table = 'tmt_dispatch_section_details';

    protected $fillable = [
        'dispatch_order_id',
        'section',
        'qty',
        'unit',
        'gauge',
    ];

    public function dispatchOrder()
    {
        return $this->belongsTo(DispatchOrder::class, 'dispatch_order_id');
    }
}
