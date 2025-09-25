<?php


namespace App\Http\Controllers;
use App\Models\DressCode;
use App\Models\Classes;
use App\Models\Role;
use App\Models\Admin;
use App\Models\Logs;
use App\Models\User;
use Illuminate\Support\Facades\Date; // Import the Date class
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class DressCodeController extends Controller
{
    public function index()
    {  
        $userId = auth()->user()->id;
        $admin = Admin::where('user_id', $userId)->first();
        $dc= DressCode::where('school_id',  $admin->school_id)->get();

        return view('dashboard.dresscode.allrecords', ['dress_code' => $dc]);
    }

    
public function show($id)
{
    $student = DressCode::find($id);
    if (!$student) {
        abort(404);
    }
  
    return view('dashboard.dresscode.entryView', ['student' => $student]);
}

public function destroy($id)
{
    try{
    $item = DressCode::findOrFail($id);
    $item->delete();
    return redirect()->route('alldressCodeRecords')
        ->with('success', 'Deleted successfully.');
    }
    catch (Exception $e){
        return redirect()->route('items.index')
        ->with('success', ' Delete operations cannot be performed .');
    }
 }

public function create()
{
   $role = Role::all();


    return view('dashboard.dresscode.createView',['role'=>$role]);
}


public function store(Request $request)
{
 // Create directories if they don't exist
 $imgpath = public_path('files/dresscode/');
 !is_dir($imgpath) && mkdir($imgpath, 0777, true);
 
 if ($request->hasFile('faculty_image_upload')) {
     $imageName = time() . '.' . $request->faculty_image_upload->extension();
     $request->faculty_image_upload->move($imgpath, $imageName);

     $userId = auth()->user()->id;
     $admin = Admin::where('user_id', $userId)->first();

     $student = new DressCode;
     $student->heading = $request->input('heading');
     $student->subheading = $request->input('subheading');
     $student->description = $request->input('description');
     $student->image = $imageName;
     $student->school_id = $admin->school_id;
     $student->role_id  =  $request->input('role_id');
     $student->save();

     return redirect(route('alldressCodeRecords'));

    
     

 }


}



public function edit($id)
{
    $role = Role::all();
    $exp = DressCode::find($id);
    if (!$exp) {
        abort(404);
    }
    return view('dashboard.dresscode.editView', ['exp' => $exp,'role'=> $role]);
}


public function update(Request $request,$id)
{

    $imgpath = public_path('files/dresscode/');
    !is_dir($imgpath) && mkdir($imgpath, 0777, true);

    $exp = DressCode::find($id);
    if (!$exp) {
        abort(404);
    }
    
    $imageName  = $exp->image;
    
    if ($request->hasFile('faculty_image_upload')) {
        $imageName = time() . '.' . $request->faculty_image_upload->extension();
        $request->faculty_image_upload->move($imgpath, $imageName);
    }
    $exp->heading = $request->input('heading');
    $exp->subheading = $request->input('subheading');
    $exp->description = $request->input('description');
    $exp->image = $imageName;
    $exp->role_id  =  $request->input('role_id');
    $exp->save();
    
    return redirect(route('alldressCodeRecords'));

}

    
    }
