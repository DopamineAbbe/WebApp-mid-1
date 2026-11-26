<?php

namespace App\Http\Controllers;

use App\Models\Baby;
use Illuminate\Http\Request;

class BabyController extends Controller
{
    public function create() { return view('babies.create'); }

    public function store(Request $r)
    {
        $data = $r->validate([
            'name' => 'required|string|max:80',
            'birth_date' => 'required|date|before_or_equal:today|after:-5 years',
            'gender' => 'required|in:male,female',
            'birth_weight_kg' => 'nullable|numeric|between:0.5,7',
        ]);
        $baby = $r->user()->babies()->create($data);
        $baby->buildPlan();
        return redirect()->route('babies.show', $baby);
    }

    public function show(Baby $baby)
    {
        $this->own($baby);
        $baby->load('appointments', 'checklistItems', 'records', 'caregivers', 'user');
        $recent = $baby->activities()->with('user')->latest()->limit(40)->get();
        return view('babies.show', compact('baby', 'recent'));
    }

    public function destroy(Baby $baby)
    {
        abort_unless($baby->user_id === auth()->id(), 403); // only the owner deletes
        $baby->delete();
        return redirect()->route('dashboard');
    }

    private function own(Baby $baby): void
    {
        abort_unless($baby->canAccess(auth()->id()), 403); // owner or invited family only
    }
}
