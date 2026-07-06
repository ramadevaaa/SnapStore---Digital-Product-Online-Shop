<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Product::select('category')->distinct()->whereNotNull('category')->pluck('category');
        
        $query = Product::query();
        if ($request->has('category') && $request->category !== '') {
            $query->where('category', $request->category);
        }
        
        $products = $query->paginate(20)->withQueryString();
        $highlightProduct = Product::orderBy('id', 'asc')->first();
        
        return view('products.index', compact('products', 'categories', 'highlightProduct'));
    }

    public function show(Product $product)
    {
        $product->load(['variants', 'reviews']);
        return view('products.show', compact('product'));
    }
}
