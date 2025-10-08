<?php

namespace App\Http\Controllers;
use App\Models\TITEM;
use App\Models\MITEM;
use Illuminate\Http\Request;
use App\Models\AdminLogin;
use Illuminate\Support\Facades\Storage;
use App\Models\MainOrder;
use App\Models\SubOrder;

class AdminController extends Controller
{
   

public function Login(Request $request)
{
    $request->validate([
        'username' => 'required',
        'password' => 'required',
    ]);

    $user = AdminLogin::where('username', $request->username)->first();

    if (!$user || $user->password !== $request->password) {
        return back()->withErrors(['password' => 'Invalid credentials.']);
    }

    session()->flash('success', 'Login successful! Redirecting...');
    $products = TITEM::all(); 
    return view('AdminPanel/index', compact('products'));
}









public function additem(Request $request)
{
 $validatedData = $request->validate([
     'name' => 'required|string|max:255',
     'mainId' => 'required|exists:_tbl_m_item,id',
     'price' => 'required|numeric|min:0',
     'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048', 
    
 ]);


 if ($request->hasFile('image')) {
     $imagePath = $request->file('image')->store('products/images', 'public');
 } else {
     $imagePath = null;
 }

  TITEM::create([
     'name' => $validatedData['name'],
     'mainId' => $validatedData['mainId'],
     'price' => $validatedData['price'],
     'image' => $imagePath,
    
 ]);

 session()->flash('success', 'Item Added successfully.');
return view('AdminPanel/index', ['products' => TITEM::all()]);


}



      public function view()
          {
            $products = TITEM::all(); 
            return view('AdminPanel/index', compact('products'));
         }

         
    public function edit($id)
    {

        $product = TITEM::findOrFail($id); 
        $subCategories = MITEM::where('id', $product->mainId)->get(); 
    
        return view('AdminPanel/EditItem', compact('product',  'subCategories'));
    }
    

    
public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'mainId' => 'required|exists:_tbl_m_item,id',
        'price' => 'required|numeric|min:0',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $product = TITEM::findOrFail($id);

    $product->name = $request->name;
    $product->price = $request->price;
    $product->mainId = $request->mainId;

    // Update image if provided
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('products', 'public');
        $product->image = $imagePath;
    }

    $product->save();
    
    
    session()->flash('success', 'Item Updated successfully.');
    return view('AdminPanel/index', ['products' => TITEM::all()]);
}



public function destroy($id)
    {
        \Log::info('Delete Request Received: ' . request()->method());
        $product = TITEM::findOrFail($id);
    
        // Delete the product image from storage
        if ($product->image) {
            Storage::delete('public/' . $product->image);
        }
    
        $product->delete();
        session()->flash('success', 'Item Deleted successfully.');
        return view('AdminPanel/index', ['products' => TITEM::all()]);
      
    }



    public function viewOrderData()
    {
        $orders = MainOrder::orderBy('date', 'desc')->get();
        return view('AdminPanel/viewOrderData', compact('orders'));
    }


    public function SubOrder($id)
    {
        $order = MainOrder::with('SubOrder.TItem')->findOrFail($id);
        return view('AdminPanel/viewreceipt', compact('order'));
    }
}
