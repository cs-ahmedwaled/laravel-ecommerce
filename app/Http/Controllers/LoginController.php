<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

    class LoginController extends Controller
    {
        
        public function login_page(){
            return view('dashboard.Auth.login');
        }

        public function login_check(Request $request){

            $request->validate([
                'email'=>"required|email|exists:admins,email",
                'password'=>"required|min:4"
            ]);

            if( Auth::guard('dash')->attempt($request->only('email','password')) ){
                return to_route('admin.index');

            }else{
                return back()->withErrors([
                    'login' => "Email or Password is wrong",
                ])->withInput();
            }
        }




        public function logout(){
            Auth::guard('dash')->logout();
            return to_route('login');
        }

    }
