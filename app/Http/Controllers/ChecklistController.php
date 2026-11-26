<?php

namespace App\Http\Controllers;

use App\Models\ChecklistItem;

class ChecklistController extends Controller
{
    public function toggle($id)
    {
        $i = ChecklistItem::whereHas('baby', fn ($q) => $q->visibleTo(auth()->id()))->findOrFail($id);
        $i->update(['is_done' => ! $i->is_done]);
        return back();
    }
}
