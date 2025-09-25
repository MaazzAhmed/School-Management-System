<?php

namespace App\Http\Controllers;

use App\Models\Marksheet;
use App\Models\Subject;
use App\Models\Books;
use App\Models\Classes;
use App\Models\Borrow;
use App\Models\Students;
use Illuminate\Support\Facades\Date; // Import the Date class
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LibraryController extends Controller
{

    public function index(){
        $borrow = Borrow::all();
        $books = Books::all();
        return view('dashboard.library.dashboard',['borrow'=>$borrow ,'books'=>$books]);
    }

    public function books(){
        $books = Books::all();
        return view('dashboard.library.books',['books'=>$books]);
    }

    public function destroy($id)
    {
        try{
        $item = Books::findOrFail($id);
        $item->delete();
        return redirect()->route('items.index')
            ->with('success', 'Deleted successfully.');
        }
        catch (Exception $e){
            return redirect()->route('items.index')
            ->with('success', ' Delete operations cannot be performed .');
        }
     }

     public function destroyBorrow($id)
     {
         try{
         $item = Borrow::findOrFail($id);
         $item->delete();
         return redirect()->route('items.index')
             ->with('success', 'Deleted successfully.');
         }
         catch (Exception $e){
             return redirect()->route('items.index')
             ->with('success', ' Delete operations cannot be performed .');
         }
      }

     

    public function booksCreate(){
        $subject = Subject::all();
        return view('dashboard.library.booksCreate',['subject'=>$subject]);
    }

    public function store(Request $request){
        $book = new Books;

        $book->subject_id  = $request->input('subject_id');
        $book->book_name = $request->input('book_name');
        $book->individual_cost = $request->input('individual_cost');
        $book->author = $request->input('author');
        $book->publisher = $request->input('publisher');
        $book->rach_no = $request->input('rach_no');
        $book->edition = $request->input('edition');
        $book->copies = $request->input('copies');
        $book->total = $request->input('total');
        $book->created_on =Date::today();

        $book->save();
        return redirect(route('allBooks'));
    }

    public function borrow(){
        $borrow = Borrow::all();
        return view('dashboard.library.borrows',['borrow'=>$borrow]);
   }

    public function borrowCreate(){
        $books = Books::all();
        $classes = Classes::all();
        $students = Students::all();
        return view('dashboard.library.borrowCreate',['books'=>$books,'classes'=>$classes,'students'=>$students]);
    }

    public function storeBorrow( Request $request ){
        $borrow = new Borrow;
        $borrow->student_id  = $request->input('student_id');
        $borrow->class_id = $request->input('class_id');
        $borrow->book_id = $request->input('book_id');
        $borrow->issue_date = $request->input('issue_date');
        $borrow->return_date = $request->input('return_date');
        $borrow->fine = $request->input('fine');
        $borrow->save();
        return redirect(route('borrowBooks'));
     }

}
