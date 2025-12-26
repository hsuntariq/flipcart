<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function addProduct(Request $req){
        $myFields = $req->validate([
            "product_name" => ['required'],
            "product_sku" => ['required'],
            "product_description" => ['required'],
            "product_image" => ['required'],
            "stock" => ['required'],
            "main_price" => ['required'],
            "compare_price" => ['required'],
            "category" => ['required'],
            "status" => ['required'],
        ]);


        $myFields['product_image'] = $req->file('product_image')->store('product_images','public');

        Products::create($myFields);
        return back()->with('message','Data added successfully');


    }



    // get the data

    public function getProducts(){
        $products = Products::all();
    return view('welcome',compact('products'));
    }




    public function getRelaventProducts($category){
        $relaventProducts = Products::where('category',$category)->get();
        return view('pages.users.category-page',compact('relaventProducts'));
    }


    public function getSingleProduct($id){
        $singleProduct = Products::find($id);
        return view('pages.users.checkout',compact('singleProduct'));
    }


}