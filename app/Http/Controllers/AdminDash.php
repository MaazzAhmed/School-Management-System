<?php

namespace App\Http\Controllers;
use App\Models\School;
use App\Models\Admin;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

use Illuminate\Http\Request;

class AdminDash extends Controller
{
   
    public function index()
    {
        $adm = Admin::all()->count();
        $school = School::all()->count();
        return view('admin.mainindex',['admin'=>$adm,'schools'=>$school]);
    }

    public function createAdmin()
    {   $school = School::all();
        return view('admin.createAdmin', ['school' => $school]);
    }

    public function saveAdmin(Request $request)
    {   
        $email = $request->input('email');
        $username = $request->input('username');
        $password = $request->input('password');
        $role_id = 2;
        $school_id = $request->input('school_id');

        $user = new User;
        $user->name = $username;
        $user->email = $email;
        $user->password =  Hash::make($password);
        $user->role_id = $role_id;
        $user->save(); 

        $adm = new Admin;
        $adm->name = $username;
        $adm->email = $email;
        $adm->password =  Hash::make($password);
        $adm->role_id = $role_id;
        $adm->school_id = $school_id;
        $adm->user_id = $user->id;
        $adm->save(); 

        return redirect(route('superadmin'));
    }

}
