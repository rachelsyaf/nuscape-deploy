<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'slug',
        'description',
        'address',
        'ticket_price',
        'opening_hours',
        'latitude',
        'longitude',
        'main_image',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function facilities()
    {
        return $this->belongsToMany(Facility::class, 'destination_facility');
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function getFormattedPriceAttribute(): string
    {
        if ((int) $this->ticket_price === 0) {
            return 'Gratis';
        }

        return 'Rp ' . number_format($this->ticket_price, 0, ',', '.');
    }

    public function getMainImageUrlAttribute(): string
    {
        if ($this->main_image) {
            return asset('storage/' . $this->main_image);
        }

        return asset('images/default-destination.svg');
    }

    public function getGoogleMapsUrlAttribute(): string
    {
        $lat = trim((string) $this->latitude);
        $lng = trim((string) $this->longitude);

        return "https://www.google.com/maps/dir/?api=1&destination={$lat},{$lng}";
    }
}
