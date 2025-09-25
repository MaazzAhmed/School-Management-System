<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payments extends Model
{
    public function fees()
    {
        return $this->belongsTo(Fees::class,'fee_id');
    }
    
    protected $fillable = [
        'fee_id',
        'amont_paid','amount_remaining',
        'created_on'
    ];

}
