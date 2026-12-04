<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;

class DestinationPublicController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::with('category');

        // Pencarian berdasarkan nama atau alamat di Kabupaten Jember
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");
            });
        }

        // Filter berdasarkan kategori
        if ($request->filled('category')) {
            $query->where('category_id', $request->input('category'));
        }

        // Filter berdasarkan rentang harga tiket
        if ($request->filled('price_range')) {
            match ($request->input('price_range')) {
                'free' => $query->where('ticket_price', 0),
                'under_15k' => $query->where('ticket_price', '>', 0)->where('ticket_price', '<=', 15000),
                '15k_25k' => $query->whereBetween('ticket_price', [15001, 25000]),
                'above_25k' => $query->where('ticket_price', '>', 25000),
                default => null,
            };
        }

        $destinations = $query->latest()->paginate(6)->withQueryString();
        $categories = Category::orderBy('name')->get();

        return view('destinations.index', compact('destinations', 'categories'));
    }

    public function show(string $slug)
    {
        $destination = Destination::with(['category', 'facilities', 'galleries'])
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedDestinations = Destination::with('category')
            ->where('category_id', $destination->category_id)
            ->where('id', '!=', $destination->id)
            ->take(3)
            ->get();

        return view('destinations.show', compact('destination', 'relatedDestinations'));
    }
}