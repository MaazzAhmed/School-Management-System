<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Fees extends Model
{
    
    public function student()
    {
        return $this->belongsTo(Students::class,'student_id');
    }
    
    public function subject()
    {
        return $this->belongsTo(Subject::class,'subject_id');
    }
    
    public function class()
    {
        return $this->belongsTo(Classes::class,'class_id');
    }
    
    
    protected $fillable = [
        'student_id',
        'class_id','fee_type',
        'due_fee',
        'total_Fee',
        'created_on',
        'free_payment_from',
        'free_payment_to',
        'reason_for_fee',
        'payment_status',
        'tution_Fee',
    ];

    }