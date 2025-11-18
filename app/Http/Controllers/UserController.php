<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    //
     public function index(){
        return view('Admin.login');
    }
    public function member(){
        return view('login');
    }
    public function auth(Request $request){
        $validate = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($validate)) {
            return redirect()->intended('admin');
            # code...
        }
        return redirect()->back()->with('message', 'Login unsuccess');
    }

    public function  logout(){
        Auth::logout();
        return redirect('/adminlog');
    }

    public function authMember(Request $request){
        $validate = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

    if (Auth::attempt($validate)) {
        return redirect()->intended('/home');
    }
    return redirect()->back()->with('messages', 'Login unsuccessfully');
}

    public function logoutMember(){
        Auth::logout();
        return redirect('/home');
    }
    public function regis(){
        return view('register');
    }
    public function register( Request $request){
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'number_phone' => 'numeric',
            'address' => 'required|string',
            'password' => 'required',
        ]);
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'level' => 'Member'
        ]);
        Member::create([
            'name' => $request->name,
            'number_phone' => $request->number_phone,
            'address' => $request->address,
            'users_id' => $user->id,
        ]);
        return redirect()->route('member.login')->with('messageregister','Registered Successfully');
    }
    public function profile(){
        $data['member'] = Auth::user()->member;
        return view('profile',$data);
    }
    
}
