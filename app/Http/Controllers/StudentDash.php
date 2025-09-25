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
use App\Models\NoticeBoard;
use App\Models\DressCode;
use App\Models\Borrow;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class StudentDash extends Controller
{
    public function index()
    {  
        $userId = auth()->user()->id;
        $student = Students::where('user_id', $userId)->first();
        return view('student.index', ['student' => $student]);
    }


    public function printId()
    {  
        $userId = auth()->user()->id;
        $student = Students::where('user_id', $userId)->first();
        return view('student.printId', ['student' => $student]);
    }


    public function exam_time_table()
    {  
        $userId = auth()->user()->id;
        $student = Students::where('user_id', $userId)->first();
        $class = Classes::where('id',$student->class_id)->first();

        $monthly = ExamSchedule::where('class_id', $class->id)
        ->where('exam_type', 'Monthly')
        ->get();
        $quarterly = ExamSchedule::where('class_id', $class->id)
        ->where('exam_type', 'Midterm')
        ->get();
        $final = ExamSchedule::where('class_id', $class->id)
        ->where('exam_type', 'Final')
        ->get();
        return view('student.exam',['monthly'=>$monthly,'quarterly'=>$quarterly,'final'=>$final]);
    }


    public function fee_payments()
    {
        $userId = auth()->user()->id;
        $student = Students::where('user_id', $userId)->first();
    
        $feeVouchers = Fees::where('student_id', $student->id)
            ->orderBy('created_on', 'desc')
            ->get();

        $paymentVouchers = Payments::whereIn('fee_id', $feeVouchers->pluck('id'))
            ->get();

        return view('student.fees', [
            'feeVouchers' => $feeVouchers,
            'paymentVouchers' => $paymentVouchers
        ]);
    }
    public function viewVoucher($id)
    {
        $feeVouchers = Fees::where('id', $id)->first();

        return view('student.voucher', [
            'feeVouchers' => $feeVouchers,
        ]);
    }


    public function assignments()
    {
        $userId = auth()->user()->id;
        $student = Students::where('user_id', $userId)->first();
        $class = Classes::where('id',$student->class_id)->first();
        $assignments = Assignments::where('class_id',$class->id)->get();
        return view('student.assignments', [
            'assignments' => $assignments,
        ]);
    }


    public function noticeBoard()
    {
        $userId = auth()->user()->id;
        $user = User::where('id',$userId)->first();


        $dc = NoticeBoard::where('role_id',$user->role_id)->get();

        return view('student.notice', [
            'dc' => $dc,
        ]);
    }


    public function dressCode()
    {
        $userId = auth()->user()->id;
        $user = User::where('id',$userId)->first();
        $dc = DressCode::where('role_id',$user->role_id)->get();
        return view('student.dress', [
            'dc' => $dc,
        ]);
    }

    public function borrowedBooks(){
        $userId = auth()->user()->id;
        $student = Students::where('user_id', $userId)->first();
        $x = Borrow::where('student_id',$student->id)->get();
        return view('student.borrowedBooks',['borrow'=>$x]);
    }

    

    
}
