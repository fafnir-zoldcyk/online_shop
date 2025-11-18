<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Invoice;
use App\Models\Member;
use App\Models\Product;
use Illuminate\Http\Request;

class AdminController extends Controller
{
   public function index(){
        $data['product'] = Product::all();
        $data['category'] = Category::all();
        $data['member'] = Member::all();
        $data['invoice'] = Invoice::all();


        return view('admin.dashboard', $data);
   }
   public function product(){
    $data['product'] = Product::orderBy('created_at','desc')->get();
    return view('admin.product', $data);
   }
   public function category(){
    $data['category'] = Category::orderBy('created_at','desc')->get();
    return view('admin.category', $data);
   }
   public function member(){
    $data['member'] = Member::orderBy('created_at','desc')->get();
    return view('admin.member', $data);
   }
}
