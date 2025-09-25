<?php


namespace App\Http\Controllers;
use App\Models\NoticeBoard;
use App\Models\Classes;
use App\Models\Role;
use App\Models\Logs;
use App\Models\User;
use Illuminate\Support\Facades\Date; // Import the Date class
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Admin;


class NoticeBoardController extends Controller
{
    public function index()
    {  
        $userId = auth()->user()->id;
        $admin = Admin::where('user_id', $userId)->first();
        $dc= NoticeBoard::where('school_id',  $admin->school_id)->get();

        return view('dashboard.noticeBoard.allrecords', ['dress_code' => $dc]);
    }

    
public function show($id)
{
    $student = NoticeBoard::find($id);
    if (!$student) {
        abort(404);
    }
  
    return view('dashboard.noticeBoard.entryView', ['student' => $student]);
}



public function destroy($id)
{
    try{
    $item = NoticeBoard::findOrFail($id);
    $item->delete();
    
    return redirect(route('allnoticeBoardRecords'));
    }
    catch (Exception $e){
        return redirect()->route('items.index')
        ->with('success', ' Delete operations cannot be performed .');
    }
 }


public function create()
{
   $role = Role::all();


    return view('dashboard.noticeBoard.createView',['role'=>$role]);
}


public function store(Request $request)
{
    $userId = auth()->user()->id;
    $x = Admin::where('user_id', $userId)->first();
 
    $imgpath = public_path('files/noticeBoard/');
    !is_dir($imgpath) && mkdir($imgpath, 0777, true);
 
 if ($request->hasFile('faculty_image_upload')) {
     $imageName = time() . '.' . $request->faculty_image_upload->extension();
     $request->faculty_image_upload->move($imgpath, $imageName);


     $student = new NoticeBoard;
     $student->heading = $request->input('heading');
     $student->subheading = $request->input('subheading');
     $student->description = $request->input('description');
     $student->image = $imageName;
     $student->school_id =  $x->school_id;
     $student->role_id  =  $request->input('role_id');
     $student->save();
     return redirect(route('allnoticeBoardRecords'));


 }


}



public function edit($id)
{

    $role = Role::all();

    
    $exp = NoticeBoard::find($id);
    if (!$exp) {
        abort(404);
    }
    return view('dashboard.noticeBoard.editView', ['exp' => $exp,'role'=> $role]);
}


public function update(Request $request,$id)
{

    $imgpath = public_path('files/noticeBoard/');
    !is_dir($imgpath) && mkdir($imgpath, 0777, true);
    $exp = NoticeBoard::find($id);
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

    return redirect(route('allnoticeBoardRecords'));

}


    
    }
