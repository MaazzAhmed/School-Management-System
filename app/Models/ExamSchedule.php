<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExamSchedule extends Model
{
    public $timestamps = false;

    
    protected $fillable = [
        'school_id',
        'class_id','subject_id',
        'venue',
        'from_date',
        'exam_type',
        'start_time',
        'end_time',
        'venue'
    ];

    public function school()
    {
        return $this->belongsTo(School::class,'school_id');
    }
    
    public function subject()
    {
        return $this->belongsTo(Subject::class,'subject_id');
    }
    
    public function class()
    {
        return $this->belongsTo(Classes::class,'class_id');
    }
    
    
}
