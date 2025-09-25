<?php

namespace App\Http\Controllers;
use App\Models\Faculty;
use App\Models\Classes;
use App\Models\Subject;
use App\Models\Students;
use App\Models\Employee;
use App\Models\Assignments;
use App\Models\AssignmentSubmission;
use App\Models\Logs;
use App\Models\User;
use Illuminate\Support\Facades\Date; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Admin;

class AdminsController extends Controller
{
   public function index(){

    $userId = auth()->user()->id;
    
    $admin = Admin::where('user_id', $userId)->first();

    $stu = Students::where('school_id', $admin->school_id)->count();
    $emp = Employee::where('school_id', $admin->school_id)->count();
    $fac = Faculty::where('school_id', $admin->school_id)->count();
    $clas = Classes::where('school_id', $admin->school_id)->count();
    return view('admin.index',['student'=>$stu, 'classes'=>$clas, 'faculty'=>$fac, 'employees'=>$emp]);
  
}
}
