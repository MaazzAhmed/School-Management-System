<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{

        protected $fillable = ['name', 'faculty_id','class_id'];
       
        public function faculty()
        {
            return $this->belongsTo(Faculty::class, 'faculty_id');
        }
        
        public function class()
        {
            return $this->belongsTo(Classes::class, 'class_id');
        }
    
 
}
