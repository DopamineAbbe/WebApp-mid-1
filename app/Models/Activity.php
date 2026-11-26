<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    protected $fillable = ['baby_id', 'user_id', 'kind'];
    public const KINDS = ['feed' => 'Fed', 'wet' => 'Wet diaper', 'dirty' => 'Dirty diaper', 'sleep' => 'Slept'];

    public function user() { return $this->belongsTo(User::class); }
}
