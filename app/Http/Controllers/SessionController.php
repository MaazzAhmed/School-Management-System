<?php

namespace App\Http\Controllers;
use App\Models\create_Session_table;
use App\Models\Logs;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SessionController extends Controller
{

public function index()
{  
    $roles = create_Session_table::all();
    return view('dashboard.session.allrecords', ['roles' => $roles]);
}

public function destroy($id)
{
    try{
    $item = create_Session_table::findOrFail($id);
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
    $roles = create_Session_table::find($id);
    if (!$roles) {
        abort(404);
    }
  
    return view('dashboard.entryView', ['roles' => $roles]);
}

public function create()
{
    return view('dashboard.session.createView');
}

public function store(Request $request)
{
    try {
        $roles = new create_Session_table;
        $roles->name = $request->input('name');
        $roles->save();
        return redirect(route('allsessionRecords'));
    } catch (\Exception $e) {
        return response()->json(['message' => 'Error creating entry: ' . $e->getMessage()], 500);
    }
}

}