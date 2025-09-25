<?php

namespace App\Http\Controllers;

use App\Models\Attendence;
use App\Models\Subject;
use App\Models\Faculty;
use App\Models\Classes;
use App\Models\Logs;
use App\Models\User;
use Illuminate\Support\Facades\Date; // Import the Date class
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    public function index()
    {  
        $sub = Classes::all();
        return view('dashboard.attendance.allrecords');
    }


    
    public function create()
    {
        $classes = Classes::all();
        return view('dashboard.attendance.createView',['classes'=>$classes]);
    }


    

    public function edit()
    {


            $userId = auth()->user()->id;
            $faculty = Faculty::where('user_id', $userId)->first();
            $classes = Classes::where('faculty_id',$faculty->id)->get();
        return view('dashboard.attendance.editView',['classes'=>$classes]);

    }

    public function getAttendence(Request $request, $id)
    {
        $fee = Attendence::where('class_id',$id)->get();
        return response()->json(['att'=>$fee]);
    }
    
    public function store(Request $request)
    {
        $todays = Date::today();
        $class_id = $request->input('class_id');

        $existingAttendance  = Attendence::where('date', '=', $todays)
        ->where('class_id', '=', $class_id)
        ->first();

        if ($existingAttendance ) {
            echo "Your are not allowd";
            return redirect()->back()->with('error', 'Attendance already submitted for today.');

        }
        else{
            $attendanceDataJson = $request->input('attendence_data');
            $att = new Attendence;
            $att->class_id = $class_id;
            $att->attendance_data = $attendanceDataJson;
            $att->date = Date::today();
            $att->save();
        }
        
        return redirect(route('fac_attendence'));
    }




    public function update(Request $request)
    {
        $class_id = $request->input('class_id');
        $attendence_id = $request->input('attendence_id');
        $existingAttendance  = Attendence::where('id',$attendence_id)->first();
        $attendanceDataJson = $request->input('attendence_data');
        
        $existingAttendance->class_id = $class_id;
        $existingAttendance->attendance_data = $attendanceDataJson;
        $existingAttendance->save();
        
        return redirect(route('fac_attendence'));

        
    }


}
