<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProgressUpdate extends Model
{
    use HasFactory;

    protected $fillable = [
        'letter_submission_id', 'updated_by',
        'status_changed_to', 'note', 'notify_secretary',
    ];

    protected $casts = [
        'notify_secretary' => 'boolean',
    ];

    // ── Relationships ──────────────────────────────────────────────────────

    public function letterSubmission()
    {
        return $this->belongsTo(LetterSubmission::class);
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return LetterSubmission::STATUSES[$this->status_changed_to]['label']
            ?? ucfirst(str_replace('_', ' ', $this->status_changed_to));
    }

    public function getStatusColorAttribute(): string
    {
        return LetterSubmission::STATUSES[$this->status_changed_to]['color'] ?? 'secondary';
    }
}
