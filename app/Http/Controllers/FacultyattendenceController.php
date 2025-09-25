<?php

namespace App\Http\Controllers;

use App\Models\Attendence;
use App\Models\Subject;
use App\Models\Faculty;
use App\Models\Classes;
use App\Models\Logs;
use App\Models\User;
use App\Models\Admin;
use App\Models\FacultyAttendence;
use Illuminate\Support\Facades\Date; // Import the Date class
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FacultyattendenceController extends Controller
{

    public function create()
    {
        $userId = auth()->user()->id;
        $x = Admin::where('user_id', $userId)->first();
        $f = Faculty::where('school_id',$x->school_id)->get();

        return view('dashboard.attendance.faculty',['faculty'=>$f]);
    }
    public function store( Request $request)
    {
        $userId = auth()->user()->id;
        $x = Admin::where('user_id', $userId)->first();
        $f = Faculty::where('school_id',$x->school_id)->get();

        $m = new FacultyAttendence;
        $m->attendance_data = $request->input('attendence_data');
        $m->school_id =$x->school_id;
        $m->created_at = Date::today();
        $m->save();
                
        return view('dashboard.attendance.faculty',['faculty'=>$f]);

    }

}
