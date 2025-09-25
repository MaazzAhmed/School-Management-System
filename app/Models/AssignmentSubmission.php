<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AssignmentSubmission extends Model
{
    public function student()
    {
        return $this->belongsTo(Students::class,'student_id');
    }
    
    public function assignment()
    {
        return $this->belongsTo(Assignments::class,'assign_id');
    }
    }
