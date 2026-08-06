<?php

namespace App\Http\Controllers\Lab;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class RelationshipLabController extends Controller
{
    /**
     * GET /lab/products-with-category
     */
    public function productsWithCategory()
    {
        $products = Product::with('category')
            ->orderBy('id')
            ->get();

        return response()->json($products);
    }

    /**
     * GET /lab/categories-with-count
     */
    public function categoriesWithCount()
    {
        $categories = Category::withCount('products')
            ->orderBy('id')
            ->get();

        return response()->json($categories);
    }
}