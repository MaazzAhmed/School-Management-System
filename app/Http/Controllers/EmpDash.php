<?php

namespace App\Http\Controllers;

use App\Models\School;
use App\Models\Admin;
use App\Models\Students;
use App\Models\Classes;
use App\Models\User;
use App\Models\ExamSchedule;
use App\Models\Fees;
use App\Models\Payments;
use App\Models\Assignments;
use App\Models\Employee;
use App\Models\Subject;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;


class EmpDash extends Controller
{
    public function index()
    {  
        $userId = auth()->user()->id;
        $faculty = Employee::where('user_id', $userId)->first();
        return view('employee.index', ['faculty' => $faculty]);
    }

    public function printId()
    {  
        $userId = auth()->user()->id;
        $faculty = Employee::where('user_id', $userId)->first();
        return view('employee.printId', ['faculty' => $faculty]);
    }
    
    
}
