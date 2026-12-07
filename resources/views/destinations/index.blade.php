@extends('layouts.app')

@section('title', 'Katalog Destinasi Wisata Jember — NUSCAPE')

@section('content')
@php
    $allCategories = $categories ?? \App\Models\Category::all();

    $resolvePhoto = function ($dest, $index = 0) {
        $raw = $dest->main_image ?? $dest->image ?? $dest->thumbnail ?? $dest->cover_image ?? null;
        if ($raw && \Illuminate\Support\Str::startsWith($raw, 'http')) {
            return $raw;
        }
        if ($raw && file_exists(public_path('storage/' . $raw))) {
            return asset('storage/' . $raw);
        }

        $name = strtolower(($dest->name ?? '') . ' ' . ($dest->category->name ?? ''));
        if (str_contains($name, 'papuma') || str_contains($name, 'pantai') || str_contains($name, 'payangan') || str_contains($name, 'watu ulo') || str_contains($name, 'bahari')) {
            $pool = [
                'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=85',
                'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=900&q=85',
                'https://images.unsplash.com/photo-1506929562872-bb421503ef21?auto=format&fit=crop&w=900&q=85',
            ];
            return $pool[$index % count($pool)];
        }
        if (str_contains($name, 'rembangan') || str_contains($name, 'puncak') || str_contains($name, 'gunung') || str_contains($name, 'bukit') || str_contains($name, 'gambir')) {
            $pool = [
                'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=85',
                'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=900&q=85',
            ];
            return $pool[$index % count($pool)];
        }
        if (str_contains($name, 'tancak') || str_contains($name, 'air terjun') || str_contains($name, 'curug')) {
            return 'https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?auto=format&fit=crop&w=900&q=85';
        }

        $defaults = [
            'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=85',
            'https://images.unsplash.com/photo-1519046904884-53103b34b206?auto=format&fit=crop&w=900&q=85',
            'https://images.unsplash.com/photo-1464822759023-fed622ff2c3b?auto=format&fit=crop&w=900&q=85',
            'https://images.unsplash.com/photo-1470071459604-3b5ec3a7fe05?auto=format&fit=crop&w=900&q=85',
            'https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?auto=format&fit=crop&w=900&q=85',
            'https://images.unsplash.com/photo-1501785888041-af3ef285b470?auto=format&fit=crop&w=900&q=85',
        ];
        return $defaults[$index % count($defaults)];
    };
@endphp

<section class="py-5 text-white position-relative"
         style="background: linear-gradient(135deg, rgba(19, 60, 41, 0.92), rgba(27, 84, 58, 0.86)), url('https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1600&q=80') center/cover no-repeat;">
    <div class="container py-2">
        <span class="badge rounded-pill px-3 py-2 mb-2"
              style="background: rgba(252, 231, 243, 0.16); color: #fbcfe8; border: 1px solid rgba(252, 231, 243, 0.3); letter-spacing: 0.08em;">
            EKSPLORASI KABUPATEN JEMBER
        </span>
        <h1 class="display-5 fw-bold mb-2" style="font-family: var(--font-serif);">
            Katalog Destinasi Wisata Jember
        </h1>
        <p class="mb-0" style="color: rgba(252, 231, 243, 0.88); max-width: 620px;">
            Cari dan saring destinasi wisata alam, pantai selatan, pegunungan, maupun edukasi berdasarkan nama, kategori, dan rentang harga tiket masuk.
        </p>
    </div>
</section>

<div class="container py-4">
    <div class="card bg-white p-3 p-md-4 mb-5 shadow-sm" style="margin-top: -2.2rem; position: relative; z-index: 2;">
        <form action="{{ route('destinations.index') }}" method="GET">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small fw-bold text-uppercase text-nuscape" style="letter-spacing: 0.06em;">
                        <i class="bi bi-geo-alt text-pink-rose me-1"></i> Cari Destinasi / Kecamatan
                    </label>
                    <input type="text" name="search" value="{{ request('search') }}"
                           class="form-control rounded-pill px-3"
                           placeholder="Contoh: Papuma, Rembangan, Ambulu...">
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase text-nuscape" style="letter-spacing: 0.06em;">
                        <i class="bi bi-tags text-pink-rose me-1"></i> Kategori Wisata
                    </label>
                    <select name="category" class="form-select rounded-pill px-3">
                        <option value="">Semua Kategori</option>
                        @foreach($allCategories as $category)
                            <option value="{{ $category->slug ?? $category->id }}"
                                {{ request('category') == ($category->slug ?? $category->id) ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold text-uppercase text-nuscape" style="letter-spacing: 0.06em;">
                        <i class="bi bi-ticket-perforated text-pink-rose me-1"></i> Rentang Harga Tiket
                    </label>
                    <select name="price" class="form-select rounded-pill px-3">
                        <option value="">Semua Harga</option>
                        <option value="free" {{ request('price') == 'free' ? 'selected' : '' }}>Gratis (Rp 0)</option>
                        <option value="under_15k" {{ request('price') == 'under_15k' ? 'selected' : '' }}>Di bawah Rp 15.000</option>
                        <option value="15k_30k" {{ request('price') == '15k_30k' ? 'selected' : '' }}>Rp 15.000 – Rp 30.000</option>
                        <option value="above_30k" {{ request('price') == 'above_30k' ? 'selected' : '' }}>Di atas Rp 30.000</option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-pink-pill w-100 py-2">
                        <i class="bi bi-search me-1"></i> Cari
                    </button>
                    @if(request()->hasAny(['search', 'category', 'price']) && (request('search') || request('category') || request('price')))
                        <a href="{{ route('destinations.index') }}" class="btn btn-outline-secondary rounded-pill px-3 py-2" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <div class="row g-4">
        @forelse($destinations as $index => $destination)
            @php
                $photoUrl = $resolvePhoto($destination, $index);
                $price = $destination->ticket_price ?? $destination->price ?? 0;
            @endphp
            <div class="col-md-6 col-lg-4">
                <div class="card card-destination bg-white h-100 d-flex flex-column">
                    <div class="position-relative overflow-hidden" style="height: 235px;">
                        <img src="{{ $photoUrl }}"
                             onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=900&q=85';"
                             alt="{{ $destination->name }}"
                             class="w-100 h-100 object-fit-cover"
                             style="transition: transform 0.45s ease;">

                        <div class="position-absolute w-100 h-100 top-0 start-0 p-3 d-flex flex-column justify-content-between"
                             style="background: linear-gradient(180deg, rgba(19,60,41,0.12) 0%, rgba(19,60,41,0.78) 100%);">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge rounded-pill px-3 py-1"
                                      style="background: rgba(252, 231, 243, 0.92); color: #133c29; font-weight: 600;">
                                    {{ $destination->category->name ?? 'Wisata Jember' }}
                                </span>
                            </div>

                            <div>
                                <h3 class="h4 text-white fw-bold mb-0" style="font-family: var(--font-serif);">
                                    {{ $destination->name }}
                                </h3>
                                <small style="color: #fbcfe8;">
                                    <i class="bi bi-geo-alt-fill me-1"></i> Kabupaten Jember
                                </small>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4 d-flex flex-column flex-grow-1">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="small text-muted">
                                <i class="bi bi-clock text-pink-rose me-1"></i>
                                {{ $destination->opening_hours ?? $destination->open_hours ?? '07.00 - 17.00 WIB' }}
                            </span>
                            <span class="badge badge-pink-soft rounded-pill px-3 py-1 fs-6">
                                {{ $price > 0 ? 'Rp ' . number_format($price, 0, ',', '.') : 'Gratis' }}
                            </span>
                        </div>

                        <p class="small text-nuscape fw-medium mb-2">
                            <i class="bi bi-pin-map me-1 text-pink-rose"></i>
                            {{ \Illuminate\Support\Str::limit($destination->address ?? 'Kabupaten Jember, Jawa Timur', 68) }}
                        </p>

                        <p class="small text-muted mb-4 flex-grow-1">
                            {{ \Illuminate\Support\Str::limit($destination->description, 105) }}
                        </p>

                        <div class="pt-3 d-flex justify-content-between align-items-center"
                             style="border-top: 1px solid rgba(224, 82, 121, 0.14);">
                            <span class="small text-muted">Tiket Masuk</span>
                            <a href="{{ route('destinations.show', $destination->slug ?? $destination->id) }}"
                               class="btn btn-pink-pill btn-sm px-4">
                                Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card bg-white p-5 text-center">
                    <div class="mx-auto mb-3 rounded-circle d-flex align-items-center justify-content-center"
                         style="width: 64px; height: 64px; background: #fce7f3; color: #e05279;">
                        <i class="bi bi-compass fs-2"></i>
                    </div>
                    <h4 class="fw-bold text-nuscape">Destinasi Tidak Ditemukan</h4>
                    <p class="text-muted mb-3">Coba ubah kata kunci pencarian atau pilih kategori wisata lainnya.</p>
                    <div>
                        <a href="{{ route('destinations.index') }}" class="btn btn-pink-pill px-4">Tampilkan Semua Destinasi</a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    @if(method_exists($destinations, 'links'))
        <div class="d-flex justify-content-center mt-5">
            {{ $destinations->withQueryString()->links() }}
        </div>
    @endif
</div>
@endsection
