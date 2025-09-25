<?php

namespace App\Http\Controllers;
use App\Models\Expense;
use App\Models\Role;
use App\Models\Logs;
use App\Models\User;
use Illuminate\Support\Facades\Date; // Import the Date class
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class ExpenseController extends Controller
{

    public function index()
    {  
        $expenses = Expense::all();
        return view('dashboard.expenses.allrecords', ['expenses' => $expenses]);
    }
    
    public function destroy($id)
    {
        try{
        $item = Expense::findOrFail($id);
        $item->delete();
        return redirect(route('allExpenseRecords'));
        }
        catch (Exception $e){
            return redirect()->route('items.index')
            ->with('success', ' Delete operations cannot be performed .');
        }
     }
    public function create()
    {
        return view('dashboard.expenses.createView');
    }
    
    public function store(Request $request)
    {
    
        // Create directories if they don't exist
        $imgpath = public_path('files/expenses/');
        !is_dir($imgpath) && mkdir($imgpath, 0777, true);
        
        if ($request->hasFile('faculty_image_upload')) {
            $imageName = time() . '.' . $request->faculty_image_upload->extension();
            $request->faculty_image_upload->move($imgpath, $imageName);
        }
        
        
            $student = new Expense;
            $student->title = $request->input('title');
            $student->amount = $request->input('amount');
            $student->date = $request->input('date');
            $student->{'paid to'} = $request->input('paid_to');
            $student->type = $request->input('type');
            $student->Description = $request->input('desc');
            $student->receipt = $imageName;
          
            $student->save();
    
            return redirect(route('allExpenseRecords'));
        }
        
        






        
public function edit($id)
{
    $exp = Expense::find($id);
    if (!$exp) {
        abort(404);
    }
    return view('dashboard.expenses.editView', ['exp' => $exp]);
}


public function update(Request $request,$id)
{

    $imgpath = public_path('files/expenses/images/');
    !is_dir($imgpath) && mkdir($imgpath, 0777, true);
    
    $exp = Expense::find($id);
    if (!$exp) {
        abort(404);
    }
    $imageName  = $exp->receipt;
    if ($request->hasFile('faculty_image_upload')) {
        $imageName = time() . '.' . $request->faculty_image_upload->extension();
        $request->faculty_image_upload->move($imgpath, $imageName);
    }
    $exp->title = $request->input('title');
    $exp->amount = $request->input('amount');
    $exp->type = $request->input('type');
    $exp->Description = $request->input('desc');
    $exp->receipt = $imageName;
    $exp->save();

    return redirect(route('allExpenseRecords'));
}

 }
