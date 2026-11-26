<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthRecord extends Model
{
    protected $fillable = ['baby_id', 'recorded_on', 'weight_kg', 'height_cm', 'note'];
    protected $casts = ['recorded_on' => 'date'];
}
