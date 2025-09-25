<?php


namespace App\Http\Controllers;
use App\Models\TimeTables;
use App\Models\Subject;
use App\Models\Faculty;
use App\Models\Classes;
use App\Models\Logs;
use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Facades\Date; // Import the Date class
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TimetableController extends Controller
{
 
    public function index()
    {  
        $userId = auth()->user()->id;
        $admin = Admin::where('user_id', $userId)->first();
        $sub = TimeTables::whereHas('class', function ($query) use ($admin) {
            $query->where('school_id', $admin->school_id);
        })->get();

        return view('dashboard.timetable.allrecords', ['sub' => $sub]);
    }



    public function destroy($id)
    {
        try {
            $item = TimeTables::findOrFail($id);
        
            $item->delete();
        
            return redirect()->route('allTimeTableRecords')->with('success', 'Record deleted successfully.');
        } catch (ModelNotFoundException $e) {
            return redirect()->route('allTimeTableRecords')->with('error', 'Record not found.');
        } catch (\Exception $e) {
            return redirect()->route('allTimeTableRecords')->with('error', 'An error occurred while deleting the record.');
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


        return view('dashboard.timetable.createView',['classes'=> $classes, 'faculty'=> $faculty, 'sub'=> $sub ]);
    }


    public function edit($id)
    {
        $sub = TimeTables::where('id', $id);
        $classes = Classes::all();
        $faculty = Faculty::all();
        $sub = Subject::all();
        return view('dashboard.timetable.createView',['sub'=>$sub,'classes'=> $classes, 'faculty'=> $faculty, 'sub'=> $sub ]);
    }


    public function update($id){
        $sub = TimeTables::where('id', $id);
        $day = $request->input('day');
        $start_time = $request->input('start_time');
        $end_time = $request->input('end_time');
        $faculty_id = $request->input('faculty_id');
        $school_id = $request->input('school_id');
        $class_id = $request->input('class_id');
        $subject_id = $request->input('subject_id');
        $venue = $request->input('venue');

        $conflict = TimeTables::where('day', $day)
        ->where('start_time', '<', $end_time)
        ->where('end_time', '>', $start_time)
        ->where(function ($query) use ($faculty_id, $school_id, $class_id, $subject_id, $venue) {
            $query->where(function ($subQuery) use ($faculty_id) {
                $subQuery->where('faculty_id', $faculty_id);
            });
            $query->orWhere(function ($subQuery) use ($school_id, $class_id, $subject_id, $venue) {
                $subQuery->where('school_id', $school_id)
                    ->where('class_id', $class_id)
                    ->where('subject_id', $subject_id)
                    ->where('venue', $venue);
            });
        })
        ->exists();
 
        
        if (!$conflict){
        $emp = TimeTables::where('id', $id);
            $emp->faculty_id = $request->input('faculty_id');
            $emp->class_id = $request->input('class_id');
            $emp->subject_id = $request->input('subject_id');
            $emp->venue = $request->input('venue');
            $emp->from_date = $request->input('from_date');
            $emp->to_date = $request->input('to_date');
            $emp->start_time = $request->input('start_time');
            $emp->end_time = $request->input('end_time');
            $emp->day = $request->input('day');
            $emp->school_id = 1;
            $emp->save();
         return redirect(route('allTimeTableRecords'));

    
        }
        else{
            return back()->with('error', 'Timetable conflict detected.');

        }

        
    } 





    

    public function show($id)
    {



    $sub = TimeTables::where('class_id', $id)
    ->orderBy('day')->with('subject')
    ->get();

        return view('dashboard.timetable.viewtimetable',['sub'=>$sub]);
    }




    public function store(Request $request)
    {

        $day = $request->input('day');
        $start_time = $request->input('start_time');
        $end_time = $request->input('end_time');
        $faculty_id = $request->input('faculty_id');
        $school_id = $request->input('school_id');
        $class_id = $request->input('class_id');
        $subject_id = $request->input('subject_id');
        $venue = $request->input('venue');

        $conflict = TimeTables::where('day', $day)
        ->where('start_time', '<', $end_time)
        ->where('end_time', '>', $start_time)
        ->where(function ($query) use ($faculty_id, $school_id, $class_id, $subject_id, $venue) {
            $query->where(function ($subQuery) use ($faculty_id) {
                $subQuery->where('faculty_id', $faculty_id);
            });
            $query->orWhere(function ($subQuery) use ($school_id, $class_id, $subject_id, $venue) {
                $subQuery->where('school_id', $school_id)
                    ->where('class_id', $class_id)
                    ->where('subject_id', $subject_id)
                    ->where('venue', $venue);
            });
        })
        ->exists();
 
        
        if (!$conflict){
            $emp = new TimeTables;
            $emp->faculty_id = $request->input('faculty_id');
            $emp->class_id = $request->input('class_id');
            $emp->subject_id = $request->input('subject_id');
            $emp->venue = $request->input('venue');
            $emp->from_date = $request->input('from_date');
            $emp->to_date = $request->input('to_date');
            $emp->start_time = $request->input('start_time');
            $emp->end_time = $request->input('end_time');
            $emp->day = $request->input('day');
            $emp->school_id = 1;
            $emp->save();
         return redirect(route('allTimeTableRecords'));

    
        }
        else{
            return back()->with('error', 'Timetable conflict detected.');

        }

        
    } 
}
