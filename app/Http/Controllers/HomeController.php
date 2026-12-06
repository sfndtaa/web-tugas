<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::active()->withCount(['products' => function ($q) {
            $q->active();
        }])->get();

        $featuredProducts = Product::active()
            ->featured()
            ->with('category')
            ->take(8)
            ->get();

        $bestSellers = Product::active()
            ->with('category')
            ->orderBy('sold_count', 'desc')
            ->take(6)
            ->get();

        $activePromotions = Promotion::active()
            ->take(3)
            ->get();

        $totalProducts = Product::active()->count();

        return view('customer.home', compact(
            'categories',
            'featuredProducts',
            'bestSellers',
            'activePromotions',
            'totalProducts'
        ));
    }
}
