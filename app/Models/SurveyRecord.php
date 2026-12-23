<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SurveyRecord extends Model
{
    use SoftDeletes;

    protected $hidden = [
        'payload',
    ];

    protected $fillable = [
        'resident_id', 'family_card_id', 'survey_type', 'surveyed_at',
        'enumerator_name', 'payload', 'needs_review', 'review_note',
        'source_table', 'source_id', 'created_by',
    ];

    protected function casts(): array
    {
        return [
            'surveyed_at' => 'date',
            'payload' => 'encrypted:array',
            'needs_review' => 'boolean',
        ];
    }

    public function resident(): BelongsTo
    {
        return $this->belongsTo(Resident::class);
    }

    public function familyCard(): BelongsTo
    {
        return $this->belongsTo(FamilyCard::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
