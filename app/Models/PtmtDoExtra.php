<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PtmtDoExtra extends Model
{
    use HasFactory;

    protected $table = 'ptmt_do_extras';

    protected $fillable = [
        'ptmt_do_id',
        'gauge_6mm',
        'gauge_8mm',
        'gauge_10mm',
        'gauge_12mm',
        'gauge_16mm',
        'gauge_20mm',
        'gauge_25mm',
        'gauge_28mm',
        'gauge_32mm',
        'remark_6mm',
        'remark_8mm',
        'remark_10mm',
        'remark_12mm',
        'remark_16mm',
        'remark_20mm',
        'remark_25mm',
        'remark_28mm',
        'remark_32mm',
    ];

    // Relationships
    public function do()
    {
        return $this->belongsTo(PrimaryTmtDo::class, 'ptmt_do_id');
    }
}
