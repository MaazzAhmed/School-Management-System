<?php

namespace App\Http\Controllers;
use App\Models\Students;
use App\Models\Classes;
use App\Models\Role;
use App\Models\Logs;
use App\Models\User;
use App\Models\Admin;
use Illuminate\Support\Facades\Date; // Import the Date class
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class StudentController extends Controller
{

public function index()
{  
    $userId = auth()->user()->id;
    $admin = Admin::where('user_id', $userId)->first();
    $student= Students::where('school_id',  $admin->school_id)->get();

    return view('dashboard.student.allrecords', ['student' => $student]);
}



 public function destroy($id)
{
    try {
        $item = Students::findOrFail($id);
    
        $item->delete();
    
        return redirect()->route('allStudentRecords')->with('success', 'Record deleted successfully.');
    } catch (ModelNotFoundException $e) {
        return redirect()->route('allStudentRecords')->with('error', 'Record not found.');
    } catch (\Exception $e) {
        return redirect()->route('allStudentRecords')->with('error', 'An error occurred while deleting the record.');
    }
 }


public function show($id)
{
    $student = Students::find($id);
    if (!$student) {
        abort(404);
    }
  
    return view('dashboard.student.entryView', ['student' => $student]);
}




public function generateUniqueRandomNumberWithPrefix($prefix) {
    do {
        $randomNumber = mt_rand(1, 99999);
        $formattedNumber = str_pad($randomNumber, 5, '0', STR_PAD_LEFT);
        $generatedNumber = $prefix . $formattedNumber;

        // Check if the generated number already exists in the database
        $exists = Students::where('roll_no', $generatedNumber)
            ->orWhere('enrollment_no', $generatedNumber)
            ->orWhere('application_no', $generatedNumber)
            ->exists();
    } while ($exists);

    return $generatedNumber;
}


public function create()
{
    $rollNumber = $this->generateUniqueRandomNumberWithPrefix('B1-');
    $applicationNumber = $this->generateUniqueRandomNumberWithPrefix('AP-');
    $enrollmentNumber = $this->generateUniqueRandomNumberWithPrefix('EM-');
    $userId = auth()->user()->id;
    $admin = Admin::where('user_id', $userId)->first();

    $class= Classes::where('school_id',  $admin->school_id)->get();    


    return view('dashboard.student.createView', ['classes' => $class , 'enrollmentNumber' => $enrollmentNumber , 'roll_no' => $rollNumber, 'application_no' => $applicationNumber ]);
}

public function store(Request $request)
{

    try{
    // Create directories if they don't exist
    $imgpath = public_path('files/student/images/');
    !is_dir($imgpath) && mkdir($imgpath, 0777, true);
    
    if ($request->hasFile('faculty_image_upload')) {
        $imageName = time() . '.' . $request->faculty_image_upload->extension();
        $request->faculty_image_upload->move($imgpath, $imageName);
    }

        $user = new User;
        $user->name =  $request->input('name');
        $user->email =$request->input('email');
        $user->password =  Hash::make($request->input('password'));
        
        $facultyRole = Role::where('name', 'Student')->first();
        if (!$facultyRole) {
            // If it doesn't exist, create a new one
            $facultyRole = Role::create(['name' => 'Student']);
        }
        $user->role_id = $facultyRole->id;
        $user->save(); 


        $userId = auth()->user()->id;
        $x = Admin::where('user_id', $userId)->first();

       

        $student = new Students;
        $student->name = $request->input('name');
        $student->application_no = $request->input('application_no');
        $student->dob = $request->input('dob');
        $student->email = $request->input('email');
        $student->contact_no = $request->input('contact_no');
        $student->father_name = $request->input('father_name');
        $student->enrollment_no = $request->input('enrollment_no');
        $student->roll_no = $request->input('roll_no');
        $student->session = "0";
        $student->gender = $request->input('gender');
        $student->image = $imageName;
        $student->school_id = $x->school_id;
        $student->class_id =  $request->input('class_id');
        $student->address =  $request->input('address');
        $student->user_id =  $user->id;

        $facultyRole = Role::where('name', 'Student')->first();
        if (!$facultyRole) {
            // If it doesn't exist, create a new one
            $facultyRole = Role::create(['name' => 'Student']);
        }
        $student->role_id = $facultyRole->id;
        
        $student->save();

        return redirect(route('allStudentRecords'));
    }
        catch (\Exception $e) {

            echo "<script>alert('Unexpected Error Occured')</script>";
            $rollNumber = $this->generateUniqueRandomNumberWithPrefix('B1-');
            $applicationNumber = $this->generateUniqueRandomNumberWithPrefix('AP-');
            $enrollmentNumber = $this->generateUniqueRandomNumberWithPrefix('EM-');
        
        
            $classes = Classes::all();
            
        
        
            return view('dashboard.student.createView', ['classes' => $classes , 'enrollmentNumber' => $enrollmentNumber , 'roll_no' => $rollNumber, 'application_no' => $applicationNumber ]);
            
        }
    } 






    public function edit($id)
    {
    
        $classes = Classes::all();

        $student = Students::find($id);
        if (!$student) {
            abort(404);
        }
      
        return view('dashboard.student.editView', ['student' => $student,'classes'=>$classes]);
    }
    

    public function update(Request $request,$id)
    {   
    
        $imgpath = public_path('files/student/images/');
        !is_dir($imgpath) && mkdir($imgpath, 0777, true);
        
    
        $faculty = Students::find($id);
    
        if (!$faculty) {
            abort(404);
        }
        $imageName  = $faculty->image;
        
        if ($request->hasFile('faculty_image_upload')) {
            $imageName = time() . '.' . $request->faculty_image_upload->extension();
            $request->faculty_image_upload->move($imgpath, $imageName);
        }
            $faculty->name = $request->input('name');
            $faculty->dob = $request->input('dob');
            $faculty->email = $request->input('email');
            $faculty->contact_no = $request->input('contact_no');
            $faculty->father_name = $request->input('father_name');
            $faculty-> gender= $request->input('gender');
            $faculty->address = $request->input('address');
            $faculty->class_id = $request->input('class_id');
            $faculty->image = $imageName;
            $faculty->save();
            return redirect(route('allStudentRecords'));
        }




}




