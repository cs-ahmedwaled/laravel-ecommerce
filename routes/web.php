<?php

use App\Http\Controllers\CartController;
use App\Http\Controllers\WebController;
use Illuminate\Support\Facades\Route;

    // Route::get('/', function () {
    //     return view('web.pages.index');
    // });



    Route::get('/' , [WebController::class , 'index'])->name('index.web');

    Route::get('register' , [WebController::class , 'register_form'])->name('register_form');

    Route::post('storeRegister' , [WebController::class , 'store_register'])->name('store_register');

    Route::get('login' , [WebController::class , 'login_form'])->name('login_form');

    Route::post('login' , [WebController::class , 'store_login'])->name('store_login');

    Route::get('logout' , [WebController::class , 'logout'])->name('logout.web');


    // ================contact==========

    Route::get('contact' , [WebController::class , 'contact'])->name('contact');
    Route::post('save_message' , [WebController::class , 'save_message']);





    // ================== cart ===================


    Route::post('cart' , [CartController::class , 'add_cart'])->name('add_cat');
    Route::delete('delete_item/{id}' , [CartController::class , 'delete_cart'])->name('delete_cart');