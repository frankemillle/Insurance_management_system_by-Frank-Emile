<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Claim extends Model
{
    protected $fillable = [
        'claim_number',
        'policy_id',
        'incident_date',
        'description',
        'claim_amount',
        'approved_amount',
        'status',
        'rejection_reason',
        'admin_notes',
        'filed_by',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'incident_date' => 'date',
            'claim_amount' => 'decimal:2',
            'approved_amount' => 'decimal:2',
            'reviewed_at' => 'datetime',
        ];
    }

    public function policy()
    {
        return $this->belongsTo(Policy::class);
    }

    public function filer()
    {
        return $this->belongsTo(User::class, 'filed_by');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function scopeUnderReview($query)
    {
        return $query->where('status', 'under_review');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
}
