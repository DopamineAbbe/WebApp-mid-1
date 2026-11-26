<?php

namespace App\Http\Controllers;

use App\Models\{Activity, Baby};
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function store(Request $r, Baby $baby)
    {
        abort_unless($baby->canAccess(auth()->id()), 403);
        $d = $r->validate(['kind' => 'required|in:' . implode(',', array_keys(Activity::KINDS))]);
        $baby->activities()->create(['kind' => $d['kind'], 'user_id' => auth()->id()]);
        return back();
    }

    public function undo(Baby $baby)
    {
        abort_unless($baby->canAccess(auth()->id()), 403);
        $baby->activities()->where('user_id', auth()->id())->latest()->first()?->delete();
        return back();
    }
}
