<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;

class InvoiceController extends Controller
{
    public function index(){
        if(Auth::user()->level == 'Member'){
            $data ['invoice'] = Invoice::where('members_id', Auth::user()->member->id)->get();
            return view('data', $data);
        }else{
            $data['invoice'] = Invoice::get();
            return view('Admin.invoice', $data);
        }
    }

    public function update(Request $request , String $id)
    {
         try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            return redirect()->back();
        }
        Invoice::where('no_invoice', $id)->update([
            'status' => $request->status
        ]);

        return redirect()->back();
    }    //
    public function payment(String $id){
        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            return redirect('/home');
        }
        $data ['invoice'] = Invoice::where('no_invoice', $id)->first();

        return view('invoice',$data);
    }
    public function confirm(Request $request,String $id){
        try {
                $id = Crypt::decrypt($id);

        } catch (DecryptException $e) {
            return redirect()->back();

        }

        $validate = $request->validate([
            'proof' => 'image|mimes:jpg,jpeg,png,webp|max:3072'
        ]);

        $invoice = Invoice::where('no_invoice', $id)->first();

        if($request->hasFile('proof')){
            if (Storage::exists('invoice/' . $invoice->proof)) {
                Storage::delete('invoice/' . $invoice->proof);
            }
            $image = $request->file('proof');
            $filename= time() . "." . $image->getClientOriginalExtension();
            $image->storeAs('public/invoice/', $filename);
            $validate['proof'] = $filename;

        }
        $invoice->update($validate);

        return redirect('/home');
    }
}
