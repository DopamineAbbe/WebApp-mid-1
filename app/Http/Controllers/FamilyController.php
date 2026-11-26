<?php

namespace App\Http\Controllers;

use App\Models\{Baby, User};
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FamilyController extends Controller
{
    private function owner(Baby $b): void { abort_unless($b->user_id === auth()->id(), 403); }

    public function invite(Baby $baby)
    {
        $this->owner($baby);
        $baby->forceFill(['invite_code' => strtoupper(Str::random(8))])->save();
        return back();
    }

    public function join(Request $r)
    {
        $code = strtoupper(trim($r->validate(['code' => 'required|string|max:12'])['code']));
        $baby = Baby::where('invite_code', $code)->first();
        if (! $baby) return back()->withErrors(['code' => 'That code was not found. Check it and try again.']);
        if ($baby->user_id !== $r->user()->id) $baby->caregivers()->syncWithoutDetaching([$r->user()->id]);
        return redirect()->route('babies.show', $baby);
    }

    public function remove(Baby $baby, User $user)
    {
        $this->owner($baby);
        $baby->caregivers()->detach($user->id);
        return back();
    }

    public function leave(Baby $baby)
    {
        $baby->caregivers()->detach(auth()->id());
        return redirect()->route('dashboard');
    }
}
