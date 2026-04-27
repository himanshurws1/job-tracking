<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PreparationTest extends Model
{
    protected $fillable = [
        'preparation_track_id',
        'title',
        'type',
        'difficulty',
        'duration_minutes',
        'passing_score',
        'instructions',
    ];

    protected function casts(): array
    {
        return [
            'duration_minutes' => 'integer',
            'passing_score' => 'integer',
        ];
    }

    public function track(): BelongsTo
    {
        return $this->belongsTo(PreparationTrack::class, 'preparation_track_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(PreparationQuestion::class, 'preparation_test_id');
    }

    public function attempts(): HasMany
    {
        return $this->hasMany(UserTestAttempt::class, 'preparation_test_id');
    }
}
