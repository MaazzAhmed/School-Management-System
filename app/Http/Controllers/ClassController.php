<?php

namespace App\Http\Controllers;
use App\Models\Classes;
use App\Models\Role;
use App\Models\Logs;
use App\Models\create_Session_table;
use App\Models\User;
use Illuminate\Support\Facades\Date; // Import the Date class
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Admin;
use App\Models\Faculty;

class ClassController extends Controller
{

public function index()
{  
    $userId = auth()->user()->id;
    $admin = Admin::where('user_id', $userId)->first();
    $class= Classes::where('school_id',  $admin->school_id)->get();
    return view('dashboard.classes.allrecords', ['class' => $class]);
}


public function show($id)
{
    $class = Classes::find($id);
    if (!$faculty) {
        abort(404);
    }
  
    return view('dashboard.classes.entryView', ['class' => $class]);
}


public function destroy($id)
{
    try {
        $item = Classes::findOrFail($id);
    
        $item->delete();
    
        return redirect()->route('allClassRecords')->with('success', 'Record deleted successfully.');
    } catch (ModelNotFoundException $e) {
        return redirect()->route('allClassRecords')->with('error', 'Record not found.');
    } catch (\Exception $e) {
        return redirect()->route('allClassRecords')->with('error', 'An error occurred while deleting the record.');
    }
 }


public function create()
{
    $session = create_Session_table::all();

    $userId = auth()->user()->id;
    $admin = Admin::where('user_id', $userId)->first();
    $faculty= Faculty::where('school_id',  $admin->school_id)->get();

    return view('dashboard.classes.createView',['session'=>$session,'faculty'=>$faculty]);
}

public function store(Request $request)
{

    $userId = auth()->user()->id;
    $x = Admin::where('user_id', $userId)->first();
    
        $class = new Classes;
        $class->class_name = $request->input('class_name');
        $class->description = $request->input('description');
        $class->school_id = $x->school_id;
        $class->session_id = $request->input('session_id');
        $class->faculty_id = $request->input('faculty_id');
        $class->created_on = Date::today();
        $class->save();



        return redirect(route('allClassRecords'));

    } 
}




