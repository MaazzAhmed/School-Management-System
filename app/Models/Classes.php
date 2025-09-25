<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Classes extends Model
{
    protected $fillable = ['class_name', 'description', 'created_on','school_id'];
    
    public function session()
    {
        return $this->belongsTo(create_Session_table::class,'session_id');
    }
}
