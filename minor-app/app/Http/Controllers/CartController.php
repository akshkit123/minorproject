<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Event;
use Illuminate\Http\Request;

class CartController extends Controller
{
    //

    public function getCartItem()
    {
        $user = session()->get('user');
        if ($user != null) {
            $total = Cart::where('status', 0)
                ->where('uid', $user->_id)->sum('total');

            $mobileno = $user->mobileno;

            $data = Cart::where('status', 0)
                ->where('uid', $user->_id)->get();
            return view('cart', compact('data','total','mobileno'));
        } else {
            return redirect("login")->with('error', "Login to continue....");
        }
    }

    public function addtocart($id)
{
    $user = session()->get('user');

    if ($user !== null) {
        // Check if the product exists
        $product = Event::find($id);

        if (!$product) {
            return back()->withErrors(['Event not found.']);
        }

        // Check if the cart entry already exists
        $cart = Cart::where('status', 0)
            ->where('pid', $id)
            ->where('uid', $user->_id) // Ensure it's for the current user
            ->first();

        if ($cart === null) {
            // Create a new cart entry
            $cart = new Cart();
            $cart->uid = $user->_id;
            $cart->pid = $id;  
            $cart->pname = $product->event_name;
            $cart->ppic = $product->event_pic;
            $cart->price = (int) $product->price;
            $cart->username = $user->username;
            $cart->qty = 1;
            $cart->venue = $product->venue;
            $cart->total = (int) $product->price;
            $cart->status = 0;
            $cart->date = now(); // Use Carbon for better date handling
            $cart->save();
        } else {
            // Update the existing cart entry
            $cart->qty += 1;
            $cart->total = $cart->qty * $cart->price;
            $cart->save();
        }

        return redirect('cart');

    } else {
        return redirect("login")->with('error', "Login to continue....");
    }
}

    
   

    public function removeCart($id)
    {
        $user = session()->get('user');
        $cart = Cart::where("_id", $id)->where('uid', $user->_id)->delete();
        return redirect('cart');
    }

    public function orders()
    {
        $user = session()->get('user');
        $data = Cart::where('status', 1)->where('uid', $user->_id)->get();
        return view('order', compact('data'));
    }

    public function confirm(){
        $user=session()->get('user');

        $data=Cart::where('uid',$user->_id)
        ->where('status',0)
        ->get();
        foreach($data as $i){
            $i->status=1;
            $i->save();
        }
        return back()->withSuccess("Order Placed Successfully!!!");
     }
     
     public function updateQuantity(Request $request)
     {
         $user = session()->get('user');
         $item = Cart::where('_id', $request->id)->where('uid', $user->_id)->first();

         if (!$item) {
             return response()->json(['error' => 'Item not found'], 404);
         }

         $item->qty = $request->qty;
         $item->total = $item->price * $request->qty;  // Correctly calculate the total for the item
         $item->save();
     
         // Recalculate cart total for the current user
         $cartTotal = Cart::where('uid', $user->_id)->where('status', 0)->sum('total');
     
         return response()->json([
             'itemTotal' => $item->total,   // Send the item's total to the frontend
             'cartTotal' => $cartTotal      // Send the updated cart total to the frontend
         ]);
     }
     

}