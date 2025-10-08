<?php

namespace App\Http\Controllers;
use App\Models\TblContact;
use App\Models\Tblsubscribe;

use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;

class ContactController extends Controller
{
   
   
    public function storeContactData(Request $request)
    {    
     
     $request->validate([

        'name' => 'required',

        'email' => 'required|email',

        'subject' => 'required',

        'message' => 'required'

    ]);

    TblContact::create($request->all());
    session()->flash('success', 'Thank you for contact us. we will contact you shortly.');
    return back();

      
    }

    public function subscribe(Request $request)
    {    
          
     $request->validate([

        'email' => 'required|email' 
    ]);
    Tblsubscribe::create($request->all());
    session()->flash('success', 'Thank you for subscribing.');
    return back();

      
    }


    
}


