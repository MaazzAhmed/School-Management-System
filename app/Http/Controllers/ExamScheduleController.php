<?php

namespace App\Http\Controllers;
use App\Models\Subject;
use App\Models\Faculty;
use App\Models\Classes;
use App\Models\ExamSchedule;
use App\Models\Logs;
use App\Models\User;
use Illuminate\Support\Facades\Date; // Import the Date class
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Admin;


class ExamScheduleController extends Controller
{
    public function index()
    {  
        $userId = auth()->user()->id;
        $admin = Admin::where('user_id', $userId)->first();
        $sub= ExamSchedule::where('school_id',  $admin->school_id)->get();

        return view('dashboard.exam_schedule.allrecords', ['sub' => $sub]);
    }

    public function destroy($id)
    {
        try{
        $item = ExamSchedule::findOrFail($id);
        $item->delete();
        return redirect()->route('allExamRecords')
            ->with('success', 'Deleted successfully.');
        }
        catch (Exception $e){
            return redirect()->route('items.index')
            ->with('success', ' Delete operations cannot be performed .');
        }
     }
    

    public function create()
    {
        $userId = auth()->user()->id;

        $admin = Admin::where('user_id', $userId)->first();

        $classes= Classes::where('school_id',  $admin->school_id)->get();

        $faculty= Faculty::where('school_id',  $admin->school_id)->get();
        $sub = Subject::whereHas('class', function ($query) use ($admin) {
        $query->where('school_id', $admin->school_id);
        })->get();


        return view('dashboard.exam_schedule.createView',['classes'=> $classes, 'faculty'=> $faculty, 'sub'=> $sub ]);
    }


    public function store(Request $request)
    {

        $userId = auth()->user()->id;
        $x = Admin::where('user_id', $userId)->first();
    
 
            $emp = new ExamSchedule;
            $emp->class_id = $request->input('class_id');
            $emp->subject_id = $request->input('subject_id');
            $emp->venue = $request->input('venue');
            $emp->from_date = $request->input('from_date');
            $emp->exam_type = $request->input('exam_type');
            $emp->start_time = $request->input('start_time');
            $emp->end_time = $request->input('end_time');
            $emp->school_id =  $x->school_id;
            $emp->save(); 
            return redirect(route('allExamRecords'));

    } 
}
