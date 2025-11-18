<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    //
    public function member(){
        $data ['member'] = Member::all();
        return view('admin.member', $data);
    }
    public function create(){
        $data ['member'] = Member::all();
        $data ['user'] = User::all();
        return view('admin.create-member', $data);
    }

    public function store(Request $request){
         $request->validate([
            'name' => 'required | string',
            'number_phone' => 'required',
            'address' => 'required|string',
            'image' => '|image|mimes:jpg,jpeg,png,webp,HEIC|max:3072',
            'password' => 'required'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
        ]);


        if($image = $request->file('image')){
            $filename = time(). "-".$request->name . "-". $image->getClientOriginalExtension();
            $image->storeAs('foto',$filename,);
        }else{
            $filename ='-';
        }
        Member::create([
            'name' => $request->name,
            'number_phone' => $request->number_phone,
            'address'  => $request->address,
            'image' => $filename,
            'users_id' => $user->id,
        ]);




        return redirect()->route('admin.member')->with('success','Save Data Successfully');


    }
    public function delete(String $id){
        try {
            $id =
                $decrypted = Crypt::decrypt($id);

        } catch (DecryptException $e) {
            return redirect()->back();

        }

        $member = Member::find($id);

        if (Storage::exists('image/'.$member->image)) {
            Storage::delete(('image/'.$member->image));

        }

        $member->delete();
        return redirect()->back()->with('success', 'Deleted data successfully');
    }
    public function edit(String $id){
        try {
            $id =
                 Crypt::decrypt($id);

        } catch (DecryptException $e) {
            return redirect()->back();

        }
        $data['member'] =Member::find($id);
        $data['user'] = User::all();
        return view('profile', $data);
    }

    public function update(Request $request, String $id){
        try {
            $id =
                 Crypt::decrypt($id);

        } catch (DecryptException $e) {
            return redirect()->back();

        }

        $validate = $request->validate([
            'name' => 'required |max:50| string',
            'number_phone' => 'required',
            'address' => 'required|string',
            // 'email'=> 'nullable |email',
            'password' => 'nullable',
            'level' => 'required',
            'image' => '|image|mimes:jpg,jpeg,png,webp,HEIC|max:3072'
        ]);
        $member = Member::find($id);

        if($request->hasFile('foto')){
            if (Storage::exists('foto/'.$member->image)) {
                Storage::delete(('foto/'.$member->image));
            }
            $image = $request->file('foto');
            $filename= time()."-".$request->name.".".$image->getClientOriginalExtension();
            $image->storeAs('foto',$filename);


            $validate['image'] = $filename;

        $datamember = [
            'name' => $validate['name'],
            'address' => $validate['address'],
            'number_phone' => $validate['number_phone'],
            'image' => $validate['image']
        ];

        $datauser = [
            'name' => $validate['name'],
            // 'email' => $validate['email'],
            'level' => $validate['level'],
        ];

        $user = User::find($id);
        $member = Member::where('users_id', $id);

        $user->update($datauser);
        $member->update($datamember);

       
        return redirect()->route('admin.member')->with('success', 'Updated data successfully');
    }

    }
    private function decryptId(String $id){
        try {
            $id =
                $decrypted = Crypt::decrypt($id);

        } catch (DecryptException $e) {
            return redirect()->back();

        }
    }
    public function editpro(String $id ){
            $id = $this->decryptId($id);
            $data['member'] = Member::with('user')->findOrFail($id);
            return view('profile-edit', $data);
    }
    public function updatepro(String $id, Request $request){
        if(Auth::user()->level == 'Admin'){
            $id = $this->decryptId($id);
            $validate = $request->validate([
                'name' => 'required|string',
                'number_phone' => 'numeric|min:0',
                'address' => 'required|string',
                'image' => 'image|mimes:jpg,jpeg,png,webp|max:500',
            ]);
            $member = Member::findOrFail($id);
            $user = User::findOrFail($member->users_id);
            if($request->hasFile('image')){
                if(Storage::exists('image-member/' . $member->image)){
                    Storage::delete('image-member/' . $member->image);
                }
                $image = $request->file('image');
                $filename = time() . "-" . $request->name . "." . $image->getClientOriginalExtension();
                $image->storeAs('public/image-member', $filename);

                $validate['image'] = $filename;
            }
            $user->name = $request->name;
            $user->email = $request->email;
            if($request->password){
                $user->password = bcrypt($request->password);
            }
            $user->save();
            $member->update($validate);
            return redirect()->route('/profile')->with('pesan','successfully updated member');
        // }else{

        //     $id = $this->decryptId($id);
        //     $validate = $request->validate([
        //         'name' => 'required|string',
        //         'number_handphone' => 'numeric|min:0',
        //         'addres' => 'required|string',
        //         'image' => 'image|mimes:jpg,jpeg,png,webp|max:500',
        //     ]);
        //     $member = Member::findOrFail($id);
        //     $user = User::findOrFail($member->users_id);
        //     if($request->hasFile('image')){
        //         if(Storage::exists('image-member/' . $member->image)){
        //             Storage::delete('image-member/' . $member->image);
        //         }
        //         $image = $request->file('image');
        //         $filename = time() . "-" . $request->name . "." . $image->getClientOriginalExtension();
        //         $image->storeAs('public/image-member', $filename);

        //         $validate['image'] = $filename;
        //     }
        //     $user->name = $request->name;
        //     $user->save();
        //     $member->update($validate);
        //     return redirect()->route('profile')->with('pesan','successfully updated profile');
        }
    }

}
