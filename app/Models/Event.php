<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'subtitle',
        'category',
        'level',
        'event_date',
        'event_time',
        'location',
        'description',
        'image',
        'participant_count',
        'max_participants',
        'price',
        'is_featured',
        'is_active'
    ];

    protected $casts = [
        'event_date' => 'date',
        'price' => 'decimal:2',
        'is_featured' => 'boolean',
        'is_active' => 'boolean'
    ];

    // ============================
    // ACCESSOR
    // ============================

    public function getFormattedDateAttribute()
    {
        return date('d F Y', strtotime($this->event_date));
    }

    public function getStatusAttribute()
    {
        if ($this->participant_count >= $this->max_participants) {
            return 'penuh';
        }
        return 'tersedia';
    }

    public function getAvailableSlotsAttribute()
    {
        return $this->max_participants - $this->participant_count;
    }

    // ============================
    // RELATION (WAJIB)
    // ============================

    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}
