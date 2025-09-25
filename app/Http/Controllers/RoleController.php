<?php

namespace App\Http\Controllers;
use App\Models\Role;
use App\Models\Logs;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{

public function index()
{  
    $roles = Role::all();
    return view('dashboard.roles.allrecords', ['roles' => $roles]);
}


public function show($id)
{
    $roles = Role::find($id);
    if (!$roles) {
        abort(404);
    }
  
    return view('dashboard.entryView', ['roles' => $roles]);
}

public function create()
{
    return view('dashboard.roles.createView');
}

public function store(Request $request)
{
    try {
        $roles = new Role;
        $roles->name = $request->input('name');
        $roles->save();
        return redirect(route('allRoleRecords'));
    } catch (\Exception $e) {
        return response()->json(['message' => 'Error creating entry: ' . $e->getMessage()], 500);
    }
}

}