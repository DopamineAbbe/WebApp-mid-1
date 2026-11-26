<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = ['baby_id', 'title', 'type', 'notes', 'due_date', 'done_at', 'reminded_at', 'booked_for', 'parent_note'];
    protected $casts = ['due_date' => 'date', 'done_at' => 'datetime', 'reminded_at' => 'datetime', 'verified_at' => 'datetime', 'booked_for' => 'date'];

    public function baby() { return $this->belongsTo(Baby::class); }

    public function getStatusAttribute(): string
    {
        if ($this->done_at) return 'done';
        return $this->due_date->lt(today()) ? 'overdue' : 'upcoming';
    }

    public function getDaysLeftAttribute(): int
    {
        return (int) today()->diffInDays($this->due_date, false);
    }
}
