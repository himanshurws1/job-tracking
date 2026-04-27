<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Application extends Model
{
    protected $fillable = [
        'user_id',
        'job_listing_id',
        'status',
        'match_score',
        'tailored_resume',
        'cover_letter',
    ];

    protected function casts(): array
    {
        return [
            'match_score' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jobListing(): BelongsTo
    {
        return $this->belongsTo(JobListing::class);
    }

    public function generatedResumePath(): string
    {
        return 'application-resumes/application-'.$this->id.'.pdf';
    }

    public function hasGeneratedResume(): bool
    {
        return $this->exists && Storage::disk('public')->exists($this->generatedResumePath());
    }
}
