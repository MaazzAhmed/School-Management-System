<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admin extends Model
{
    protected $fillable = ['name', 'email', 'password', 'school_id','role_id'];

      // Define relationships with Role and School models
      public function role()
      {
          return $this->belongsTo(Role::class);
      }
  
      public function school()
      {
          return $this->belongsTo(School::class);
      }
  
}
