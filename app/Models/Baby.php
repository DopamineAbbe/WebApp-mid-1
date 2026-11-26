<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

class Baby extends Model
{
    protected $fillable = ['user_id', 'name', 'birth_date', 'gender', 'birth_weight_kg'];
    protected $casts = ['birth_date' => 'date', 'share_expires_at' => 'datetime'];

    public function getSharedAttribute(): bool { return $this->share_token && $this->share_expires_at?->isFuture(); }

    public function user() { return $this->belongsTo(User::class); }
    public function caregivers() { return $this->belongsToMany(User::class, 'baby_user')->withTimestamps(); }
    public function activities() { return $this->hasMany(Activity::class); }

    /** Babies a user owns or was invited to. */
    public function scopeVisibleTo($q, $uid)
    {
        return $q->where(fn ($w) => $w->where('user_id', $uid)->orWhereHas('caregivers', fn ($c) => $c->where('users.id', $uid)));
    }

    public function canAccess($uid): bool
    {
        return $this->user_id === $uid || $this->caregivers()->where('users.id', $uid)->exists();
    }
    public function appointments() { return $this->hasMany(Appointment::class)->orderBy('due_date'); }
    public function checklistItems() { return $this->hasMany(ChecklistItem::class)->orderBy('sort'); }
    public function records() { return $this->hasMany(HealthRecord::class)->orderByDesc('recorded_on'); }

    public function getAgeAttribute(): string
    {
        return $this->birth_date->diffForHumans(['syntax' => CarbonInterface::DIFF_ABSOLUTE, 'parts' => 2]);
    }

    public function getProgressAttribute(): int
    {
        $total = $this->appointments->count();
        return $total ? (int) round($this->appointments->whereNotNull('done_at')->count() / $total * 100) : 0;
    }

    /** Builds the checkup/vaccine schedule from the birth date + the ID checklist. */
    public function buildPlan(): void
    {
        foreach (VaccineTemplate::orderBy('age_days')->get() as $t) {
            $this->appointments()->create([
                'title' => $t->name, 'type' => $t->type, 'notes' => $t->description,
                'due_date' => $this->birth_date->copy()->addDays($t->age_days),
            ]);
        }
        foreach (ChecklistItem::DEFAULTS as $i => [$title, $details]) {
            $this->checklistItems()->create(['title' => $title, 'details' => $details, 'sort' => $i]);
        }
    }
}
