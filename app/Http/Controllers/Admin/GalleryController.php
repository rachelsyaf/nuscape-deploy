<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destination;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Gallery::with('destination');

        if ($request->filled('destination_id')) {
            $query->where('destination_id', $request->destination_id);
        }

        $galleries = $query->latest()->paginate(12)->withQueryString();
        $destinations = Destination::orderBy('name')->get();

        return view('admin.galleries.index', compact('galleries', 'destinations'));
    }

    public function create()
    {
        $destinations = Destination::orderBy('name')->get();
        return view('admin.galleries.create', compact('destinations'));
    }
    

    public function store(Request $request)
    {
        $validated = $request->validate([
            'destination_id' => ['required', 'exists:destinations,id'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'caption' => ['nullable', 'string', 'max:200'],
        ], [
            'destination_id.required' => 'Pilih destinasi wisata tujuan.',
            'image.required' => 'Silakan pilih file foto.',
            'image.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $path = $request->file('image')->store('galleries', 'public');

        Gallery::create([
            'destination_id' => $validated['destination_id'],
            'image' => $path,
            'caption' => $validated['caption'],
        ]);

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil diunggah.');
    }

    public function destroy(Gallery $gallery)
    {
        if ($gallery->image) {
            Storage::disk('public')->delete($gallery->image);
        }

        $gallery->delete();

        return redirect()->route('admin.galleries.index')
            ->with('success', 'Foto galeri berhasil dihapus.');
    }
}
