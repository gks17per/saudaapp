<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrimaryTmtSale extends Model
{
    use HasFactory;

    protected $table = 'primary_tmt_sales';

    protected $fillable = [
        'ptmt_order_id',
        'party_id',
        'dispatch_date',
        'basic_extra',
        'size_6mm',
        'size_8mm',
        'size_10mm',
        'size_12mm',
        'size_16mm',
        'size_20mm',
        'size_25mm',
        'size_28mm',
        'size_32mm',
        'has_bill',
        'created_by',
    ];

    // Relationships
    public function order()
    {
        return $this->belongsTo(PrimaryTmtOrder::class, 'ptmt_order_id');
    }

    public function bill()
    {
        return $this->hasOne(PrimaryTmtBill::class, 'ptmt_sale_id');
    }

    public function do()
    {
        return $this->hasOne(PrimaryTmtDo::class, 'ptmt_sale_id');
    }

    public function party()
    {
        return $this->belongsTo(Party::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
