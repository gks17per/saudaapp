<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FinolexDispatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'brand_type',
        'do_number',
        'date',
        'order_book_by',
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

    public function consignee()
    {
        return $this->belongsTo(Party::class, 'consignee_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by'); // Add this relationship
    }

    public function dispatchProducts()
    {
        return $this->hasMany(FinolexDispatchProduct::class);
    }

}
