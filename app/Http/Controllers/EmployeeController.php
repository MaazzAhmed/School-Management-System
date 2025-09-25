<?php

namespace App\Http\Controllers;
use App\Models\Employee;
use App\Models\Role;
use App\Models\Logs;
use App\Models\User;
use Illuminate\Support\Facades\Date; // Import the Date class
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class EmployeeController extends Controller
{
    
    
public function index()
{  
    $userId = auth()->user()->id;
    $admin = Admin::where('user_id', $userId)->first();
    $emp= Employee::where('school_id',  $admin->school_id)->get();

    return view('dashboard.employee.allrecords', ['emp' => $emp]);
}


public function show($id)
{
    $emp = Employee::find($id);
    if (!$faculty) {
        abort(404);
    }
  
    return view('dashboard.employee.entryView', ['emp' => $emp]);
}
public function create()
{
    return view('dashboard.employee.createView');
}




 public function destroy($id)
{
    try {
        $item = Employee::findOrFail($id);
    
        $item->delete();
    
        return redirect()->route('allEmployeeRecords')->with('success', 'Record deleted successfully.');
    } catch (ModelNotFoundException $e) {
        return redirect()->route('allEmployeeRecords')->with('error', 'Record not found.');
    } catch (\Exception $e) {
        return redirect()->route('allEmployeeRecords')->with('error', 'An error occurred while deleting the record.');
    }
 }



public function store(Request $request)
{

    try{
    $userId = auth()->user()->id;
    $x = Admin::where('user_id', $userId)->first();

    $imgpath = public_path('files/employee/images/');
    !is_dir($imgpath) && mkdir($imgpath, 0777, true);
    

    $resumepath = public_path('/files/employee/resume/');
    !is_dir($resumepath) && mkdir($resumepath, 0777, true);
    
    
    if ($request->hasFile('faculty_image_upload')) {
        $imageName = time() . '.' . $request->faculty_image_upload->extension();
        $request->faculty_image_upload->move($imgpath, $imageName);
    }
    
    if ($request->hasFile('resume_upload')) {
        $resumeName = time() . '.' . $request->resume_upload->extension();
        $request->resume_upload->move($resumepath, $resumeName);
    }


    $user = new User;
    $user->name =  $request->input('employee_name');
    $user->email =$request->input('mail_id');
    $user->password =  Hash::make($request->input('password'));
    
    $facultyRole = Role::where('name', 'Employee')->first();
    if (!$facultyRole) {
        $facultyRole = Role::create(['name' => 'Employee']);
    }
    $user->role_id = $facultyRole->id;
    $user->save(); 


        $emp = new Employee;
        $emp->employee_name = $request->input('employee_name');
        $emp->gender = $request->input('gender');
        $emp->experience = $request->input('experience');
        $emp->contact_no = $request->input('contact_no');
        $emp->type = $request->input('type');
        $emp->dob = $request->input('dob');
        $emp->address = $request->input('address');
        $emp->qualification = $request->input('qualification');
        $emp->dob = $request->input('dob');
        $emp->mail_id = $request->input('mail_id');
        $emp->resume_upload = $resumeName;
        $emp->image_upload = $imageName;
        $emp->school_id =  $x->school_id;
        $emp->joining_date = Date::today();
        $emp->user_id =  $user->id;

        $facultyRole = Role::where('name', 'Employee')->first();
        if (!$facultyRole) {
            $facultyRole = Role::create(['name' => 'Employee']);
        }
        $emp->role_id = $facultyRole->id;
        $emp->save();
        return redirect(route('allEmployeeRecords'));
    }
    catch (\Exception $e) {

        echo "<script>alert('Unexpected Error Occured')</script>";
        return view('dashboard.employee.createView');

    }
    
    } 





    public function edit($id)
    {
        $employee = Employee::find($id);
        if (!$employee) {
            abort(404);
        }
        return view('dashboard.employee.editView', ['employee' => $employee]);
    }
    

    public function update(Request $request,$id)
    {
    
        $imgpath = public_path('files/employee/images/');
        !is_dir($imgpath) && mkdir($imgpath, 0777, true);
        
    
        $faculty = Employee::find($id);
    
        if (!$faculty) {
            abort(404);
        }
        $imageName  = $faculty->image_upload;
        
        if ($request->hasFile('faculty_image_upload')) {
            $imageName = time() . '.' . $request->faculty_image_upload->extension();
            $request->faculty_image_upload->move($imgpath, $imageName);
        }
            $faculty->employee_name = $request->input('employee_name');
            $faculty->gender = $request->input('gender');
            $faculty->experience = $request->input('experience');
            $faculty->contact_no = $request->input('contact_no');
            $faculty->type = $request->input('type');
            $faculty->dob = $request->input('dob');
            $faculty->address = $request->input('address');
            $faculty->qualification = $request->input('qualification');
            $faculty->mail_id = $request->input('mail_id');
            $faculty->image_upload = $imageName;
            $faculty->save();
    
    
    
    
            return redirect(route('allEmployeeRecords'));
        }



}




