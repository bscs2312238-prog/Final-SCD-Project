<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Display all categories
     */
    public function index(Request $request)
    {
        $categories = Category::withCount('products')
            ->with(['products' => function($query) {
                if (!auth()->check() || !auth()->user()->is_admin) {
                    $query->where('is_active', true);
                }
            }])
            ->get();

        return response()->json([
            'success' => true,
            'data' => $categories
        ]);
    }

    /**
     * Display products by category
     */
    public function show(Category $category, Request $request)
    {
        $query = $category->products()->with('category');

        // Filter by active status for non-admins
        if (!auth()->check() || !auth()->user()->is_admin) {
            $query->where('is_active', true);
        }

        $products = $query->latest()->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'category' => $category,
            'data' => $products->items(),
            'pagination' => [
                'current_page' => $products->currentPage(),
                'last_page' => $products->lastPage(),
                'per_page' => $products->perPage(),
                'total' => $products->total(),
            ]
        ]);
    }
}



