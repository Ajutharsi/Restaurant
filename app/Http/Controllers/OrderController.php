<?php

namespace App\Http\Controllers;
use App\Models\TITEM;
use Illuminate\Http\Request;
use App\Models\SubOrder;
use Illuminate\Support\Str;
use App\Models\MainOrder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderMail;
use App\Mail\CustomerOrder;
use App\Models\CustomerMail;

class OrderController extends Controller
{
    public function index()
    {
      $products = TITEM::all(); 
      return view('Order/index', compact('products'));
   }




   public function storeMorder(Request $request)
   {
    \Log::info($request->all());

    try {
        $validatedData = $request->validate([
            'order_type' => 'required|in:1,0,true,false',
            'order_items' => 'required|array',
            'order_items.*.id' => 'required|integer',
            'order_items.*.quantity' => 'required|integer|min:1',
            'order_items.*.price' => 'required|numeric|min:0',
            'email' => 'required|email',
            'order_items.*.name' => 'required|string|max:255', 
            
        ]);

        $items = $validatedData['order_items'];
        $totalPrice = 0;
        $ReferenceNo = session('ReferenceNo');
        $email =  $validatedData['email'];

        if (!$ReferenceNo) { 
            do {
                $ReferenceNo = 'CEY_' . Str::upper(Str::random(6));
            } while (MainOrder::where('ReferenceNo', $ReferenceNo)->exists());
        }

        $order = new MainOrder();
        $order->date = now();
        $order->ReferenceNo = $ReferenceNo;
        $order->order_type = $request->order_type;
        $order->total = 0;
        $order->save();

        \Log::info('Order saved successfully:', [
            'id' => $order->id,
            'ReferenceNo' => $order->ReferenceNo,
            'order_type' => $order->order_type
        ]);

        foreach ($items as $item) {
            $totalPrice += $item['price'];
            $order->total = $totalPrice;
            $order->save();

            $itemUniquePrice = DB::table('_tbl_t_item')->where('id', $item['id'])->value('price');
   
            $t_order = new SubOrder();
            $t_order->MOrderId = $order->id;
            $t_order->ItemId = $item['id'];
            $t_order->Quantity = $item['quantity'];
            $t_order->SubTotal = $item['quantity'] * (float) $itemUniquePrice;
            $t_order->save();         
        }

        $CustomerOrders = new CustomerMail();
        $CustomerOrders->email = $email;
        $CustomerOrders->save();

        
       // Send email
       Mail::to('ceylonsrilanka97@gmail.com')->send(new OrderMail($order, $items));
       Mail::to($CustomerOrders->email)->send(new CustomerOrder($order,$items));
       

        session()->forget('ReferenceNo');

        return response()->json(['MOrderId' => $order->id, 'status' => 'success']);
    } catch (\Exception $e) {
        \Log::error('Error occurred while processing the order: ' . $e->getMessage(), [
            'exception' => $e,
            'request_data' => $request->all(),
        ]);
        return response()->json(['status' => 'error', 'message' => 'An error occurred. Please try again.'], 500);
    }
}



        public function AddToCart()
         {
         session()->flash('success', 'Welcome Back! Your Order Overview Awaits.');
          return view('Order/AddToCart'); 
         }

   


        
//Author::Tharsh
   
//    public function storeMorder(Request $request)
//    {
//       \Log::info($request->all());

//     try{
//          $validatedData = $request->validate([
//              'order_type' => 'required|in:1,0,true,false',
//          ]);
 
//          $items = json_decode($request->data, true);
//          $totalPrice = 0;
 
       
//          $ReferenceNo = session('ReferenceNo');
 
//          if (!$ReferenceNo) { 
//              do {
//                  $ReferenceNo = 'CEY_' . Str::upper(Str::random(6));
//              } while (MainOrder::where('ReferenceNo', $ReferenceNo)->exists());
//          }

         
//         $order = new MainOrder();
//         $order->date = now();
//         $order->ReferenceNo = $ReferenceNo;
//         $order->order_type = $request->order_type;
//          $order->total = 0; 
//          $order->save();

//         \Log::info('Order saved successfully:', ['id' => $order->id, 'ReferenceNo' => $order->ReferenceNo,'order_type'=> $order->order_type]);

        
//         foreach ($items as $item) {
//          $totalPrice += $item['price'];
//          $order->total = $totalPrice;
//          $order->save();
         

//          $itemUniquePrice = DB::table('_tbl_t_item')->where('id', $item['id'])->pluck('price');

//          $t_order = new SubOrder();
//          $t_order->MOrderId = $order->id;
//          $t_order->ItemId = $item['id'];
//          $t_order->Quantity = $item['quantity'];
//          $t_order->SubTotal = $item['quantity'] * (float) $itemUniquePrice->first();
//          $t_order->save();
//      }
//      session()->forget('ReferenceNo');

//      return response()->json(['MOrderId' => $order->id, 'status' => 'success']);

//    } catch (\Exception $e) {
//       \Log::error('Error occurred while processing the order: ' . $e->getMessage(), [
//           'exception' => $e,
//           'request_data' => $request->all(),
//       ]);
//       return response()->json(['status' => 'error', 'message' => 'An error occurred. Please try again.'], 500);
//   }


        
        
//    }

   
}

