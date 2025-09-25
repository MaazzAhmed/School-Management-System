<?php

namespace App\Http\Controllers;
use App\Models\Faculty;
use App\Models\Role;
use App\Models\Logs;
use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Facades\Date; // Import the Date class
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class FacultyController extends Controller
{


    
public function generateUniqueRandomNumberWithPrefix($prefix) {
    do {
        $randomNumber = mt_rand(1, 99999);
        $formattedNumber = str_pad($randomNumber, 5, '0', STR_PAD_LEFT);
        $generatedNumber = $prefix . $formattedNumber;

        // Check if the generated number already exists in the database
        $exists = Faculty::where('faculty_code', $generatedNumber)
            ->exists();
    } while ($exists);

    return $generatedNumber;
}


  



 public function destroy($id)
{
    try {
        $item = Faculty::findOrFail($id);
    
        $item->delete();
    
        return redirect()->route('allFacultyRecords')->with('success', 'Record deleted successfully.');
    } catch (ModelNotFoundException $e) {
        return redirect()->route('allFacultyRecords')->with('error', 'Record not found.');
    } catch (\Exception $e) {
        return redirect()->route('allFacultyRecords')->with('error', 'An error occurred while deleting the record.');
    }
 }


public function index()
{
    $userId = auth()->user()->id;
    $admin = Admin::where('user_id', $userId)->first();
    $faculty= Faculty::where('school_id',  $admin->school_id)->get();

  
    return view('dashboard.faculty.allrecords', ['faculty' => $faculty]);
}



public function edit($id)
{


    $faculty = Faculty::find($id);
    if (!$faculty) {
        abort(404);
    }
  
    return view('dashboard.faculty.editView', ['faculty' => $faculty]);
}



public function update(Request $request,$id)
{

    $imgpath = public_path('files/faculty/images/');
    !is_dir($imgpath) && mkdir($imgpath, 0777, true);
    
    $faculty = Faculty::find($id);

    if (!$faculty) {
        abort(404);
    }
    $imageName  = $faculty->faculty_image_upload;
    
    if ($request->hasFile('faculty_image_upload')) {
        $imageName = time() . '.' . $request->faculty_image_upload->extension();
        $request->faculty_image_upload->move($imgpath, $imageName);
    }
        $faculty->faculty_name = $request->input('faculty_name');
        $faculty->gender = $request->input('gender');
        $faculty->total_experience = $request->input('total_experience');
        $faculty->contact_no = $request->input('contact_no');
        $faculty->dob = $request->input('dob');
        $faculty->address = $request->input('address');
        $faculty->interest_area = $request->input('interest_area');
        $faculty->mail_id = $request->input('mail_id');
        $faculty->faculty_image_upload = $imageName;
        $faculty->save();

        return redirect()->route('allFacultyRecords');
    }



public function create()
{
    $fcode = $this->generateUniqueRandomNumberWithPrefix('FC-');

    return view('dashboard.faculty.createView' , ['fcode'=>$fcode]);
}

public function store(Request $request)
{

    try{
        $imgpath = public_path('files/faculty/images/');
    !is_dir($imgpath) && mkdir($imgpath, 0777, true);
    
    $resumepath = public_path('/files/faculty/resume/');
    !is_dir($resumepath) && mkdir($resumepath, 0777, true);
    
    // Process image upload
    if ($request->hasFile('faculty_image_upload')) {
        $imageName = time() . '.' . $request->faculty_image_upload->extension();
        $request->faculty_image_upload->move($imgpath, $imageName);
    }
    
    // Process resume upload
    if ($request->hasFile('resume_upload')) {
        $resumeName = time() . '.' . $request->resume_upload->extension();
        $request->resume_upload->move($resumepath, $resumeName);
    }
   
    $user = new User;
    $user->name =  $request->input('faculty_name');
    $user->email =$request->input('mail_id');
    $user->password =  Hash::make($request->input('password'));
    
    $facultyRole = Role::where('name', 'Faculty')->first();
    if (!$facultyRole) {
        // If it doesn't exist, create a new one
        $facultyRole = Role::create(['name' => 'Faculty']);
    }
    $user->role_id = $facultyRole->id;
    $user->save(); 


    $userId = auth()->user()->id;
    $x = Admin::where('user_id', $userId)->first();

    
        $faculty = new Faculty;
        $faculty->faculty_name = $request->input('faculty_name');
        $faculty->gender = $request->input('gender');
        $faculty->total_experience = $request->input('total_experience');
        $faculty->contact_no = $request->input('contact_no');
        $faculty->faculty_code = $request->input('faculty_code');
        $faculty->dob = $request->input('dob');
        $faculty->address = $request->input('address');
        $faculty->interest_area = $request->input('interest_area');
        $faculty->mail_id = $request->input('mail_id');
        $faculty->resume_upload = $resumeName;
        $faculty->faculty_image_upload = $imageName;
        $faculty->school_id = $x->school_id;
        $faculty->joining_date = Date::today();
        $faculty->user_id = $user->id;
        $facultyRole = Role::where('name', 'Faculty')->first();
        if (!$facultyRole) {
            $facultyRole = Role::create(['name' => 'Faculty']);
        }
        $faculty->role_id = $facultyRole->id;
        
        $faculty->save();

        return redirect(route('allFacultyRecords'));

    }
    catch (\Exception $e) {

        echo "<script>alert('Unexpected Error Occured')</script>";
        $fcode = $this->generateUniqueRandomNumberWithPrefix('FC-');

    return view('dashboard.faculty.createView' , ['fcode'=>$fcode]);

    }
    
    } 
}




