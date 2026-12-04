<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'destination_id',
        'report_type',
        'description',
        'status',
        'admin_note',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'Menunggu' => 'bg-warning text-dark',
            'Diproses' => 'bg-info text-dark',
            'Diterima' => 'bg-success text-white',
            'Ditolak'  => 'bg-danger text-white',
            default    => 'bg-secondary text-white',
        };
    }
}
