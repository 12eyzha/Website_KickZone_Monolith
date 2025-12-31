<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SparringRegistration extends Model
{
    use HasFactory;

    protected $fillable = ['sparring_id','name','phone','team_name'];

    public function sparring()
    {
        return $this->belongsTo(Sparring::class);
    }
}
