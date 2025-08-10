<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    
    public function add_cart(Request $request){

        $user_id = Auth::guard('web')->user()->id ;
        $product_id = $request->product_id ; 


        $cart = Cart::where('user_id',$user_id)->where('product_id',$product_id)->first();

        if( $cart ){

            $cart->increment('count');
            echo 'updated';

        }else{
            Cart::create([
                'user_id'=>$user_id ,
                'product_id'=>$product_id,
                'count'=>1,
            ]);
            echo 'inserted';
        }


    }


    public function delete_cart(string $id){
        Cart::where('id' , $id)->delete();
        return to_route('index.web');
    }

}
