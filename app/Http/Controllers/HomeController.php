<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Inertia\Inertia;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::where('is_sale', 1)->with(['category','productStocks','product_unit'])->get();
        return Inertia::render('Home/HomePage',['products' => $products]);
    }

    public function productDetail($id)
    {
        $product = Product::where('id', $id)->with(['category','productStocks','product_unit','tier_prices'])->first();
        return Inertia::render('Products/ProductDetailPage', ['product' => $product]);
    }
}
