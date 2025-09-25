<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NoticeBoard extends Model
{
    public $timestamps = false;

    public function role()
    {
        return $this->belongsTo(Role::class,'role_id');
    }
    
    public function school()
    {
        return $this->belongsTo(School::class,'school_id');
    }
    
    
    protected $fillable = [
        'role_id',
        'school_id',
        'heading',
        'subheading',
        'description',
        'image',
    ];
}
