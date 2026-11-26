<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $babies = \App\Models\Baby::visibleTo(auth()->id())->with('appointments')->get();
        $attention = $babies->flatMap(fn ($b) => $b->appointments->whereNull('done_at')->map(fn ($a) => tap($a, fn ($x) => $x->setRelation('baby', $b))))
            ->filter(fn ($a) => $a->days_left <= 14)->sortBy('due_date')->values();
        return view('dashboard', compact('babies', 'attention'));
    }
}
