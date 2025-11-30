<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\DeFaultAttribute;
use App\Http\Controllers\Controller;

class ProductAttributeController extends Controller
{
    public function index(){
      
        return view('admin.product_attribute.create');
    }
    public function manage(){
        $allattributes=DeFaultAttribute::all();
        return view('admin.product_attribute.manage',compact('allattributes'));
    }
    public function createattribute(Request $request){
       $validate_data=$request->validate([
        'attribute_value'=>'unique:default_attributes|max:100|min:1',
       ]);
       DeFaultAttribute::create($validate_data);
       return redirect()->back()->with('message','Default Attribute Added Successfully');
    }
    public function showattribute($id){
        $attri_info=DeFaultAttribute::find($id);
        return view('admin.product_attribute.edit',compact('attri_info'));
            }
            public function updateattribute(Request $request,$id){
               $attri=DeFaultAttribute::findOrFail($id);
               $validate_data=$request->validate([
                'attribute_value'=>'unique:default_attributes|max:100|min:1',
            ]);
            $attri->update($validate_data);
            return redirect()->back()->with('message','Attribute updated successfully');
            }
            public function deleteattribute($id){
                DeFaultAttribute::findOrFail($id)->delete();
                return redirect()->back()->with('message','Attribute deleted successfully');
            }
}
