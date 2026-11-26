<?php

namespace App\Http\Controllers;

use App\Models\Baby;
use Illuminate\Http\Request;

class HealthRecordController extends Controller
{
    public function store(Request $r, Baby $baby)
    {
        abort_unless($baby->canAccess(auth()->id()), 403);
        $data = $r->validate([
            'recorded_on' => 'required|date|before_or_equal:today',
            'weight_kg' => 'nullable|numeric|between:0.5,40',
            'height_cm' => 'nullable|numeric|between:20,150',
            'note' => 'nullable|string|max:500',
        ]);
        $baby->records()->create($data);
        return back()->with('ok', 'Record saved.');
    }
}
