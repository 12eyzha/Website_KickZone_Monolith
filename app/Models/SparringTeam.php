<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SparringTeam extends Model
{
    use HasFactory;

    protected $fillable = [
        'team_name',
        'level',
        'skill_level',
        'match_date',
        'match_time',
        'location',
        'description',
        'member_count',
        'max_members',
        'is_active',
        'contact_method',
        'contact_info'
    ];

    protected $casts = [
        'match_date' => 'date',
        'is_active' => 'boolean'
    ];

    // Accessor untuk level stars
    public function getLevelStarsAttribute()
    {
        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $this->level) {
                $stars .= '★';
            } else {
                $stars .= '☆';
            }
        }
        return $stars;
    }

    // Accessor untuk formatted date
    public function getFormattedDateAttribute()
    {
        return date('d F Y', strtotime($this->match_date));
    }

    // Accessor untuk slots available
    public function getAvailableSlotsAttribute()
    {
        return $this->max_members - $this->member_count;
    }
}