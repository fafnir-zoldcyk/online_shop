<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    //
    public function index(){
        $data['member'] = Auth::user()->member;
        return view('profile',$data);
    }
}
