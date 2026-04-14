<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Po extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_type',
        'po_number',
        'date',
        'order_book_by',
        'poto_id',
        'buyer_id',
        'consignee_id',
        'delivery_address',
        'contact_person_number',
        'status',
        'ptype',
        'delivery_tc',
        'description',
        'created_by',
        'remark',
    ];

    public function buyer()
    {
        return $this->belongsTo(Party::class, 'buyer_id');
    }

    public function poto()
    {
        return $this->belongsTo(Party::class, 'poto_id');
    }

    public function consignee()
    {
        return $this->belongsTo(Party::class, 'consignee_id');
    }

    public function products()
    {
        return $this->hasMany(PoProduct::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by'); // Add this relationship
    }

    public function sbill()
    {
        return $this->hasOne(sbillno::class, 'do_number_id');
    }
}
