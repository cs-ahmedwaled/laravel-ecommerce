<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Http\Requests\ProductUpdateRequest;
use App\Models\Image;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products =  Product::with('Image')->get();
        return view('dashboard.product.view' , compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.product.add');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(ProductRequest $request)
    {
        $product = $request->except('_token' , 'img');
        $img = $request->only('img');

        $data = Product::create($product);
        $product_id = $data->id;

        Image::saveImg($img , $product_id);

        return to_route('product.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::find($id);
        return view('dashboard.product.edit' , compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(ProductUpdateRequest $request, string $id)
    {
        if( $request->hasFile('img') ){

            $product = $request->except('_token','_method','img');
            Product::where('id',$id)->update($product);
            
            $img = $request->only('img');

            Image::deleteImg($id);
            Image::saveImg($img , $id);

            return to_route('product.index');

        }else{

            $product = $request->except('_token','_method','img');
            Product::where('id',$id)->update($product);
            
            return to_route('product.index');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Image::deleteImg($id);
        Product::where('id',$id)->delete();
        return to_route('product.index');
    }
}
