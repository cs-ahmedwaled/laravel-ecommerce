<?php

namespace App\View\Components;

use App\Models\Cart;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\Component;

class header extends Component
{

    public $cart ;

    /**
     * Create a new component instance.
     */
    public function __construct()
    {

        if( Auth::guard('web')->check() ){

            $id = Auth::guard('web')->user()->id;
            
            $this->cart = Cart::with('product.image')->where('user_id' , $id)->get();
            
        } else {
            $this->cart = collect(); // Collection فاضيه بدل null
        }

    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return view('components.header');
    }
}
