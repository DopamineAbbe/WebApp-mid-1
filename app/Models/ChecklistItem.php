<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChecklistItem extends Model
{
    protected $fillable = ['baby_id', 'title', 'details', 'sort', 'is_done'];
    protected $casts = ['is_done' => 'boolean'];
    public function baby() { return $this->belongsTo(Baby::class); }

    // Generic steps. Replace with the official steps for your country.
    public const DEFAULTS = [
        ['Get the birth notification from the hospital', 'Ask the hospital or midwife for the official birth notice.'],
        ['Gather the parents\' documents', 'Both parents\' IDs and the marriage certificate.'],
        ['Register the birth at the civil registry', 'Do this within the legal deadline. Bring the notice and the documents.'],
        ['Collect the birth certificate', 'Check that the baby\'s name and date of birth are spelled correctly.'],
        ['Add the baby to the family record', 'Update the family book / household record.'],
        ['Get the vaccination card', 'Ask the health center for the baby\'s card and keep it safe.'],
    ];
}
