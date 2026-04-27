<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Arr;

class CandidateProfile extends Model
{
    protected $fillable = [
        'user_id',
        'phone',
        'location',
        'skills',
        'education',
        'experience_summary',
        'total_experience_years',
        'preferred_job_type',
        'target_companies',
        'preferred_domains',
        'resume_path',
        'resume_text',
        'ai_summary',
        'is_resume_parsed',
    ];

    protected function casts(): array
    {
        return [
            'skills' => 'array',
            'target_companies' => 'array',
            'preferred_domains' => 'array',
            'total_experience_years' => 'integer',
            'is_resume_parsed' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function completionScore(): int
    {
        $checks = [
            filled($this->location),
            filled($this->phone),
            count(Arr::wrap($this->skills)) > 0,
            filled($this->education),
            filled($this->experience_summary),
            filled($this->preferred_job_type),
            count(Arr::wrap($this->target_companies)) > 0 || count(Arr::wrap($this->preferred_domains)) > 0,
        ];

        return (int) round((collect($checks)->filter()->count() / count($checks)) * 100);
    }
}
