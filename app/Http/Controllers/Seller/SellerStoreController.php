<?php

namespace App\Http\Controllers\seller;

use App\Models\Store;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class SellerStoreController extends Controller
{
    public function index(){
        return view('seller.store.create');
    }
    public function manage(){
        $userid=Auth::user()->id;
        $stores=Store::where('user_id',$userid)->get();
        return view('seller.store.manage',compact('stores'));
    }
    public function store(Request $request){
        $validate_data=$request->validate([
            'store_name'=>'required|unique:stores|max:100|min:3',
            'slug'=>'required|unique:stores',
            'details'=>'required',
        ]);
        Store::create([
            'store_name'=>$request->store_name,
            'slug'=>$request->slug,
            'details'=>$request->details,
            'user_id'=>Auth::user()->id,
        ]);
        return redirect()->back()->with('message','Store created successfully');
    }
    public function showstore($id){
$show_store=Store::find($id);
return view('seller.store.edit',compact('show_store'));
    }

    public function updatestore(Request $request,$id){
        $Store=Store::findOrFail($id);
        $validate_data=$request->validate([
            'store_name'=>'required|unique:stores|max:100|min:3',
            'slug'=>'required|unique:stores',
            'details'=>'required',
        ]);
        $Store->update($validate_data);
        return redirect()->back()->with('message','Store updated successfully');
    }

    public function deletestore($id){
        Store::findOrFail($id)->delete();
        return redirect()->back()->with('message','Store info deleted successfully');
    }
}
