<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

/**
 * CategoryController
 * 
 * Handles category display and filtering
 */
class CategoryController extends Controller
{
    /**
     * Display all categories
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $categories = Category::with('products')->get();
        return view('categories.index', compact('categories'));
    }

    /**
     * Display products by category
     *
     * @param  \App\Models\Category  $category
     * @return \Illuminate\View\View
     */
    public function show(Category $category)
    {
        $products = $category->products()->where('is_active', true)->paginate(12);
        return view('categories.show', compact('category', 'products'));
    }
}
