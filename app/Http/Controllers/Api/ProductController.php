<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function index(){
        $products = Product::select('id','sku','stock','price')->orderBy('name')->where('status','active')->get();

        return response()->json(['data'=>$products]);
    }
}
