<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;

class HomeController extends Controller
{
    public function index()
    {
        $featuredDestinations = Destination::with('category')
            ->latest()
            ->take(6)
            ->get();

        $categories = Category::withCount('destinations')->get();
        $totalDestinations = Destination::count();

        return view('home', compact('featuredDestinations', 'categories', 'totalDestinations'));
    }

    public function about()
    {
        $totalDestinations = Destination::count();
        $totalCategories = Category::count();

        return view('about', compact('totalDestinations', 'totalCategories'));
    }
}