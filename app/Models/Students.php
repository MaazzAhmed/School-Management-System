<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Students extends Model
{
    protected $fillable = [
        'role_id',
        'school_id',
        'class_id',
        'name',
        'dob',
        'application_no',
        'email',
        'contact_no',
        'father_name',
        'enrollment_no',
        'roll_no',
        'session',
        'gender',
        'image',
        'address',
    ];

    // Define relationships with Role and School models
    public function role()
    {
        return $this->belongsTo(Role::class,'role_id');
    }

    public function school()
    {
        return $this->belongsTo(School::class,'school_id');
    }

    public function class()
    {
        return $this->belongsTo(Classes::class,'class_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
    

}
