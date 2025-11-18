<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    //
     public function index(){
        $data['category']=Category::all();
        return view('category',$data);
    }
    public function  category() {
        $data['category'] = Category::all();
        return view('admin.category',$data);
    }
     public function delete(String $id){
        try {
            $id =
                $decrypted = Crypt::decrypt($id);

        } catch (DecryptException $e) {
            return redirect()->back();

        }

        $category = Category::find($id);


        $category->delete();
        return redirect()->back()->with('success', 'Deleted data successfully');
    }
    public function create(){
        $data ['category'] = Category::all();
        return view('Admin.create-category', $data);
    }
    public function store(Request $request){
        $validate = $request->validate([
            'name' => 'required |max:50| string',
             'image' => 'required|image|mimes:jpg,jpeg,png,gif,webp,HEIC|max:3072'
        ]);

    Category::create($validate);

    return redirect()->route('admin.category')->with('success','Save Data Successfully');
    }

    public function edit(String $id){
        try {
            $id =
                 Crypt::decrypt($id);

        } catch (DecryptException $e) {
            return redirect()->back('danger',$e->getMessage());

        }
        $data['category'] =Category::find($id);
        return view('Admin.edit-category', $data);
    }
    public function update(Request $request, String $id){
        try {
            $id =
                Crypt::decrypt($id);

        } catch (DecryptException $e) {
            return redirect()->back('danger',$e->getMessage());

        }

        $validate = $request->validate([
            'name' => 'required |max:50| string',
        ]);

        $category = Category::find($id);

        if($request->hasFile('image')){
            if (Storage::exists('picture/'.$category->image)) {
                Storage::delete(('picture/'.$category->image));
            }
            $image = $request->file('image');
            $filename= time()."-".$request->name.".".$image->getClientOriginalExtension();
            $image->storeAs('picture',$filename);

            // $image = $request->file('image')->store('photo');

            $validate['image'] = $filename;
        // }
        $category->update($validate);

        return redirect()->route('admin.category')->with('success', 'Updated data successfully');
    }
    }
}
