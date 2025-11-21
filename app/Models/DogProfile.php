<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DogProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'owner_id',
        'name',
        'breed',
        'age',
        'weight',
        'gender',
        'image_path',
        'eating_habit',
        'activity_level',
        'last_vet_visit_days',
    ];

    // Relationship: Dog belongs to an owner (User)
    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }
}
