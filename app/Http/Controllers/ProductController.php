<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    //
    public function index(){
        $data['product']=Product::all();
        $data['category']=Category::all();
        return view('product',$data);
    }
    public function detail(String $id){
        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            return redirect()->back();
        }
        $data['product'] = Product::find($id);
        return view('desk',$data);
    }
    public function category(String $id){
        $data['category'] = Category::findOrFail($id);
        $data['product'] = Product::where('categories_id', $id)->get();

        return view('product-category', $data);
    }
    public function product(){
        $data['product'] = Product::all();
        return view('admin.product',$data);
    }
    public function create(){
        $data['category'] = Category::all();
        return view('admin.create', $data);
    }
    public function store(Request $request){
        $validate = $request->validate([
            'name' => 'required|max:50| string',
            'price' => 'required|numeric| min:0',
            'description' => 'required',
            'categories_id' => 'required',
            'image' => 'required|image|mimes:jpg,jpeg,png,gif,webp|max:3072'
        ]);

        $image = $request->file('image');
        $filename = time(). "-".$request->name . "-". $image->getClientOriginalExtension();
        $image->storeAs('image',$filename, );

        $validate['image'] = $filename;

        Product::create($validate);

        return redirect()->route('admin.product')->with('success','Save Data Successfully');
    }
    public function delete(String $id){
        try {
            $id =
                $decrypted = Crypt::decrypt($id);

        } catch (DecryptException $e) {
            return redirect()->back();

        }

        $product = Product::find($id);

        if (Storage::exists('image/'.$product->image)) {
            Storage::delete(('image/'.$product->image));

        }

        $product->delete();
        return redirect()->back()->with('success', 'Deleted data successfully');
    }
    function edit(String $id){
        try {
            $id =
                $decrypted = Crypt::decrypt($id);

        } catch (DecryptException $e) {
            return redirect()->back();

        }
        $data['product'] =Product::find($id);

        $data ['category'] = Category::all();
        return view('Admin.edit', $data);
    }


    public function update(Request $request, String $id){
        try {
            $id =
                $decrypted = Crypt::decrypt($id);

        } catch (DecryptException $e) {
            return redirect()->back();

        }

        $validate = $request->validate([
            'name' => 'required |max:50| string',
            'price'=> 'required |numeric| min:0',
            'description' => 'required',
            'categories_id' => 'required',
            'image' => '|image|mimes:jpg,jpeg,png,webp,HEIC|max:3072'
        ]);

        $product = Product::find($id);

        if($request->hasFile('image')){
            if (Storage::exists('image/'.$product->image)) {
                Storage::delete(('image/'.$product->image));
            }
            $image = $request->file('image');
            $filename= time()."-".$request->name.".".$image->getClientOriginalExtension();
            $image->storeAs('image',$filename);


            $validate['image'] = $filename;
        }
        $product->update($validate);

        return redirect()->route('admin.product')->with('success', 'Updated data successfully');
    }
}
