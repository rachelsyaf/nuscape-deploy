<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class DestinationPublicController extends Controller
{
    public function index(Request $request)
    {
        $query = Destination::with('category');
        $priceColumn = Schema::hasColumn('destinations', 'ticket_price') ? 'ticket_price' : 'price';

        // 1. Filter kata kunci nama / alamat / deskripsi
        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // 2. Filter kategori (mendukung ID maupun slug)
        if ($request->filled('category')) {
            $categoryParam = $request->category;
            $query->whereHas('category', function ($q) use ($categoryParam) {
                if (is_numeric($categoryParam)) {
                    $q->where('id', $categoryParam);
                } else {
                    $q->where('slug', $categoryParam);
                }
            });
        }

        // 3. Filter rentang harga tiket
        if ($request->filled('price')) {
            switch ($request->price) {
                case 'free':
                    $query->where(function ($q) use ($priceColumn) {
                        $q->where($priceColumn, 0)->orWhereNull($priceColumn);
                    });
                    break;
                case 'under_15k':
                    $query->where($priceColumn, '<', 15000);
                    break;
                case '15k_30k':
                    $query->whereBetween($priceColumn, [15000, 30000]);
                    break;
                case 'above_30k':
                    $query->where($priceColumn, '>', 30000);
                    break;
            }
        }

        $destinations = $query->latest()->paginate(9)->withQueryString();
        $categories = Category::all();

        return view('destinations.index', compact('destinations', 'categories'));
    }

    public function show($slug)
    {
        $relations = ['category'];
        if (method_exists(Destination::class, 'facilities')) {
            $relations[] = 'facilities';
        }
        if (method_exists(Destination::class, 'galleries')) {
            $relations[] = 'galleries';
        }

        $destination = Destination::with($relations)
            ->where('slug', $slug)
            ->orWhere('id', $slug)
            ->firstOrFail();

        return view('destinations.show', compact('destination'));
    }
}
