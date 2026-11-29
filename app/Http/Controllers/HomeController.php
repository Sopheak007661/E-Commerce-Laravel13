<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use App\Models\Category;
use App\Models\Brand;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(){
        $categories = Category::latest()->take(12)->get();
        $brands = Brand::latest()->take(12)->get();
        $products = Product::latest()->take(6)->get();
        $products_featured = Product::where('featured',1)->latest()->take(12)->get();
        $new_products = Product::latest()->take(1)->get();

        return view('index',compact('categories','brands','products','products_featured','new_products'));
    }
}
