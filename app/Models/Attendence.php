<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendence extends Model
{
    protected $fillable = [
        'class_id',
        'attendance_data','date' // This will hold your JSON or dictionary data
    ];

    // Define any relationships if necessary
    // Example: A belongsTo relationship with the TimeTable model

}
