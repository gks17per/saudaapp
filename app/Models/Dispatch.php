<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dispatch extends Model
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
        'billing_via', // Newly added field
        'fright', // Newly added field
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
        return $this->hasMany(DispatchProduct::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by'); // Add this relationship
    }

    public function pbill()
    {
        return $this->hasOne(Pbillno::class, 'do_number_id');
    }
}
