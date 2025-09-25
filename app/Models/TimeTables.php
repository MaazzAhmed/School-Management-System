<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimeTables extends Model
{
    public $timestamps = false;

    
    public function faculty()
    {
        return $this->belongsTo(Faculty::class,'faculty_id');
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
        'faculty_id',
        'school_id',
        'class_id','subject_id',
        'venue',
        'from_date',
        'to_date',
        'start_time',
        'end_time',
        'day',
        'venue'
    ];
}
