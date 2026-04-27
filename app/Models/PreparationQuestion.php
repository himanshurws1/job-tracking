<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PreparationQuestion extends Model
{
    protected $fillable = [
        'preparation_test_id',
        'question',
        'question_type',
        'options',
        'correct_answer',
        'explanation',
    ];

    protected function casts(): array
    {
        return [
            'options' => 'array',
        ];
    }

    public function test(): BelongsTo
    {
        return $this->belongsTo(PreparationTest::class, 'preparation_test_id');
    }
}
