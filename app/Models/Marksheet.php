<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Marksheet extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'class_id',
        'student_id',
        'marksheet_data','created_on'
    ];

    public function student()
    {
        return $this->belongsTo(Students::class,'student_id');
    }
    
    public function classes()
    {
        return $this->belongsTo(Classes::class,'class_id');
    }
    

}
