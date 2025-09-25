<?php

namespace App\Http\Controllers;
use App\Models\Fees;
use App\Models\Payments;
use App\Models\Logs;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Support\Facades\Date; // Import the Date class
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class PayController extends Controller
{

    public function index()
    {  
        $userId = auth()->user()->id;
        $admin = Admin::where('user_id', $userId)->first();
      
        $fees = Payments::whereHas('fees', function ($query)  use ($admin) {
            $query->whereHas('class', function ($query) use ($admin)  {
                $query->where('school_id', $admin->school_id);
            });
        })->get();

        return view('dashboard.payments.allrecords', ['fees' => $fees]);
    }
    
    public function create()
    {
        $fees = Fees::all();

        return view('dashboard.payments.createView',['fees'=> $fees]);
    }
    

    public function destroy($id)
{
    try{
    $item = Payments::findOrFail($id);
    $item->delete();
    return redirect(route('allPayRecords'));
    
    }
    catch (Exception $e){
        return redirect()->route('items.index')
        ->with('success', ' Delete operations cannot be performed .');
    }
 }

    public function getFee(Request $request, $id)
    {
        $fee = Fees::where('id',$id)->get();
        return response()->json(['fee'=>$fee]);
    }
    

    public function store(Request $request)
    {
            $student = new Payments;
            $student->fee_id = $request->input('fee_id');
            $student->amont_paid = $request->input('amnt_paid');
            $student->amount_remaining = $request->input('remaining');
            $student->created_on = Date::today();
            $student->save();
            return redirect(route('allPayRecords'));
        } 









        
public function edit($id)
{
    $pay = Payments::find($id);
    if (!$pay) {
        abort(404);
    }
  
    return view('dashboard.payments.editView', ['pay' => $pay]);
}



public function update(Request $request,$id)
{
    $pay = Payments::find($id);
    if (!$pay) {
        abort(404);
    }
    $pay->amont_paid = $request->input('amnt_paid');
    $pay->amount_remaining = $request->input('remaining');
    $pay->save();
    return redirect('allPayRecords');
}
    }