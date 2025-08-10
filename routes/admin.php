<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\ProductController;
use App\Http\Middleware\AdminAuth;
use App\Http\Middleware\AdminOut;
use Illuminate\Support\Facades\Route;



    Route::middleware(AdminAuth::class)->group(function(){
        Route::resource('admin' , AdminController::class);
        Route::resource('product' , ProductController::class);
        Route::resource('message' , MessageController::class);
    });



    Route::get('form' , [LoginController::class,'login_page'])->name('login')->middleware(AdminOut::class);

    Route::post('check' , [LoginController::class,'login_check'])->name('check');

    Route::get('logout' , [LoginController::class,'logout'])->name('logout');