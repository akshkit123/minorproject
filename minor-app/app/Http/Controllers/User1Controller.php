<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Event;
use App\Models\Product;
use App\Models\User1;
use Illuminate\Http\Request;
use App\Models\Cart;

class User1Controller extends Controller
{
    //
    public function index()
    {
        return view('register');
    }

    public function admin()  {
        $c_count=Category::count();
        $p_count=Event::count();
        $o_count=Cart::where('status',1)->count();
        $u_count=User1::count();
        // $u_count=User1::count();
        $r=Cart::where('status',1)->sum('total');
        $orders=Cart::where('status',1)->latest()->get();
        return view('adminhome',compact('c_count','p_count','o_count','u_count','r','orders'));



}
    public function register(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users', // Ensure username is unique
            'password' => 'required|min:8|max:12',
            'con_password' => 'required|same:password', // Must match the password
            'email' => 'required|email|unique:users', // Ensure email is unique
            'mobileno' => 'required|numeric|digits:10',
            'address' => 'required|string|max:255',
        ]);

        
        $table = new User1();
        $table->fullname = $request->fullname;
        $table->email = $request->email;
        $table->username = $request->username;
        $table->mobileno = $request->mobileno;
        $table->address = $request->address;
        $table->password = bcrypt($request->password); // Hash the password before saving
        $table->save();
        return redirect('register')->withSuccess("Registered Success");
    }

    public function home(){
        $cats=Category::get();
        $booking=Event::paginate(5);
        return view('home',compact('cats','booking'));
    }
    public function search(Request $request) {
        // $cats=Category::get();
        $booking=Event::where('event_name','LIKE','%'.$request->search."%")->get();
        return view('event',compact('booking'));
        
    }

    public function getalluser(){
        $data=User1::get();
        return view('adminuser',compact('data'));
    }


    public function detail($id){
        $event=Event::where('_id',$id)->first();
        return view('eventdetails',compact('event'));
    }

    

    public function index1(){
        return view('login');
    }


    public function login(Request $request){
        $request->validate([
            "username"=>"required",
            "password"=>"required"
        ]);

        if(strcasecmp($request->username,"admin")==0 && strcasecmp($request->password,"admin")==0){
            return redirect('admin');
        }else{
            $data=User1::where("username",$request->username)
            ->where("password",$request->password)->first();

if($data!=null){
        session()->put("user",$data);
        return redirect("/");
}else{
    return back()->withSucces("Invalid username/password");
}
        }
        
       
}
}