<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::view('/','welcome');
Route::view('/category/{category}','pages.users.category-page');
Route::view('/checkout/{id}','pages.users.checkout');

// authentication
Route::view('/signup','signup');


Route::get('/',[ProductController::class,'getProducts']);
Route::get('/category/{category}',[ProductController::class,'getRelaventProducts']);
Route::get('/checkout/{id}',[ProductController::class,'getSingleProduct']);


Route::post('/signup',[UserController::class,'register']);
Route::post('/logout',[UserController::class,'signOut']);


Route::prefix('/seller')->group(function(){
    
    Route::view('/dashboard','pages.seller.dashboard')->name('seller-dashboard');
    Route::post('/add-products',[ProductController::class,'addProduct']);

});