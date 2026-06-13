<?php

namespace App\Http\Controllers;
use App\Models\SubCategory;
use App\Models\Category;
use Illuminate\Http\Request;

class MasterSubCategoryController extends Controller
{
    public function storesubcat(Request $request)
    {
        $validate_data = $request->validate([
            'subcategory_name' => 'unique:subcategories|max:100|min:3|required',
            'category_id' => 'required|exists:categories,id',   

        ]);          
        SubCategory::create($validate_data);
        return redirect()->back()->with('success','SubCategory Added Successfully');
    }

        public function showsubcat ($id) {
        $subcategory_info = SubCategory::find($id);
        return view('admin.sub_category.edit',compact('subcategory_info','subcategory_info'));
    }
    public function updatesubcat (Request $request,$id) {
        $subcategories = SubCategory::findOrFail($id);
        $validate_data = $request->validate([
            'subcategory_name' => 'unique:subcategories|max:100|min:3|required',
            // 'category_id' => 'required|exists:categories,id',  
        ]);

        $subcategories->update($validate_data);
        return redirect()->back()->with('success','SubCategory Updated Successfully');  
    }   
    

    public function deletecat ($id) {
        SubCategory::findOrFail($id)->delete();
        // $category = SubCategory::findOrFail($id); the same works
        // $category->delete();
        return redirect()->back()->with('success','SubCategory Deleted Successfully');  
    }   
}
