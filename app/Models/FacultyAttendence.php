<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FacultyAttendence extends Model
{
    
    protected $table = 'faculty_attendencess'; // Corrected table name
    
    protected $fillable = [
        'school_id', 'attendance_data', 'date'
    ];
}