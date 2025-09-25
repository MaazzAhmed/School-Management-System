<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmployeeAttendence extends Model
{
    protected $fillable = [
        'school_id','attendance_data','date' // This will hold your JSON or dictionary data
    ];

    use HasFactory;
}
