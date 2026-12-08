<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Destination;
use App\Models\Facility;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DestinationController extends Controller
{
    public function publicIndex(Request $request)
    {
        $query = Destination::with('category');

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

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

        if ($request->filled('price')) {
            switch ($request->price) {
                case 'free':
                    $query->where(function ($q) {
                        $q->where('ticket_price', 0)->orWhereNull('ticket_price');
                    });
                    break;
                case 'under_15k':
                    $query->where('ticket_price', '<', 15000);
                    break;
                case '15k_30k':
                    $query->whereBetween('ticket_price', [15000, 30000]);
                    break;
                case 'above_30k':
                    $query->where('ticket_price', '>', 30000);
                    break;
            }
        }

        $destinations = $query->latest()->paginate(6)->withQueryString();
        $categories = Category::all();

        return view('destinations.index', compact('destinations', 'categories'));
    }

    public function publicShow($slug)
    {
        $destination = Destination::with(['category', 'facilities', 'galleries'])
            ->where('slug', $slug)
            ->orWhere('id', $slug)
            ->firstOrFail();

        return view('destinations.show', compact('destination'));
    }

    public function index(Request $request)
    {
        $query = Destination::with('category');

        if ($request->filled('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $destinations = $query->latest()->paginate(10)->withQueryString();

        return view('admin.destinations.index', compact('destinations'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $facilities = Facility::orderBy('name')->get();

        return view('admin.destinations.create', compact('categories', 'facilities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string'],
            'address' => ['required', 'string'],
            'ticket_price' => ['required', 'integer', 'min:0'],
            'opening_hours' => ['required', 'string', 'max:100'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'main_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['exists:facilities,id'],
        ], [
            'name.required' => 'Nama destinasi wajib diisi.',
            'category_id.required' => 'Kategori wisata wajib dipilih.',
            'main_image.required' => 'Foto utama destinasi wajib diunggah.',
            'main_image.image' => 'File yang diunggah harus berupa gambar.',
            'main_image.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'main_image.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $slug = $this->generateUniqueSlug($validated['name']);
        $imagePath = $request->file('main_image')->store('destinations', 'public');

        $destination = Destination::create([
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $slug,
            'description' => $validated['description'],
            'address' => $validated['address'],
            'ticket_price' => $validated['ticket_price'],
            'opening_hours' => $validated['opening_hours'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
            'main_image' => $imagePath,
        ]);

        $destination->facilities()->sync($validated['facilities'] ?? []);

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destinasi wisata berhasil ditambahkan.');
    }

    public function show(Destination $destination)
    {
        $destination->load(['category', 'facilities', 'galleries']);
        return view('admin.destinations.show', compact('destination'));
    }

    public function edit(Destination $destination)
    {
        $categories = Category::orderBy('name')->get();
        $facilities = Facility::orderBy('name')->get();
        $selectedFacilities = $destination->facilities->pluck('id')->toArray();

        return view('admin.destinations.edit', compact('destination', 'categories', 'facilities', 'selectedFacilities'));
    }

    public function update(Request $request, Destination $destination)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'exists:categories,id'],
            'description' => ['required', 'string'],
            'address' => ['required', 'string'],
            'ticket_price' => ['required', 'integer', 'min:0'],
            'opening_hours' => ['required', 'string', 'max:100'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'main_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['exists:facilities,id'],
        ], [
            'name.required' => 'Nama destinasi wajib diisi.',
            'category_id.required' => 'Kategori wisata wajib dipilih.',
            'main_image.image' => 'File yang diunggah harus berupa gambar.',
            'main_image.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'main_image.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        $data = [
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $destination->name !== $validated['name']
                ? $this->generateUniqueSlug($validated['name'], $destination->id)
                : $destination->slug,
            'description' => $validated['description'],
            'address' => $validated['address'],
            'ticket_price' => $validated['ticket_price'],
            'opening_hours' => $validated['opening_hours'],
            'latitude' => $validated['latitude'],
            'longitude' => $validated['longitude'],
        ];

        if ($request->hasFile('main_image')) {
            if ($destination->main_image) {
                Storage::disk('public')->delete($destination->main_image);
            }
            $data['main_image'] = $request->file('main_image')->store('destinations', 'public');
        }

        $destination->update($data);
        $destination->facilities()->sync($validated['facilities'] ?? []);

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Data destinasi wisata berhasil diperbarui.');
    }

    public function destroy(Destination $destination)
    {
        if ($destination->main_image) {
            Storage::disk('public')->delete($destination->main_image);
        }

        foreach ($destination->galleries as $gallery) {
            Storage::disk('public')->delete($gallery->image);
        }

        $destination->delete();

        return redirect()->route('admin.destinations.index')
            ->with('success', 'Destinasi wisata beserta foto terkait berhasil dihapus.');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $counter = 1;

        while (
            Destination::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = "{$original}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
