<?php

namespace App\Http\Controllers;
use App\Models\Faculty;
use App\Models\Classes;
use App\Models\Subject;
use App\Models\Students;
use App\Models\Assignments;
use App\Models\AssignmentSubmission;
use App\Models\Logs;
use App\Models\User;
use Illuminate\Support\Facades\Date; 
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class AssignmentsController extends Controller
{
    
    public function index()
    {
        $ass = Assignments::all();
        return view('dashboard.assignments.allrecords', ['ass' => $ass]);
    }
    

    public function create()
    {
        $classes = Classes::all();
        $faculty = Faculty::all();
        $sub = Subject::all();
        return view('dashboard.assignments.createView',['classes'=> $classes, 'faculty'=> $faculty, 'sub'=> $sub ]);
    }
    







    public function store(Request $request)
    {
        $filepath = public_path('/files/assignments/');
        !is_dir($filepath) && mkdir($filepath, 0777, true);
        
        if ($request->hasFile('resume_upload')) {
            $resumeName = time() . '.' . $request->resume_upload->extension();
            $request->resume_upload->move($filepath, $resumeName);
        }
            $ass = new Assignments;
            $ass->faculty_id = $request->input('faculty_id');
            $ass->class_id = $request->input('class_id');
            $ass->subject_id = $request->input('subject_id');
            $ass->name = $request->input('name');
            $ass->start_date = $request->input('start_date');
            $ass->end_date = $request->input('end_date');
            $ass->file_upload = $resumeName;
            $ass->school_id = 1;
            $ass->save();
    
            return redirect(route('fac_assignments'));
        } 


        public function destroy($id)
        {
            try{
            $item = Assignments::findOrFail($id);
            $item->delete();
            return redirect(route('fac_assignments'));

            return redirect()->route('items.index')
                ->with('success', 'Deleted successfully.');
            }
            catch (Exception $e){
                return redirect()->route('items.index')
                ->with('success', ' Delete operations cannot be performed .');
            }

         }
        


        public function submissions($id){
            $ass =    Assignments::where('id',$id)->first();
            return view('dashboard.assignments.submit',['ass'=> $ass]);
       }
   
       
       public function submissionsPost(Request $request, $id){

        $filepath = public_path('/files/assignments/submit/');
        !is_dir($filepath) && mkdir($filepath, 0777, true);
        if ($request->hasFile('resume_upload')) {
            $resumeName = time() . '.' . $request->resume_upload->extension();
            $request->resume_upload->move($filepath, $resumeName);
        }
        $userId = auth()->user()->id;
        $x = Students::where('user_id', $userId)->first();

        $ass =    Assignments::where('id',$id)->first();
        $sub = new AssignmentSubmission;
        $sub->assign_id = $ass->id;
        $sub->student_id = $x->id;
        $sub->file = $resumeName;
        $sub->marks = 0;
        $sub->submit_date = Date::today();
        $sub->save(); 
        
       }



       public function viewSubmissions($id){
            $x = AssignmentSubmission::where('assign_id',$id)->get();
            return view('faculty.viewsubmssion', ['x' => $x]);
       }


       public function updateMarks(Request $request,$id){
        $x = AssignmentSubmission::where('id',$id)->first();
        $x->marks = $request->input('marks');
        $x->save();
       }

    public function edit($id)
    {
        $classes = Classes::all();
        $faculty = Faculty::all();
        $sub = Subject::all();
        $exp = Assignments::find($id);
        if (!$exp) {
            abort(404);
        }
        return view('dashboard.assignments.editView', ['exp' => $exp,'classes'=> $classes, 'faculty'=> $faculty, 'sub'=> $sub ]);
    }


    public function update(Request $request,$id)
    {

        $imgpath = public_path('files/assignments/');
        !is_dir($imgpath) && mkdir($imgpath, 0777, true);
        $exp = Assignments::find($id);
        if (!$exp) {
            abort(404);
        }
        $imageName  = $exp->file_upload;
        if ($request->hasFile('faculty_image_upload')) {
            $imageName = time() . '.' . $request->faculty_image_upload->extension();
            $request->faculty_image_upload->move($imgpath, $imageName);
        }
        $exp->faculty_id = $request->input('faculty_id');
        $exp->class_id = $request->input('class_id');
        $exp->subject_id = $request->input('subject_id');
        $exp->name = $request->input('name');
        $exp->start_date = $request->input('start_date');
        $exp->end_date = $request->input('end_date');
        $exp->file_upload = $imageName;
        $exp->save();
        return redirect(route('fac_assignments'));

    }


    }

