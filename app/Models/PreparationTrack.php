<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PreparationTrack extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'description',
        'readiness_tips',
    ];

    protected function casts(): array
    {
        return [
            'readiness_tips' => 'array',
        ];
    }

    public function tests(): HasMany
    {
        return $this->hasMany(PreparationTest::class, 'preparation_track_id');
    }

    public function jobListings(): HasMany
    {
        return $this->hasMany(JobListing::class);
    }
}
