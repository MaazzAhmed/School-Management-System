<?php

namespace App\Http\Controllers;

use App\Models\Marksheet;
use App\Models\Subject;
use App\Models\Faculty;
use App\Models\Classes;

use App\Models\Logs;
use App\Models\Students;
use Illuminate\Support\Facades\Date; // Import the Date class
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class MarksheetController extends Controller
{

public function create(){
    $class = Classes::all();
    return view('dashboard.marks.createView', ['classes' => $class]);
}

public function getStudents(Request $request, $id) {
    $student = Students::where('class_id',$id)->get();
    $subjects = Subject::where('class_id',$id)->get();
    return response()->json(['students' => $student,'subjects'=>$subjects]);
}



public function show ($id){
    $marksheet = Marksheet::where('id', $id)->first();
    $x = json_decode($marksheet->marksheet_data,true);
    return view('dashboard.marks.printMarks', ['marksheet' => $marksheet,'x'=>$x]);


}
public function store(Request $request){

    $marksheetData = $request->input('marksheet_data');

    $mark = new Marksheet;
    $mark->marksheet_data = $marksheetData;
    $mark->student_id = $request->input('student_id');
    $mark->class_id = $request->input('class_id');
    $mark->exam_type = $request->input('exam_type');
    $mark->created_on = Date::today();
    $mark->save();
    return redirect()->route('showmarks',$mark->id);

    
    
}



public function edit(){
    $class = Classes::all();
    return view('dashboard.marks.editView', ['classes' => $class]);
}

public function getMarksheet(Request $request){
    $class = $request->query('class');
    $student = $request->query('student');
    $exam = $request->query('exam');



    $marksheet = Marksheet::where('class_id', $class)
    ->where('student_id', $student)
    ->where('exam_type', $exam)
    ->orderBy('created_on', 'desc')
    ->first();

if ($marksheet) {
    return response()->json(['marksheet' => $marksheet]);
} else {
    return response()->json(['error' => 'Marksheet not found'], 404);
}

}



public function update(Request $request){
    $class = $request->input('class_id');
    $student = $request->input('student_id');
    $exam = $request->input('exam_type');

    $marksheet = Marksheet::where('class_id', $class)
    ->where('student_id', $student)
    ->where('exam_type', $exam)
    ->orderBy('created_on', 'desc')
    ->first();


    $marksheetData = $request->input('marksheet_data');

    $marksheet->marksheet_data = $marksheetData;
    $marksheet->save();
    return redirect()->route('showmarks',$mark->id);


}
}
