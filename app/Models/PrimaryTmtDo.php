<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrimaryTmtDo extends Model
{
    use HasFactory;

    protected $table = 'primary_tmt_dos';

    protected $fillable = [
        'ptmt_sale_id',
        'party_id',
        'do_number',
        'do_date',
        'consignee_name',
        'consignee_gst',
        'consignee_address',
        'payment_term',
        'vehicle_detail',
        'billing_via',
        'freight',
        'loading',
        'insurance',
        'status',
        'created_by',
    ];

    // Relationships
    public function sale()
    {
        return $this->belongsTo(PrimaryTmtSale::class, 'ptmt_sale_id');
    }

    public function extra()
    {
        return $this->hasOne(PtmtDoExtra::class, 'ptmt_do_id');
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
