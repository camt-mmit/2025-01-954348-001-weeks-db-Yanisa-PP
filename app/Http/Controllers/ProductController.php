<?php
 
namespace App\Http\Controllers;
 
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;
 
class ProductController extends Controller
{
    function list(): View{
        $products = Product::orderby('code')->get();
 
        return view('products.list',[
            'products' => $products,
        ]);
    }
}