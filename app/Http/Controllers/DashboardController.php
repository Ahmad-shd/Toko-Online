<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalSales = Product::sum('price'); // Ini contoh, seharusnya dari tabel penjualan
        $totalCustomers = 0; // Ini contoh, seharusnya dari tabel customers
        
        $recentProducts = Product::with('category')
            ->latest()
            ->limit(5)
            ->get();

        return view('layouts.pages.dashboard', compact(
            'totalProducts',
            'totalCategories', 
            'totalSales',
            'totalCustomers',
            'recentProducts'
        ));
    }
}
