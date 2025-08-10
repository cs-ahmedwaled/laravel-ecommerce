<?php

namespace App\Http\Controllers;

use App\Models\message;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WebController extends Controller
{

    public function index(){

        if( ! Auth::guard('web')->check() ){

            return to_route('login_form');

        }else{
            $products = Product::with('image')->paginate(4);
            return view('web.pages.index' , compact('products'));
        }

    }


    public function register_form(){
        return view('web.pages.register');
    }


    public function store_register(Request $request){

        $request->validate([
            'name'=>"required|string|min:3",
            'email'=>"required|string|email|unique:users,email",
            'password'=>"required|min:4",
        ]);

        User::create($request->toArray());
        return to_route('index.web');
    }

    public function login_form(){
        return view('web.pages.login');
    }

    public function store_login(Request $request){

        $request->validate([
            'email'=>"required|email|exists:users,email",
            'password'=>"required|min:4"
        ]);

        if( Auth::guard('web')->attempt($request->except('_token')) ){
            return to_route('index.web');
        }else{
            return to_route('login_form');
        }
    }


    public function logout(){
        Auth::guard('web')->logout();
        return to_route('login_form');
    }



    // =========CONTACT===============



    public function contact(){
        return view('web.pages.contact');
    }



    public function save_message(Request $request){

        message::create($request->toArray());   
        return "<div class='alert alert-success'> message sent successfully </div>";  
    }
    
}
