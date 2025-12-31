<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ContactMessage extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'telephone',
        'subject',
        'message',
        'ip_address',
        'user_agent',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Get the full name of the sender.
     */
    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->last_name);
    }

    /**
     * Get the subject as readable text.
     */
    public function getSubjectTextAttribute(): string
    {
        $subjects = [
            'booking' => 'Pertanyaan tentang Booking',
            'venue' => 'Informasi Venue',
            'event' => 'Pertanyaan tentang Event',
            'sparring' => 'Informasi Sparring Club',
            'technical' => 'Masalah Teknis',
            'other' => 'Lainnya',
        ];

        return $subjects[$this->subject] ?? $this->subject;
    }

    /**
     * Scope a query to only include messages from a specific subject.
     */
    public function scopeBySubject($query, $subject)
    {
        return $query->where('subject', $subject);
    }

    /**
     * Scope a query to search in messages.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%")
              ->orWhere('message', 'like', "%{$search}%");
        });
    }
}