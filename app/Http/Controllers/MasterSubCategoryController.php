<?php

namespace App\Http\Controllers;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class MasterSubCategoryController extends Controller
{
    public function storesubcat(Request $request){
        $validate_data=$request->validate([
            'subcategory_name'=>'required|unique:subcategories|max:100|min:5',
            'category_id'=>'required|exists:categories,id'
        ]);
        Subcategory::create($validate_data);
        return redirect()->back()->with('message','Sub category added successfully');
    }

    public function showsubcat($id){
    $subcategory_info=SubCategory::find($id);
    return view('admin.sub_category.edit',compact('subcategory_info'));
    }

    public function updatesubcat(Request $request,$id){
  $subcategory=SubCategory::findOrFail($id);
  $validate_data=$request->validate([
    'subcategory_name'=>'unique:subcategories|max:100|min:5',
    
  ]);
  $subcategory->update($validate_data);
  return redirect()->back()->with('message','Sub category updated successfully');
    }

    public function deletesubcat($id){
    SubCategory::findOrFail($id)->delete();
    return redirect()->back()->with('message'.'Sub category deleted successfully');
    }
}
