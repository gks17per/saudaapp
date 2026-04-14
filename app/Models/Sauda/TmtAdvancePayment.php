<?php

namespace App\Models\Sauda;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TmtAdvancePayment extends Model
{
    use HasFactory;

    protected $table = 'tmt_advance_payments';

    protected $fillable = [
        'division',
        'payment_date',
        'amount',
        'user_id',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getDivisionNameAttribute()
    {
        return config('formdata.divisions')[$this->division] ?? 'N/A';
    }
}
