<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    protected $fillable = [
        'role_id',
        'school_id',
        'employee_name',
        'mail_id',
        'qualification',
        'contact_no',
        'type',
        'joining_date',
        'dob',
        'gender',
        'address',
        'experience',
        'image_upload',
        'resume_upload',
    ];

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function school()
    {
        return $this->belongsTo(School::class,'school_id');
    }

    




}
