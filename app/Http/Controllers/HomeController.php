<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $userId = auth()->user()->id;
        $user = User::findOrFail($userId);
        
        switch ($user->role_id) {
            case 1:
                return redirect()->route('superadmin');
                break;
            case 2:
                return redirect()->route('admin');
                break;
            case 6:
                return redirect()->route('student');
                break;

            case 4:
                    return redirect()->route('faculty');
                    break;
            case 5:
                        return redirect()->route('employee');
                   break;
            default:
                return redirect()->route('login');
        }
        



    }
}
