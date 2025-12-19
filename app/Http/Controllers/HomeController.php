<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;

/**
 * HomeController
 * 
 * Handles the homepage display with featured products and categories
 */
class HomeController extends Controller
{
    /**
     * Display the homepage
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Get featured products (active products)
        $featuredProducts = Product::where('is_active', true)
            ->with('category')
            ->latest()
            ->take(6)
            ->get();

        // Get all categories
        $categories = Category::withCount('products')->get();

        return view('home', compact('featuredProducts', 'categories'));
    }
}
