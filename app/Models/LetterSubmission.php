<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class LetterSubmission extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'reference_number', 'submitted_by', 'title', 'description',
        'letter_type', 'pdf_path', 'pdf_original_name', 'status',
        'priority', 'requested_date', 'submitted_at', 'reviewed_at', 'reviewed_by',
    ];

    protected $casts = [
        'submitted_at'   => 'datetime',
        'reviewed_at'    => 'datetime',
        'requested_date' => 'date',
    ];

    // ── Status constants ───────────────────────────────────────────────────

    const STATUS_PENDING      = 'pending';
    const STATUS_UNDER_REVIEW = 'under_review';
    const STATUS_APPROVED     = 'approved';
    const STATUS_DECLINED     = 'declined';
    const STATUS_COMPLETED    = 'completed';

    const STATUSES = [
        self::STATUS_PENDING      => ['label' => 'Pending',      'color' => 'warning'],
        self::STATUS_UNDER_REVIEW => ['label' => 'Under Review', 'color' => 'info'],
        self::STATUS_APPROVED     => ['label' => 'Approved',     'color' => 'success'],
        self::STATUS_DECLINED     => ['label' => 'Declined',     'color' => 'danger'],
        self::STATUS_COMPLETED    => ['label' => 'Completed',    'color' => 'secondary'],
    ];

    const LETTER_TYPES = [
        'permission'  => 'Permission Letter',
        'request'     => 'Request Letter',
        'complaint'   => 'Complaint Letter',
        'proposal'    => 'Proposal Letter',
        'other'       => 'Other',
    ];

    const PRIORITIES = [
        1 => ['label' => 'High',   'color' => 'danger'],
        2 => ['label' => 'Normal', 'color' => 'primary'],
        3 => ['label' => 'Low',    'color' => 'secondary'],
    ];

    // ── Relationships ──────────────────────────────────────────────────────

    public function submittedBy()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }

    public function reviewedBy()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function progressUpdates()
    {
        return $this->hasMany(ProgressUpdate::class)->latest();
    }

    // ── Helpers ────────────────────────────────────────────────────────────

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status]['label'] ?? ucfirst($this->status);
    }

    public function getStatusColorAttribute(): string
    {
        return self::STATUSES[$this->status]['color'] ?? 'secondary';
    }

    public function getPriorityLabelAttribute(): string
    {
        return self::PRIORITIES[$this->priority]['label'] ?? 'Normal';
    }

    public function getPriorityColorAttribute(): string
    {
        return self::PRIORITIES[$this->priority]['color'] ?? 'primary';
    }

    public function getLetterTypeLabelAttribute(): string
    {
        return self::LETTER_TYPES[$this->letter_type] ?? ucfirst($this->letter_type);
    }

    // ── Boot: auto-generate reference number ──────────────────────────────

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (!$model->reference_number) {
                $year  = date('Y');
                $count = self::whereYear('created_at', $year)->count() + 1;
                $model->reference_number = 'LTR-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
            }
        });
    }
}
