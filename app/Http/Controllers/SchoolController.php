<?php

namespace App\Http\Controllers;
use App\Models\School;
use App\Models\Logs;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SchoolController extends Controller
{

public function index()
{  
    $schools = School::all();
    return view('dashboard.schools.allrecords', ['schools' => $schools]);
}


public function destroy($id)
{
    try{
    $item = School::findOrFail($id);
    $item->delete();
    return redirect()->route('items.index')
        ->with('success', 'Deleted successfully.');
    }
    catch (Exception $e){
        return redirect()->route('items.index')
        ->with('success', ' Delete operations cannot be performed .');
    }
 }


public function show($id)
{
    $schools = School::find($id);
    if (!$schools) {
        abort(404);
    }
  
    return view('dashboard.entryView', ['schools' => $schools]);
}

public function create()
{
    return view('dashboard.schools.createView');
}

public function store(Request $request)
{
    try {
        $schools = new School;
        $schools->name = $request->input('name');
        $schools->address = $request->input('address');
        $schools->save();
        return redirect(route('allSchoolRecords'));
    } catch (\Exception $e) {
        return response()->json(['message' => 'Error creating entry: ' . $e->getMessage()], 500);
    }
}

    
public function edit($id)
{

    
    $exp = School::find($id);
    if (!$exp) {
        abort(404);
    }
    return view('dashboard.schools.editView', ['exp' => $exp]);
}


public function update(Request $request,$id)
{

    
    $exp = School::find($id);
    if (!$exp) {
        abort(404);
    }
    $exp->name = $request->input('name');
    $exp->address = $request->input('address');
    $exp->save();

    return redirect(route('allSchoolRecords'));

}

}