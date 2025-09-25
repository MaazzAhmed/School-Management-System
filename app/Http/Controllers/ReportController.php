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
use App\Models\Report;
use App\Mail\MyCustomEmail;
use Illuminate\Support\Facades\Mail;


class ReportController extends Controller
{
     
    public function index()
    {  
        $sub = Report::all();
        return view('dashboard.reports.allrecords', ['sub' => $sub]);
    }

    public function create()
    {  
        $sub = User::all();
        return view('dashboard.reports.createView', ['sub' => $sub]);
    }

    public function store(Request $request){

        $re = new Report;
        $re->user_id = $request->input('user_id');
        $us = User::where('id',$re->user_id)->first();
        $re->role_id = $us->role_id;
        $re->description = $request->input('description');
        $re->save();

    $email = new MyCustomEmail();
    Mail::to('khalidbaga222@gmail.com')->send($email);
    return redirect(route('reports'));
    

    }

    public function view(Request $request)
    {

        $userId = auth()->user()->id;
        echo "<script>console.log(".$userId.")</script>";
        $rep = Report::where('user_id',$userId)->get();
        return view('dashboard.reports.viewReport', ['sub' => $rep]);
    }


}
