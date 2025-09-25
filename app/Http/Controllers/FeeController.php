<?php

namespace App\Http\Controllers;
use App\Models\Fees;
use App\Models\Classes;
use App\Models\Logs;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Support\Facades\Date; // Import the Date class
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class FeeController extends Controller
{

    public function index()
    {  
        $userId = auth()->user()->id;
        $admin = Admin::where('user_id', $userId)->first();
        $fees = Fees::whereHas('class', function ($query) use ($admin) {
            $query->where('school_id', $admin->school_id);
        })->get();
        return view('dashboard.fees.allrecords', ['fees' => $fees]);
    }
    
    public function create()
    {
 
        $userId = auth()->user()->id;
        $admin = Admin::where('user_id', $userId)->first();
        $classes= Classes::where('school_id',  $admin->school_id)->get();
        return view('dashboard.fees.createView',['classes'=> $classes]);
    }
    

 public function destroy($id)
 {
     try {
         $item = Fees::findOrFail($id);
     
         $item->delete();
     
         return redirect()->route('allFeeRecords')->with('success', 'Record deleted successfully.');
     } catch (ModelNotFoundException $e) {
         return redirect()->route('allFeeRecords')->with('error', 'Record not found.');
     } catch (\Exception $e) {
         return redirect()->route('allFeeRecords')->with('error', 'An error occurred while deleting the record.');
     }
  }

    public function store(Request $request)
    {
            $student = new Fees;
            $student->student_id = $request->input('student_id');
            $student->class_id = $request->input('class_id');
            $student->fee_type = $request->input('fee_type');
            $student->due_fee = $request->input('due_fee');
            $student->total_Fee = $request->input('total_Fee');
            $student->created_on = $request->input('created_on');
            $student->free_payment_from = $request->input('free_payment_from');
            $student->free_payment_to = $request->input('free_payment_to');
            $student->reason_for_fee = $request->input('reason_for_fee');
            $student->payment_status = $request->input('payment_status');
            $student->tution_Fee = $request->input('tution_Fee');
            $student->created_on = Date::today();
            $student->save();
            return redirect(route('allFeeRecords'));
     } 
     
    public function edit($id)
    {
        $fee = Fees::find($id);
        if (!$fee) {
            abort(404);
        }
        return view('dashboard.fees.editView', ['fee' => $fee]);
    }
    

    public function update(Request $request,$id)
    {
        $fee = Fees::find($id);
        if (!$fee) {
            abort(404);
        }
        $fee->fee_type = $request->input('fee_type');
        $fee->due_fee = $request->input('due_fee');
        $fee->total_Fee = $request->input('total_Fee');
        $fee->free_payment_from = $request->input('free_payment_from');
        $fee->free_payment_to = $request->input('free_payment_to');
        $fee->reason_for_fee = $request->input('reason_for_fee');
        $fee->payment_status = $request->input('payment_status');
        $fee->tution_Fee = $request->input('tution_Fee');
        $fee->save();

        return redirect(route('allFeeRecords'));
    }




        
    }