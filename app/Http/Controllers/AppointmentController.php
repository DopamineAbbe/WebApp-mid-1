<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Baby;

class AppointmentController extends Controller
{
    public function toggle($id)
    {
        $a = Appointment::whereHas('baby', fn ($q) => $q->visibleTo(auth()->id()))->findOrFail($id);
        $wasDone = (bool) $a->done_at;
        $a->update(['done_at' => $wasDone ? null : now()]);
        return back();
    }

    /** Parent sets the booked visit date and questions to ask. */
    public function plan(\Illuminate\Http\Request $r, $id)
    {
        $a = Appointment::whereHas('baby', fn ($q) => $q->visibleTo(auth()->id()))->findOrFail($id);
        $a->update($r->validate(['booked_for' => 'nullable|date', 'parent_note' => 'nullable|string|max:500']));
        return back()->with('ok', 'Saved.');
    }

    /** Exports pending appointments to a calendar file (Google/Apple/Outlook). */
    public function ics(Baby $baby)
    {
        abort_unless($baby->canAccess(auth()->id()), 403);
        $out = "BEGIN:VCALENDAR\r\nVERSION:2.0\r\nPRODID:-//BabyTrack//EN\r\n";
        foreach ($baby->appointments()->whereNull('done_at')->get() as $a) {
            $out .= "BEGIN:VEVENT\r\nUID:bt-{$a->id}@babytrack\r\nDTSTAMP:" . now()->utc()->format('Ymd\THis\Z') . "\r\n"
                . 'DTSTART;VALUE=DATE:' . ($a->booked_for ?? $a->due_date)->format('Ymd') . "\r\n"
                . 'SUMMARY:' . str_replace(',', '\,', "{$baby->name}: {$a->title}") . "\r\n"
                . "BEGIN:VALARM\r\nTRIGGER:-P2D\r\nACTION:DISPLAY\r\nDESCRIPTION:Coming up\r\nEND:VALARM\r\nEND:VEVENT\r\n";
        }
        return response($out . "END:VCALENDAR\r\n", 200, [
            'Content-Type' => 'text/calendar; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="babytrack-' . $baby->id . '.ics"',
        ]);
    }
}
