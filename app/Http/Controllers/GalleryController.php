<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Gallery;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $destinations = Destination::with('category')
            ->withCount('galleries')
            ->orderBy('name')
            ->get();

        $selectedDestination = null;
        $galleries = collect();

        if ($request->filled('destination_id')) {
            $selectedDestination = Destination::with('category')
                ->findOrFail($request->destination_id);

            $galleries = Gallery::where('destination_id', $selectedDestination->id)
                ->latest()
                ->get();
        }

        return view('admin.galleries.index', compact('destinations', 'selectedDestination', 'galleries'));
    }

    public function create()
    {
        return redirect()->route('admin.galleries.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'destination_id' => ['required', 'exists:destinations,id'],
            'images' => ['required', 'array', 'min:1'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'captions' => ['nullable', 'array'],
            'captions.*' => ['nullable', 'string', 'max:200'],
        ], [
            'destination_id.required' => 'Pilih destinasi wisata tujuan.',
            'images.required' => 'Silakan pilih minimal satu file foto.',
            'images.*.image' => 'Semua file yang diunggah harus berupa gambar.',
            'images.*.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'images.*.max' => 'Ukuran setiap foto maksimal 5 MB.',
            'captions.*.max' => 'Keterangan setiap foto maksimal 200 karakter.',
        ]);

        $uploadedCount = 0;
        $captions = $request->input('captions', []);

        foreach ($request->file('images') as $index => $file) {
            $path = $file->store('galleries', 'public');
            $caption = isset($captions[$index]) && trim($captions[$index]) !== ''
                ? trim($captions[$index])
                : null;

            Gallery::create([
                'destination_id' => $validated['destination_id'],
                'image' => $path,
                'caption' => $caption,
            ]);

            $uploadedCount++;
        }

        return redirect()
            ->route('admin.galleries.index', ['destination_id' => $validated['destination_id']])
            ->with('success', $uploadedCount . ' foto galeri berhasil diunggah.');
    }

    public function update(Request $request, Gallery $gallery)
    {
        $validated = $request->validate([
            'caption' => ['nullable', 'string', 'max:200'],
        ], [
            'caption.max' => 'Keterangan foto maksimal 200 karakter.',
        ]);

        $gallery->update([
            'caption' => $validated['caption'] ?? null,
        ]);

        return redirect()
            ->route('admin.galleries.index', ['destination_id' => $gallery->destination_id])
            ->with('success', 'Keterangan foto berhasil diperbarui.');
    }

    public function destroy(Gallery $gallery)
    {
        $destinationId = $gallery->destination_id;

        if ($gallery->image && !str_ends_with($gallery->image, '.svg') && $gallery->image !== 'default-wisata.jpg') {
            Storage::disk('public')->delete($gallery->image);
        }

        $gallery->delete();

        return redirect()
            ->route('admin.galleries.index', ['destination_id' => $destinationId])
            ->with('success', 'Foto galeri berhasil dihapus.');
    }

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'destination_id' => ['required', 'exists:destinations,id'],
            'gallery_ids' => ['required', 'array', 'min:1'],
            'gallery_ids.*' => ['integer', 'exists:galleries,id'],
        ], [
            'gallery_ids.required' => 'Pilih minimal satu foto yang ingin dihapus.',
        ]);

        $items = Gallery::where('destination_id', $validated['destination_id'])
            ->whereIn('id', $validated['gallery_ids'])
            ->get();

        $deletedCount = 0;

        foreach ($items as $item) {
            if ($item->image && !str_ends_with($item->image, '.svg') && $item->image !== 'default-wisata.jpg') {
                Storage::disk('public')->delete($item->image);
            }
            $item->delete();
            $deletedCount++;
        }

        return redirect()
            ->route('admin.galleries.index', ['destination_id' => $validated['destination_id']])
            ->with('success', $deletedCount . ' foto galeri berhasil dihapus.');
    }
}
