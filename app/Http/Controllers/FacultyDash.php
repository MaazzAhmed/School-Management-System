<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\Admin;
use App\Models\Students;
use App\Models\Classes;
use App\Models\User;
use App\Models\ExamSchedule;
use App\Models\Fees;
use App\Models\Payments;
use App\Models\Assignments;
use App\Models\Faculty;
use App\Models\Subject;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;


class FacultyDash extends Controller
{
    public function index()
    {  
        $userId = auth()->user()->id;
        $faculty = Faculty::where('user_id', $userId)->first();
        return view('faculty.index', ['faculty' => $faculty]);
    }
    

    public function printId()
    {  
        $userId = auth()->user()->id;
        $faculty = Faculty::where('user_id', $userId)->first();
        return view('faculty.printId', ['faculty' => $faculty]);
    }


    public function assignments()
    {  
        $userId = auth()->user()->id;
        $faculty = Faculty::where('user_id', $userId)->first();

        $assignments = Assignments::where('faculty_id',$faculty->id)->get();
        return view('faculty.assignments', ['assignments' => $assignments]);
    }

    
    public function assignmentsCreate()
    {  
        $classes = Classes::all();
        $sub = Subject::all();
        return view('faculty.createView',['classes'=> $classes,  'sub'=> $sub ]);
    }
   
    
    public function store(Request $request)
    {
        $userId = auth()->user()->id;
        $faculty = Faculty::where('user_id', $userId)->first();

        $filepath = public_path('/files/assignments/');
        !is_dir($filepath) && mkdir($filepath, 0777, true);
        
        if ($request->hasFile('resume_upload')) {
            $resumeName = time() . '.' . $request->resume_upload->extension();
            $request->resume_upload->move($filepath, $resumeName);
        }
            $ass = new Assignments;
            $ass->faculty_id = $faculty->id;
            $ass->class_id = $request->input('class_id');
            $ass->subject_id = $request->input('subject_id');
            $ass->name = $request->input('name');
            $ass->start_date = $request->input('start_date');
            $ass->end_date = $request->input('end_date');
            $ass->file_upload = $resumeName;
            $ass->school_id = 1;
            $ass->save();
    
            return redirect(route('fac_assignments'));
        } 

        public function attendence()
        {  
            $userId = auth()->user()->id;
            $faculty = Faculty::where('user_id', $userId)->first();

            $classes = Classes::where('faculty_id',$faculty->id)->get();
            return view('faculty.attenndence', ['classes'=>$classes]);
   
        }
    

}
