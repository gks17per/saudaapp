<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocalDispatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'do_number',
        'date',
        'order_book_by',
        'buyer_id',
        'purchase_order_no',
        'document_date',
        'consignee_id',
        'delivery_address',
        'contact_person_number',
        'basic_rate',
        'status',
        'description',
        'loading',
        'insurance',
        'brand',
        'created_by',
    ];

    public function buyer()
    {
        return $this->belongsTo(Party::class, 'buyer_id');
    }

    public function consignee()
    {
        return $this->belongsTo(Party::class, 'consignee_id');
    }

    public function products()
    {
        return $this->hasMany(LocalDispatchProduct::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by'); // Add this relationship
    }

    public function lbill()
    {
        return $this->hasOne(Lbillno::class, 'do_number_id');
    }
}
