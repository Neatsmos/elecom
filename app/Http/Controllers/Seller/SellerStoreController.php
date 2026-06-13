<?php

namespace App\Http\Controllers\Seller;
use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SellerStoreController extends Controller
{
    public function index(){
        return view('seller.store.create');
    }

    public function manage(){
        $userId = Auth::user()->id;
        $stores = Store::where('user_id', $userId)->get();
        return view('seller.store.manage', compact('stores'));
    }
    public function store(Request $request){
        $request->validate([
            'store_name' => 'unique:stores|max:255|min:3|required',
            'details' => 'required',
            'slug' => 'required|unique:stores',
        ]);
        Store::create([
            'store_name' => $request->store_name,
            'details' => $request->details,
            'slug' => $request->slug,
            'user_id' => Auth::user()->id,
        ]);
        return redirect()->back()->with('success', 'Store created successfully!');
    }
    public function show_store($id){
        $store_info = Store::find($id);
        return view('seller.store.edit', compact('store_info'));   
    }
    // public function update_store(Request $request, $id){
    //     $store = Store::findOrFail($id);
    //     $request->validate([
    //         'store_name' => 'unique:stores|max:255|min:3|required',
    //         'details' => 'required',
    //         'slug' => 'required|unique:stores',
    //     ]);
    //     $store->update([
    //         'store_name' => $request->store_name,
    //         'details' => $request->details,
    //         'slug' => $request->slug,
    //     ]);
    //     return redirect()->back()->with('success', 'Store updated successfully!');
    // }
    public function update_store(Request $request, $id){
    $store = Store::findOrFail($id);

    $data = $request->validate([
        'store_name' => 'required|min:3|max:255|unique:stores,store_name,' . $id,
        'slug' => 'required|unique:stores,slug,' . $id,
        'details' => 'nullable',
    ]);

    $store->update($data);

    return redirect()->back()->with('success', 'Store updated successfully!');
}
    public function delete_store($id){
        Store::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Store deleted successfully!');  
    }
}
