<?php

namespace App\Http\Controllers;
use App\Models\HolidayCalendar;

use Illuminate\Http\Request;

class HolidayCalendars extends Controller
{
    public function index()
    {  
        $dc = HolidayCalendar::all();
        return view('dashboard.holiday.allrecords', ['dc' => $dc]);
    }

    public function create()
    {  
        return view('dashboard.holiday.createView');
    }

    public function store(Request $request){
        $dc = new HolidayCalendar;
        $dc->detail = $request->input('detail');
        $dc->date = $request->input('date');
        $dc->save();

        return redirect(route('allholidayRecords'));

    }

    public function destroy($id)
{
    try{
    $item = HolidayCalendar::findOrFail($id);
    $item->delete();
    return redirect(route('allholidayRecords'));

    return redirect()->route('items.index')
        ->with('success', 'Deleted successfully.');
    }
    catch (Exception $e){
        return redirect()->route('items.index')
        ->with('success', ' Delete operations cannot be performed .');
    }
    
 }

    public function edit($id)
    {  
        $exp = HolidayCalendar::where('id',$id)->first();
        return view('dashboard.holiday.editView',['exp'=>$exp]);
    }

    public function update(Request $request,$id){

        $dc = HolidayCalendar::where('id',$id)->first();
        $dc->detail = $request->input('detail');
        $dc->date = $request->input('date');
        $dc->save();
        return redirect(route('allholidayRecords'));

    }

}
