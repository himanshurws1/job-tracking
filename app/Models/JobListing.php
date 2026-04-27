<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JobListing extends Model
{
    protected $fillable = [
        'preparation_track_id',
        'title',
        'company',
        'location',
        'employment_type',
        'sector',
        'experience_level',
        'description',
        'skills_required',
        'application_url',
        'source',
        'source_job_id',
        'source_country',
        'salary_min',
        'salary_max',
        'posted_at',
        'last_synced_at',
        'source_payload',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'skills_required' => 'array',
            'source_payload' => 'array',
            'salary_min' => 'decimal:2',
            'salary_max' => 'decimal:2',
            'posted_at' => 'datetime',
            'last_synced_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function applications(): HasMany
    {
        return $this->hasMany(Application::class);
    }

    public function preparationTrack(): BelongsTo
    {
        return $this->belongsTo(PreparationTrack::class);
    }
}
