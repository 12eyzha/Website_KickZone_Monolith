<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venue extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'city',
        'province',
        'price_per_hour',
        'rating',
        'review_count',
        'popularity',
        'image',
        'description',
        'facilities',
        'open_time',
        'close_time',
        'is_available'
    ];

    protected $casts = [
        'facilities' => 'array', // Sudah benar
        'open_time' => 'datetime:H:i',
        'close_time' => 'datetime:H:i',
        'price_per_hour' => 'decimal:2',
        'is_available' => 'boolean'
    ];

    // Accessor untuk format harga
    public function getFormattedPriceAttribute()
    {
        return 'Rp ' . number_format($this->price_per_hour, 0, ',', '.') . '/jam';
    }

    // Accessor untuk jam operasional
    public function getOperationalHoursAttribute()
    {
        return date('H:i', strtotime($this->open_time)) . ' - ' . date('H:i', strtotime($this->close_time));
    }

    // Accessor untuk facilities (jika null, return array kosong)
    public function getFacilitiesArrayAttribute()
    {
        if (empty($this->facilities)) {
            return [];
        }
        
        // Jika facilities sudah array, langsung return
        if (is_array($this->facilities)) {
            return $this->facilities;
        }
        
        // Jika facilities adalah string JSON, decode
        if (is_string($this->facilities)) {
            return json_decode($this->facilities, true) ?? [];
        }
        
        return [];
    }
}