<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use \App\Models\Product;
use \App\Models\User;
use \App\Models\Cart;
use \App\Models\Order;
use Illuminate\Support\Facades\Auth;


class HomeController extends Controller
{
    public function index()
    {
        $user=User::where('usertype','user')->get()->count();
        $product=Product::all()->count();
        $order=Order::all()->count();
        $delivered=Order::where('status','Delivered')->get()->count();
        return view('admin.index',compact('user','product','order','delivered'));
    }
    public function home()
    {
        $product =Product :: all();
        return view('home.index',compact('product'));
    }
   public function login_home()
{
    $product = Product::all();
    $count = 0; // default value

    if (Auth::check()) {   // only if user logged in
        $userid = Auth::id();
        $count = Cart::where('user_id', $userid)->count();
    }

    return view('home.index', compact('product', 'count'));
}


    public function product_details($id)
    {
        $data=Product::find($id);
        return view('home.product_details',compact('data'));
    }

    public function add_cart($id)
{
    $product_id = $id;

    $user = Auth::user();

    $user_id = $user->id;   // ✅ property, not method

    $data = new Cart;

    $data->user_id = $user_id;     // ✅ correct field
    $data->product_id = $product_id; // ✅ correct field

    $data->save();
     toastr()->timeout(10000)->closeButton()->addSuccess('Product Added to the Cart successfully!');
    return redirect()->back();
} 
    public function mycart()
    {
        $user = Auth::user();
        $userid = $user->id;
        $cart=Cart::where('user_id',$userid)->get();
        return view('home.mycart',compact('cart'));
    }
   public function delete_cart($id)
    {
        $cart = Cart::find($id);  // ✅ find in Cart table
        if ($cart) {
            $cart->delete();
        }
        return redirect()->back();
    }
    public function confirm_order(Request $request)
    {
        $name=$request->name;
        $address=$request->address;
        $phone=$request->phone;
        $status=$request->status;
        $userid=Auth::user()->id;
        $carts=Cart::where('user_id',$userid)->get();

        foreach ($carts as $cart) 
        {   
            $order = new Order;
            $order->name = $name;
            $order->rec_addresss = $address;
            $order->phone = $phone;
            $order->status = 'pending';

            $order->user_id = $userid;
            $order->product_id = $cart->product_id; // ✅ each item has product_id
            $order->save();
                    
        }
        $cart_remove=Cart::where('user_id',$userid)->get();

        foreach($cart_remove as $remove)
        {
            $data=Cart::find($remove->id);
            $data->delete();
        }
        
        return redirect()->back()->with('success', 'Order placed successfully!');
    }

    public function myorders()
    {
        $user = Auth::user()->id;
        $order= Order::where('user_id',$user)->get();
        $count=Cart::where('user_id',$user)->get()->count();
        return view('home.order',compact('count','order'));
    }

    

}