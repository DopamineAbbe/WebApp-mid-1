<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VaccineTemplate extends Model
{
    protected $fillable = ['name', 'type', 'age_days', 'description'];
}
