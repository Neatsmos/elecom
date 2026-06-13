<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DefaultAttribute;
class ProductAttributeController extends Controller
{
    public function index()
    {
        $allattributes = DefaultAttribute::all();
        return view('admin.product_attribute.create');
    } 
     public function manage()
    {
        $allattributes = DefaultAttribute::all();
        return view('admin.product_attribute.manage',compact('allattributes'));
    } 
    public function createattribute (Request $request)
    {
        $validate_data = $request->validate([
            'attribute_value' => 'unique:default_attributes|max:100|min:1|required',
        ]);          
        DefaultAttribute::create($validate_data);
        return redirect()->back()->with('success','Default Attribute Added Successfully');
     }
        public function showattribute ($id) {
        $attribute_info = DefaultAttribute::findOrFail($id);
        return view('admin.product_attribute.edit',compact('attribute_info'));
    }
    public function updateattribute (Request $request,$id) {
        $attribute = DefaultAttribute::findOrFail($id);
        $validate_data = $request->validate([
            'attribute_value' => 'unique:default_attributes|max:100|min:1|required',
        ]);
        $attribute->update($validate_data);
        return redirect()->back()->with('success','Default Attribute Updated Successfully');  
    }   

    public function deleteattribute ($id) {
        DefaultAttribute::findOrFail($id)->delete();
        // $category = Category::findOrFail($id); the same works
        // $category->delete();
        return redirect()->back()->with('success','Default Attribute Deleted Successfully');  
    }   

}

