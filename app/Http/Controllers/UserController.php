<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function dashboard()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $featuredProducts = Product::with('category')
            ->latest()
            ->limit(6)
            ->get();

        return view('user.dashboard', compact(
            'totalProducts',
            'totalCategories',
            'featuredProducts'
        ));
    }

    public function products()
    {
        $products = Product::with('category')->paginate(12);
        $categories = Category::withCount('products')->get();

        return view('user.products', compact('products', 'categories'));
    }

    public function productDetail(Product $product)
    {
        $product->load('category');
        $relatedProducts = Product::where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->limit(4)
            ->get();

        return view('user.product-detail', compact('product', 'relatedProducts'));
    }

    public function categoryProducts(Category $category)
    {
        $products = $category->products()->paginate(12);
        $categories = Category::withCount('products')->get();

        return view('user.category-products', compact('products', 'categories', 'category'));
    }
}
