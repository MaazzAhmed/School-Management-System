<?php

namespace App\Http\Controllers;
use App\Models\Subject;
use App\Models\Faculty;
use App\Models\Classes;
use App\Models\Assignments;
use App\Models\Admin;
use App\Models\Logs;
use App\Models\User;
use Illuminate\Support\Facades\Date; // Import the Date class
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SubjectController extends Controller
{





    
public function index()
{  
        $userId = auth()->user()->id;

        $admin = Admin::where('user_id', $userId)->first();

        $sub = Subject::whereHas('class', function ($query) use ($admin) {
        $query->where('school_id', $admin->school_id);
        })->get();

        return view('dashboard.subject.allrecords', ['sub' => $sub]);
}

public function destroy($id)
{
    try {
        $item = Subject::findOrFail($id);
    
        $item->delete();
    
        return redirect()->route('allSubjectRecords')->with('success', 'Record deleted successfully.');
    } catch (ModelNotFoundException $e) {
        return redirect()->route('allSubjectRecords')->with('error', 'Record not found.');
    } catch (\Exception $e) {
        return redirect()->route('allSubjectRecords')->with('error', 'An error occurred while deleting the record.');
    }
 }


public function create()
{
    $userId = auth()->user()->id;
    $admin = Admin::where('user_id', $userId)->first();
    $classes= Classes::where('school_id',  $admin->school_id)->get();
    $faculty= Faculty::where('school_id',  $admin->school_id)->get();

    return view('dashboard.subject.createView',['classes'=> $classes, 'faculty'=> $faculty]);
}

public function store(Request $request)
{
        $sub = new Subject;
        $sub->name = $request->input('name');
        $sub->faculty_id = $request->input('teacher_id');
        $sub->class_id = $request->input('class_id');
        $sub->save();
        return redirect(route('allSubjectRecords'));
    } 
    
    
    public function edit($id)
    {
    
        $classes = Classes::all();
        $faculty = Faculty::all();    
        
        $exp = Subject::find($id);
        if (!$exp) {
            abort(404);
        }
        return view('dashboard.subject.editView', ['exp' => $exp,'classes'=> $classes,'faculty'=> $faculty ]);
    }
    
    
    public function update(Request $request,$id)
    {
    
        
        $exp = Subject::find($id);
        if (!$exp) {
            abort(404);
        }
        $exp->name = $request->input('name');
        $exp->faculty_id = $request->input('teacher_id');
        $exp->class_id = $request->input('class_id');
        $exp->save();
    
        return redirect(route('allSubjectRecords'));
    
    }


}




