<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Books extends Model
{
    public function subject()
    {
        return $this->belongsTo(Subject::class,'subject_id');
    }

    
    public function classes()
    {
        return $this->belongsTo(Classes::class,'class-id');
    }
}
