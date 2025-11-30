<?php

namespace App\Http\Controllers\Admin;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\HomePagesetting;
use App\Http\Controllers\Controller;

class AdminMainController extends Controller
{
    public function index(){
        return view('admin.admin');
    }
    public function setting(){
        $products=Product::all();
        $homepagesetting=HomePagesetting::first() ?? new HomePagesetting();
        return view('admin.settings',compact('products','homepagesetting'));
    }

public function updatehomepagesetting(request $request){
$request->validate([
    'discounted_product_id'=>'required|exists:products,id',
    'discount_percent'=>'required|numeric|min:0',
    'discount_heading'=>'required|string|max:225',
    'discount_subheading'=>'required|string|max:225',
    'featured_product_1_id'=>'nullable|exists:products,id',
    'featured_product_2_id'=>'nullable|exists:products,id',
]);

$homepagesetting=HomePagesetting::first() ?? new HomePagesetting();
$homepagesetting->discounted_product_id = $request->discounted_product_id;
$homepagesetting->discount_percent = $request->discount_percent;
$homepagesetting->discount_heading = $request->discount_heading;
$homepagesetting->discount_subheading = $request->discount_subheading;
$homepagesetting->featured_product_1_id = $request->featured_product_1_id;
$homepagesetting->featured_product_2_id = $request->featured_product_2_id;



/*$homepagesetting->fill($request->all());*/
$homepagesetting->save();
return redirect()->route('admin.settings')->with('success','Homepage updated successfully');
}


    public function manage_user(){
        return view('admin.manage.store');
    }
    public function cart_history(){
        return view('admin.cart.history');
    }
    public function order_history(){
        return view('admin.order.history');
    }
  
}
