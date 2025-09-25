<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    protected $fillable = [
        'faculty_name',
        'mail_id',
        'gender',
        'total_experience',
        'contact_no',
        'joining_date',
        'faculty_code',
        'dob',
        'address',
        'interest_area',
        'resume_upload',
        'faculty_image_upload','role_id','school_id'
    ];


    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    
}
