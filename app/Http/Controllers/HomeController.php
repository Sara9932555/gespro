<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        // Produits récents
        $recentProducts = Product::with('category')
                                ->active()
                                ->latest()
                                ->take(6)
                                ->get();

        // Produits tendance
        $trendingProducts = Product::with('category')
                                  ->active()
                                  ->where('status', 'tendance')
                                  ->take(4)
                                  ->get();

        // Catégories actives
        $categories = Category::active()
                             ->withCount('products')
                             ->orderBy('name')
                             ->get();

        // Statistiques
        $stats = [
            'total_products' => Product::active()->count(),
            'total_categories' => Category::active()->count(),
            'out_of_stock' => Product::active()->where('stock', 0)->count(),
            'low_stock' => Product::active()->where('stock', '>', 0)->where('stock', '<=', 5)->count(),
        ];

        return view('home', compact(
            'recentProducts',
            'trendingProducts',
            'categories',
            'stats'
        ));
    }
}
