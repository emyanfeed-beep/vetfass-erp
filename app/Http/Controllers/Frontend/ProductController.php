<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display product listing with search and category filter.
     */
    public function index(Request $request): View
    {
        $search = $request->input('search', '');
        $categoryId = $request->input('category_id');

        $query = Product::with('category')->active()->ordered();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('short_description', 'like', "%{$search}%");
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        $products = $query->paginate(12);
        $categories = Category::active()->ordered()->get();
        $selectedCategory = $categoryId ? Category::find($categoryId) : null;

        return view('website.products.index', compact('products', 'categories', 'search', 'selectedCategory','categoryId'));
    }

    /**
     * Display single product by slug.
     */
    public function show(string $slug): View
    {
        $product = Product::with('category')
            ->where('slug', $slug)
            ->active()
            ->firstOrFail();

        // Related products from same category
        $relatedProducts = Product::with('category')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->active()
            ->ordered()
            ->limit(4)
            ->get();

        return view('website.products.show', compact('product', 'relatedProducts'));
    }
}