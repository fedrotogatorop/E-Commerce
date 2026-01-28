<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class StorefrontController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::where('is_active', true)
            ->with('variants', 'category')
            ->latest()
            ->take(8)
            ->get();
        
        $categories = Category::whereNull('parent_id')->get();

        return view('storefront.home', compact('featuredProducts', 'categories'));
    }

    public function shop(Request $request)
    {
        $query = Product::where('is_active', true)->with('variants', 'category');

        // Filter by category
        if ($request->category) {
            $query->where('category_id', $request->category);
        }

        // Filter by price
        if ($request->min_price) {
            $query->where('base_price', '>=', $request->min_price);
        }
        if ($request->max_price) {
            $query->where('base_price', '<=', $request->max_price);
        }

        // Search
        if ($request->search) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $products = $query->paginate(12);
        $categories = Category::all();

        return view('storefront.shop', compact('products', 'categories'));
    }

    public function show(Product $product)
    {
        $product->load('variants', 'category');
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->where('is_active', true)
            ->take(4)
            ->get();

        return view('storefront.product', compact('product', 'relatedProducts'));
    }

    public function category(Category $category)
    {
        $products = Product::where('category_id', $category->id)
            ->where('is_active', true)
            ->with('variants')
            ->paginate(12);

        return view('storefront.category', compact('category', 'products'));
    }
}
