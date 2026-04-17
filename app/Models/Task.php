<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    protected $fillable = [
        'lead_id',
        'title',
        'description',
        'due_date',
        'priority',
        'is_completed',
        'assigned_to',
        'reminded_at_48h',
        'reminded_at_7d',
    ];

    protected $casts = [
        'due_date'        => 'datetime',
        'reminded_at_48h' => 'datetime',
        'reminded_at_7d'  => 'datetime',
        'is_completed'    => 'boolean',
    ];

    public function lead()
    {
        return $this->belongsTo(Lead::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function needsReminder48h(): bool
    {
        return !$this->is_completed
            && is_null($this->reminded_at_48h)
            && $this->created_at->lte(now()->subHours(48));
    }

    public function needsReminder7d(): bool
    {
        return !$this->is_completed
            && is_null($this->reminded_at_7d)
            && $this->created_at->lte(now()->subDays(7));
    }
}