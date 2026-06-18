<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the homepage.
     */
    public function index(): View
    {
        $categories = Category::ordered()->get();
        $featuredProducts = Product::with('category')
            ->active()
            ->ordered()
            ->latest()
            
            ->get();

        return view('website.home', compact('categories', 'featuredProducts'));
    }
}